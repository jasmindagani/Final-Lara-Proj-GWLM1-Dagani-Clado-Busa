(function () {
  const $ = (s, el = document) => el.querySelector(s);
  const $$ = (s, el = document) => [...el.querySelectorAll(s)];
  const icons = () => window.lucide && window.lucide.createIcons();
  const pad = (n) => String(n).padStart(2, '0');
  const iso = (d) => `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`;
  const fromIso = (s) => { const [y, m, d] = s.split('-').map(Number); return new Date(y, m - 1, d); };
  const clock = (t) => { const [h, m] = t.split(':').map(Number); return `${h % 12 || 12}:${pad(m)} ${h < 12 ? 'AM' : 'PM'}`; };

  /* Month calendar: o = { selected, today, info(iso) => {status, count}, onPick(iso), legend } */
  function calendar(el, o) {
    let view = fromIso(o.selected || o.today);
    function draw() {
      const y = view.getFullYear(), m = view.getMonth();
      const sel = o.selected ? fromIso(o.selected) : null;
      let days = '<span></span>'.repeat(new Date(y, m, 1).getDay());
      for (let d = 1; d <= new Date(y, m + 1, 0).getDate(); d++) {
        const key = iso(new Date(y, m, d)), c = o.info(key);
        const mark = c.status === 'busy' ? c.count : c.status === 'available' ? '&#10003;' : c.status === 'full' ? '&#128274;' : c.status === 'closed' ? '&ndash;' : '';
        days += `<button type="button" class="cal-day is-${c.status}${key === o.selected ? ' is-selected' : ''}${key === o.today ? ' is-today' : ''}" data-day="${key}" ${c.status === 'past' ? 'disabled' : ''}><span class="cal-num">${d}</span><span class="cal-mark">${mark}</span></button>`;
      }
      el.innerHTML = `<div class="cal"><div class="cal-hero"><small>${sel ? sel.getFullYear() : y}</small><strong>${sel ? sel.toLocaleDateString('en-US', { weekday: 'short', month: 'short', day: 'numeric' }) : 'Select a date'}</strong></div>
        <div class="cal-nav"><button type="button" class="icon-btn" data-shift="-1" aria-label="Previous month">&#8249;</button><div class="cal-month"><strong>${view.toLocaleDateString('en-US', { month: 'long', year: 'numeric' })}</strong></div><button type="button" class="icon-btn" data-shift="1" aria-label="Next month">&#8250;</button></div>
        <div class="cal-week">${['S', 'M', 'T', 'W', 'T', 'F', 'S'].map((x) => `<span>${x}</span>`).join('')}</div><div class="cal-days">${days}</div><div class="cal-legend muted">${o.legend}</div></div>`;
    }
    el.addEventListener('click', (e) => {
      const shift = e.target.closest('[data-shift]'), day = e.target.closest('[data-day]');
      if (shift) { view = new Date(view.getFullYear(), view.getMonth() + Number(shift.dataset.shift), 1); draw(); }
      if (day) { o.selected = day.dataset.day; draw(); o.onPick(o.selected); }
    });
    draw();
  }

  /* Appointment scheduler calendar */
  const board = $('[data-board]');
  if (board) {
    const counts = JSON.parse(board.dataset.counts);
    calendar(board, {
      selected: board.dataset.selected, today: board.dataset.today, legend: 'Number = visits &middot; hatched = no office',
      info: (d) => counts[d] ? { status: 'busy', count: counts[d] } : { status: fromIso(d).getDay() === 0 ? 'closed' : 'open' },
      onPick: (d) => { location.href = `?date=${d}`; },
    });
  }

  /* Booking form: department -> doctor -> calendar -> slot */
  $$('[data-booking]').forEach((form) => {
    const dept = $('[name=department]', form), doctor = $('[name=doctor_id]', form), when = $('[name=scheduled_at]', form);
    const picker = $('[data-picker]', form);
    const all = $$('option[data-specialty]', doctor);
    function filter() {
      const keep = doctor.value;
      doctor.innerHTML = '<option value="">Select doctor</option>';
      all.filter((o) => !dept.value || o.dataset.specialty === dept.value).forEach((o) => doctor.append(o));
      doctor.value = keep;
    }
    async function load() {
      if (!doctor.value) { picker.innerHTML = '<p class="book-empty">Choose a department and a doctor to open their calendar.</p>'; return; }
      const id = doctor.value;
      picker.innerHTML = '<p class="book-empty">Loading calendar...</p>';
      const response = await fetch(`${form.dataset.url}/${id}?ignore=${form.dataset.ignore}`, { headers: { Accept: 'application/json' } });
      if (id !== doctor.value) return;
      if (!response.ok) { picker.innerHTML = '<p class="book-empty">Could not load the calendar. Refresh the page.</p>'; return; }
      const data = await response.json();
      picker.innerHTML = '<div class="avail-grid"><div></div><div class="slots-panel"></div></div>';
      const [calBox, panel] = picker.firstChild.children;
      let [date, time] = (when.value || '').split('T');
      if (!data.days[date]) date = Object.keys(data.days).find((d) => data.days[d].status === 'available') || data.today;
      function slots(d) {
        const names = { free: ['available', 'Available'], booked: ['booked', 'Booked'], past: ['booked', 'Passed'], off: ['no-office', 'No office'] };
        panel.innerHTML = `<h3>Slots for ${fromIso(d).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })}</h3><p class="muted">Select a time to continue.</p><div class="slot-grid">${
          data.days[d].slots.map(([t, s]) => `<button type="button" class="slot slot-${names[s][0]}${when.value === `${d}T${t}` ? ' is-selected' : ''}" data-time="${d}T${t}" ${s === 'free' ? '' : 'disabled'}><strong>${clock(t)}</strong><small>${names[s][1]}</small></button>`).join('')}</div>`;
      }
      calendar(calBox, {
        selected: date, today: data.today, legend: '&#10003; slots available &middot; lock = full &middot; hatched = no office',
        info: (d) => ({ status: data.days[d] ? data.days[d].status : 'past' }),
        onPick: (d) => { when.value = ''; slots(d); },
      });
      slots(date);
      panel.onclick = (e) => {
        const b = e.target.closest('[data-time]');
        if (!b) return;
        when.value = b.dataset.time;
        slots(b.dataset.time.split('T')[0]);
      };
    }
    dept.addEventListener('change', () => { doctor.value = ''; when.value = ''; filter(); load(); });
    doctor.addEventListener('change', () => { when.value = ''; load(); });
    filter();
    load();
  });

})();

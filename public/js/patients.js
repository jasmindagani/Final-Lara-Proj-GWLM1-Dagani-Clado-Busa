(function () {
  const $ = (s, el = document) => el.querySelector(s);
  const $$ = (s, el = document) => [...el.querySelectorAll(s)];
  const icons = () => window.lucide && window.lucide.createIcons();

  /* Live search */
  const search = $('[data-live]');
  if (search) {
    let timer, latest = 0;
    search.addEventListener('input', () => {
      clearTimeout(timer);
      timer = setTimeout(async () => {
        const n = ++latest;
        const r = await fetch('?search=' + encodeURIComponent(search.value), { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
        const html = await r.text();
        if (n === latest && r.ok) { $('#results').innerHTML = html; icons(); }
      }, 300);
    });
  }

  /* Patient photo: preview and camera capture */
  $$('.photo-field').forEach((box) => {
    const input = $('input[type=file]', box), img = $('img', box), video = $('video', box), snap = $('[data-snap]', box), take = $('[data-camera]', box);
    let stream = null;
    const stop = () => { stream && stream.getTracks().forEach((t) => t.stop()); stream = null; video.hidden = true; snap.hidden = true; };
    const show = () => { if (input.files[0]) { img.src = URL.createObjectURL(input.files[0]); img.hidden = false; } };
    $('[data-upload]', box).onclick = () => { stop(); input.click(); };
    input.onchange = show;
    take.onclick = async () => {
      try {
        stream = await navigator.mediaDevices.getUserMedia({ video: true });
        video.srcObject = stream; video.hidden = false; img.hidden = true; snap.hidden = false; await video.play();
      } catch { alert('The camera is not available. Upload a photo instead.'); }
    };
    snap.onclick = () => {
      if (!video.videoWidth) return;
      const side = Math.min(video.videoWidth, video.videoHeight), canvas = document.createElement('canvas');
      canvas.width = canvas.height = 360;
      canvas.getContext('2d').drawImage(video, (video.videoWidth - side) / 2, (video.videoHeight - side) / 2, side, side, 0, 0, 360, 360);
      canvas.toBlob((blob) => { const files = new DataTransfer(); files.items.add(new File([blob], 'camera.jpg', { type: 'image/jpeg' })); input.files = files.files; stop(); show(); }, 'image/jpeg', 0.85);
    };
    box.closest('dialog')?.addEventListener('close', stop);
  });

})();

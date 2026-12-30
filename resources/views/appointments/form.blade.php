<x-app-layout>
    <section class="modal modal-xl page-modal">
        <header class="modal-head"><div><p class="eyebrow">CliniQ workspace</p><h2>{{ $appointment->exists ? 'Edit appointment' : 'Book an appointment' }}</h2><p class="muted">Pick the doctor, then choose a day and time marked as available.</p></div></header>
        @include('appointments._form')
    </section>
</x-app-layout>

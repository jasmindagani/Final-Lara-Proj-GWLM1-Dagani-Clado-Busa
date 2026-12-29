<x-app-layout>
    <section class="modal modal-md page-modal">
        <header class="modal-head"><div><p class="eyebrow">CliniQ workspace</p><h2>{{ $patient->exists ? 'Edit patient' : 'Register a patient' }}</h2></div></header>
        @include('patients._form')
    </section>
</x-app-layout>

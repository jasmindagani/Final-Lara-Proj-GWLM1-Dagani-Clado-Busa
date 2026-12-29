<x-app-layout>
    <x-head title="Patient management" eyebrow="PATIENT RECORDS" subtitle="Search, review and securely manage patient records." guide="Type a name to search. Use Register patient to add someone new.">
        <button type="button" class="btn btn-primary" data-open="patient-dialog">+ Register patient</button>
    </x-head>
    <form method="GET" class="card toolbar">
        <label class="search"><i data-lucide="search" width="16" height="16"></i><input data-live name="search" value="{{ $search }}" placeholder="Search by name..." autocomplete="off"></label>
    </form>
    <section class="card">
        <div class="card-head"><h2>Patient directory</h2></div>
        <div id="results">@include('patients._table')</div>
    </section>
    <dialog id="patient-dialog" class="modal modal-md" @if (old('_form') === 'patient' && $errors->any()) data-autoopen @endif>
        <header class="modal-head">
            <div><p class="eyebrow">CliniQ workspace</p><h2>Register a patient</h2><p class="muted">Create a patient profile for future visits.</p></div>
            <button type="button" class="icon-btn" data-close aria-label="Close">&times;</button>
        </header>
        @include('patients._form', ['patient' => new \App\Models\Patient])
    </dialog>
</x-app-layout>

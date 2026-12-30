<x-app-layout>
    <x-head title="Specialties" eyebrow="CLINIC TEAM" />

    <div class="card pad">
        <form method="POST" action="{{ route('specialties.store') }}" class="inline">
            @csrf
            <input name="name" class="input" placeholder="New specialty" maxlength="100" required>
            <button class="btn btn-primary">Add</button>
        </form>
        @foreach ($specialties as $specialty)
            <div class="inline">
                <form method="POST" action="{{ route('specialties.update', $specialty) }}" class="inline">
                    @csrf @method('PUT')
                    <input name="name" value="{{ $specialty->name }}" class="input" maxlength="100" required>
                    <button class="btn btn-ghost">Rename</button>
                </form>
                <span class="muted">{{ $specialty->doctors_count }} doctor(s)</span>
                <span ><x-delete :action="route('specialties.destroy', $specialty)" :label="$specialty->name" /></span>
            </div>
        @endforeach
        <div >{{ $specialties->links() }}</div>
    </div>
</x-app-layout>

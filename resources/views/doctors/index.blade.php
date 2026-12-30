<x-app-layout>
    <x-head title="Doctors & schedules" eyebrow="CLINIC TEAM" />

    <div class="card pad" style="overflow-x:auto">
        <div class="actions"><a href="{{ route('doctors.create') }}" class="btn btn-primary">Add doctor</a></div>
        <table class="data">
            <tr><th>Name</th><th>Specialty</th><th>License</th><th>Status</th><th></th></tr>
            @foreach ($doctors as $doctor)
                <tr>
                    <td>{{ $doctor->full_name }}</td>
                    <td>{{ $doctor->specialty->name }}</td>
                    <td>{{ $doctor->license_number }}</td>
                    <td>{{ $doctor->is_active ? 'Active' : 'Inactive' }}</td>
                    <td class="actions">
                        <a class="link" href="{{ route('doctors.show', $doctor) }}">View</a>
                        <a class="link" href="{{ route('doctors.edit', $doctor) }}">Edit</a>
                        <x-delete :action="route('doctors.destroy', $doctor)" :label="$doctor->full_name" />
                    </td>
                </tr>
            @endforeach
        </table>
        <div >{{ $doctors->links() }}</div>
    </div>
</x-app-layout>

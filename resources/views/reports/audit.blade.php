<x-app-layout>
    <x-head title="Audit logs" eyebrow="SECURITY" />

    <div class="card pad" style="overflow-x:auto">
        <table class="data">
            <tr><th>When</th><th>User</th><th>Action</th><th>Record</th></tr>
            @foreach ($logs as $log)
                <tr>
                    <td>{{ $log->created_at?->format('M d, Y g:i A') }}</td>
                    <td>{{ $log->actor->name }}</td>
                    <td>{{ $log->action }}</td>
                    <td>{{ $log->entity_type }} #{{ $log->entity_id }}</td>
                </tr>
            @endforeach
        </table>
        <div >{{ $logs->links() }}</div>
    </div>
</x-app-layout>

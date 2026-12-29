@props(['name', 'patient' => null, 'size' => ''])
<span class="avatar {{ $size }}">
    @if ($patient && $patient->photo_path && ! $patient->trashed())
        <img src="{{ route('patients.photo', $patient) }}" alt="Photo of {{ $name }}">
    @else
        {{ collect(explode(' ', str_replace('Dr. ', '', $name)))->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('') }}
    @endif
</span>

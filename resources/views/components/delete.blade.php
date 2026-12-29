@props(['action', 'label'])
@if (auth()->user()->isAdmin())
    <button type="button" class="btn btn-danger btn-sm" data-delete="{{ $action }}" data-label="{{ $label }}">Delete</button>
@endif

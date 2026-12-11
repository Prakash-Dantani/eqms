@php
$messages = [
'success' => 'success',
'error' => 'danger',
'warning' => 'warning',
'info' => 'info',
];
@endphp

@foreach ($messages as $key => $type)
@if (session()->has($key))
<div class="alert alert-{{ $type }} alert-dismissible fade show" role="alert">

    {{ session($key) }}

    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
    </button>
</div>
@endif
@endforeach
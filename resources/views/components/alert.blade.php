@php($type = session('success') ? 'success' : (session('error') ? 'danger' : (session('status') ? 'info' : null)))

@if($type)
<div class="alert alert-{{ $type }} alert-dismissible fade show" role="alert">
    {{ session('success') ?? session('error') ?? session('status') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@php
    $isAdmin = request()->is('admin') || request()->is('admin/*') || str_contains(request()->path(), 'admin') || str_contains(request()->header('referer', ''), '/admin');
@endphp

@if($isAdmin)
    @include('errors.admin-419')
@else
    @include('errors.storefront-419')
@endif



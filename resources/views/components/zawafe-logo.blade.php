{{-- @props(['classes'=> 'navbar-brand', 'width' => 80]) --}}
@props(['classes'=> '', 'width' => 80])

<a class="{{ $classes }}" href="/">
    <img src="{{ asset('assets/images/brand/logos/zawafe_logo.png') }}" 
        width="{{ $width }}" 
        alt="ZAWAFE" />
</a>
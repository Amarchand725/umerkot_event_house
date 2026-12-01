@php
    $brandPath = config('app.APP_FAVICON_PATH', 'back-office/assets/img/branding/umerkot-events-logo.jpeg');
@endphp

<link
    rel="icon"
    type="image/jpeg"
    href="{{ asset($brandPath) }}"
>

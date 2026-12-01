@php
    $brandPath = config('app.APP_LOGO_PATH', 'back-office/assets/img/branding/umerkot-events-logo.jpeg');
@endphp

<img
    src="{{ asset($brandPath) }}"
    alt="Umerkot Events"
    {{ $attributes->merge(['class' => 'h-auto max-w-full object-contain']) }}
/>

@props([
    'guard' => 'web',
    'label' => 'microsoft-entra-sso.button.sign_in',
])

@php
    $configured = filled(config('microsoft-entra-sso.client_id'))
        && filled(config('microsoft-entra-sso.client_secret'))
        && filled(config('microsoft-entra-sso.tenant_id'));

    // Resolved from the package root: compiled views live in storage, so __DIR__ does not point here.
    $logo = dirname((string) (new \ReflectionClass(\CodebarAg\MicrosoftEntraSSO\EntraSsoServiceProvider::class))->getFileName(), 2)
        .'/resources/images/microsoft-logo.svg';
@endphp

@if($configured)
    <a
        href="{{ route('microsoft-entra-sso.redirect', ['guard' => $guard]) }}"
        {{ $attributes->merge(['style' => 'display: inline-flex; align-items: center; gap: 0.75rem;']) }}
    >
        {{-- Official Microsoft logo, unmodified: resources/images/microsoft-logo.svg (Microsoft identity platform branding guidelines) --}}
        <span aria-hidden="true" style="display: inline-flex; flex-shrink: 0;">{!! file_get_contents($logo) !!}</span>
        <span>{{ __($label) }}</span>
    </a>
@endif

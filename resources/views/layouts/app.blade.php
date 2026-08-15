<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield('title', 'JappoImmo') — Gestion Immobilière</title>

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />
    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    {{-- Notre CSS --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}" />

    @stack('styles')
</head>
<body>

{{-- Navbar --}}
@unless(request()->routeIs('login') || request()->routeIs('register'))
    @include('layouts.navigation')
@endunless

{{-- Messages flash --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mx-4 mt-3 mb-0 rounded-3">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show mx-4 mt-3 mb-0 rounded-3">
        <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Contenu --}}
@yield('content')

{{-- Footer --}}
@unless(request()->is('agent/*') || request()->is('client/*') || request()->is('proprietaire/*') || request()->routeIs('login') || request()->routeIs('register'))
    @include('layouts.footer')
@endunless

{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@vite(['resources/js/app.js'])
@stack('scripts')

{{-- Chatbot IA JappoImmo --}}
@include('components.chatbot')
</body>
</html>

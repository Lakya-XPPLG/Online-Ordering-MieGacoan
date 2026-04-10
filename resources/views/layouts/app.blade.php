<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <style>
        :root {
            --gacoan-primary: #ff1f7a;
            --gacoan-primary-dark: #d81765;
            --gacoan-primary-soft: #ffd0e7;
            --gacoan-secondary: #00b5e2;
            --gacoan-accent: #ff6fa0;
            --gacoan-cream: #ffffff;
            --gacoan-surface: #ffffff;
            --gacoan-surface-strong: #fff5fa;
            --gacoan-text: #2b2b45;
            --gacoan-muted: #6b6b94;
            --gacoan-border: rgba(255, 31, 122, 0.12);
            --gacoan-shadow: 0 18px 36px rgba(255, 31, 122, 0.14);
        }

        body {
            min-height: 100vh;
            color: var(--gacoan-text);
            background: linear-gradient(180deg, #ffffff 0%, #fff8fc 100%);
        }

        #app {
            min-height: 100vh;
        }

        .gacoan-navbar {
            backdrop-filter: blur(10px);
            background: rgba(255, 31, 122, 0.75) !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
            box-shadow: 0 8px 20px rgba(255, 31, 122, 0.16);
        }

        .gacoan-main {
            position: relative;
        }

        .gacoan-page-title,
        .gacoan-text-primary {
            color: var(--gacoan-primary) !important;
        }

        .gacoan-text-secondary {
            color: var(--gacoan-secondary) !important;
        }

        .gacoan-link {
            color: var(--gacoan-secondary);
            text-decoration: none;
        }

        .gacoan-link:hover {
            color: #0097bd;
        }

        .gacoan-card {
            border: 1px solid rgba(255, 255, 255, 0.72);
            border-radius: 24px;
            background: rgba(255, 255, 255, 0.96);
            box-shadow: var(--gacoan-shadow);
        }

        .gacoan-card-header,
        .card-header[style*="#ff1f7a"] {
            background: linear-gradient(135deg, var(--gacoan-primary), var(--gacoan-primary-dark)) !important;
            color: #fff !important;
            border-bottom: 0;
        }

        .gacoan-hero {
            background:
                linear-gradient(135deg, rgba(255, 31, 122, 0.94), rgba(255, 111, 160, 0.88)),
                linear-gradient(180deg, rgba(255, 255, 255, 0.12), transparent);
            color: #fff;
        }

        .gacoan-soft-panel,
        .bg-pink-soft {
            background: linear-gradient(180deg, #ffe4f0 0%, #ffd0e7 100%) !important;
        }

        .gacoan-logo-badge {
            width: 72px;
            height: 72px;
            border-radius: 22px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, var(--gacoan-primary), var(--gacoan-accent));
            color: #fff;
            box-shadow: 0 12px 24px rgba(255, 31, 122, 0.28);
        }

        .gacoan-section-label {
            color: var(--gacoan-secondary) !important;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .btn-primary,
        .gacoan-btn-primary {
            background: linear-gradient(135deg, var(--gacoan-primary), var(--gacoan-accent)) !important;
            border-color: transparent !important;
            color: #fff !important;
            box-shadow: 0 10px 22px rgba(255, 31, 122, 0.2);
        }

        .btn-primary:hover,
        .btn-primary:focus,
        .gacoan-btn-primary:hover,
        .gacoan-btn-primary:focus {
            background: linear-gradient(135deg, var(--gacoan-primary-dark), #ff4f95) !important;
            color: #fff !important;
        }

        .btn-outline-primary,
        .gacoan-btn-outline {
            border-color: rgba(0, 181, 226, 0.4) !important;
            color: var(--gacoan-secondary) !important;
            background: rgba(255, 255, 255, 0.8);
        }

        .btn-outline-primary:hover,
        .btn-outline-primary:focus,
        .gacoan-btn-outline:hover,
        .gacoan-btn-outline:focus {
            background: var(--gacoan-secondary) !important;
            border-color: var(--gacoan-secondary) !important;
            color: #fff !important;
        }

        .btn-warning {
            background: linear-gradient(135deg, #ffe082, #ffc94d);
            border-color: transparent;
            color: #5f4400;
        }

        .form-control,
        .form-select {
            border-radius: 16px;
            border-color: rgba(99, 53, 35, 0.14);
            box-shadow: none;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: rgba(0, 181, 226, 0.45);
            box-shadow: 0 0 0 0.25rem rgba(0, 181, 226, 0.14);
        }

        .form-floating > label,
        .text-muted,
        small.text-muted {
            color: var(--gacoan-muted) !important;
        }

        .table thead,
        thead[style*="#ffd0e7"] {
            background: linear-gradient(180deg, #ffe8db, #ffd9cb) !important;
            color: var(--gacoan-secondary);
        }

        .table-hover tbody tr:hover {
            background-color: rgba(0, 181, 226, 0.05);
        }

        .modal-content {
            border: 0;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: var(--gacoan-shadow);
        }

        .badge.bg-info {
            background-color: #00b5e2 !important;
            color: #ffffff !important;
        }

        .badge.bg-warning {
            background-color: #ffe08a !important;
        }

        .badge.bg-success {
            background-color: #1f9d64 !important;
        }

        .navbar-brand:hover,
        .navbar-brand:focus {
            color: #dff8ff !important;
        }

        .list-group-item {
            border-color: rgba(0, 181, 226, 0.12);
        }

        .form-check-input:checked {
            background-color: var(--gacoan-secondary);
            border-color: var(--gacoan-secondary);
        }

        .form-check-input:focus {
            box-shadow: 0 0 0 0.25rem rgba(0, 181, 226, 0.16);
        }

        .btn-info {
            background-color: var(--gacoan-secondary);
            border-color: var(--gacoan-secondary);
            color: #fff;
        }

        .btn-info:hover,
        .btn-info:focus {
            background-color: #0097bd;
            border-color: #0097bd;
            color: #fff;
        }

        .alert-success {
            background: rgba(0, 181, 226, 0.09);
            border-color: rgba(0, 181, 226, 0.18);
            color: #0f5d74;
        }

        .gacoan-shell {
            position: relative;
        }

        .gacoan-shell::before {
            content: "";
            position: absolute;
            inset: 0;
            pointer-events: none;
            background:
                radial-gradient(circle at 12% 8%, rgba(0, 181, 226, 0.08), transparent 16%),
                radial-gradient(circle at 86% 14%, rgba(255, 31, 122, 0.1), transparent 20%);
        }

        .gacoan-shell > * {
            position: relative;
            z-index: 1;
        }
    </style>
</head>
<body class="gacoan-shell">
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-dark sticky-top gacoan-navbar">
            @include('layouts.nav')
        </nav>

        <main class="py-4 gacoan-main">
            @yield('content')
        </main>
    </div>
</body>
</html>

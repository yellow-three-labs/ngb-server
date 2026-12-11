<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-linear-to-b from-base-200 to-base-300 flex items-center justify-center p-6">
        <div class="w-full max-w-md">
            <a href="{{ route('home') }}" class="flex items-center justify-center gap-2 mb-6 font-medium">
                <x-app-logo-icon class="size-8 fill-current text-primary" />
                <span>{{ config('app.name', 'Laravel') }}</span>
            </a>

            <div class="card bg-base-100 shadow-xl">
                <div class="card-body">{{ $slot }}</div>
            </div>
        </div>

        @if (session('success'))
            <div class="toast toast-end toast-bottom z-50">
                <div class="alert alert-success">
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif
        @if (session('error'))
            <div class="toast toast-end toast-bottom z-50">
                <div class="alert alert-error">
                    <span>{{ session('error') }}</span>
                </div>
            </div>
        @endif
    </body>
</html>
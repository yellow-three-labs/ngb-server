<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-base-100">
        <div class="drawer lg:drawer-open">
            <input id="daisy-drawer" type="checkbox" class="drawer-toggle" />

            <div class="drawer-content flex flex-col">
                <div class="navbar bg-base-200 shadow-sm">
                    <div class="navbar-start">
                        <label for="daisy-drawer" class="btn btn-ghost btn-circle lg:hidden">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="inline-block w-5 h-5 stroke-current">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                            </svg>
                        </label>
                        <a href="{{ route('dashboard') }}" class="btn btn-ghost text-xl font-bold">{{ config('app.name', 'Laravel') }}</a>
                    </div>
                    <div class="navbar-center hidden lg:flex">
                        <ul class="menu menu-horizontal px-1">
                            <li><a href="{{ route('dashboard') }}" class="font-semibold">{{ __('Dashboard') }}</a></li>
                            <li><a href="{{ route('settings') }}" class="font-semibold">{{ __('Settings') }}</a></li>
                        </ul>
                    </div>
                    <div class="navbar-end gap-2">
                        <div class="dropdown dropdown-end">
                            <div tabindex="0" role="button" class="btn btn-ghost btn-circle avatar">
                                <div class="w-10 rounded-full">
                                    <img alt="User avatar" src="https://picsum.photos/200" />
                                </div>
                            </div>
                            <ul tabindex="0" class="menu menu-sm dropdown-content bg-base-100 rounded-box z-[1] mt-3 w-52 p-2 shadow">
                                <li class="font-semibold"><span>{{ auth()->user()->name ?? 'User' }}</span></li>
                                <div class="divider my-1"></div>
                                <li><a href="{{ route('settings') }}">{{ __('Profile') }}</a></li>
                                <li><a href="{{ route('settings') }}">{{ __('Settings') }}</a></li>
                                <div class="divider my-1"></div>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}" class="p-0">
                                        @csrf
                                        <button type="submit" class="w-full text-start">{{ __('Logout') }}</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <main class="flex-1 p-6">
                    {{ $slot }}
                </main>
            </div>

            <div class="drawer-side z-40">
                <label for="daisy-drawer" aria-label="close sidebar" class="drawer-overlay"></label>
                <ul class="menu bg-base-200 min-h-full w-80 p-4">
                    <li><a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">{{ __('Dashboard') }}</a></li>
                    <li><a href="{{ route('settings') }}" class="{{ request()->routeIs('profile.edit') ? 'active' : '' }}">{{ __('Settings') }}</a></li>
                </ul>
            </div>
        </div>

        <div class="toast toast-end toast-bottom z-50">
            @if (session('success'))
                <div class="alert alert-success">
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-error">
                    <span>{{ session('error') }}</span>
                </div>
            @endif
            @isset($errors)
                @foreach ($errors->all() as $message)
                    <div class="alert alert-error">
                        <span>{{ $message }}</span>
                    </div>
                @endforeach
            @endisset
        </div>
    </body>
</html>
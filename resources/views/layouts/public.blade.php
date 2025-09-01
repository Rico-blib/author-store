<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- FontAwesome for icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkfAm3UY1pQk5FsA3XvvLEJv00jzj2xT9gQ+9QniZbD+XhP4nNf+ekS3w=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')

    <!-- Prevent Alpine.js flash -->
    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body class="antialiased bg-gray-50 text-gray-900">

    <!-- Header / Navbar -->
    <header class="bg-gradient-to-r from-blue-900 via-blue-700 to-blue-500 text-white shadow" x-data="{ openMenu: false }">
        <div class="max-w-7xl mx-auto flex justify-between items-center px-6 py-4">

            <!-- Logo / Author Name -->
            <a href="{{ route('home') }}" class="text-2xl font-bold tracking-wide">
                {{ $author->name ?? config('app.name') }}
            </a>

            <!-- Desktop Navigation -->
            <nav class="hidden md:flex space-x-6">
                <a href="{{ route('home') }}" class="hover:text-gray-200 flex items-center space-x-1">
                    <i class="fa-solid fa-house"></i><span>Home</span>
                </a>
                <a href="{{ route('books.index') }}" class="hover:text-gray-200 flex items-center space-x-1">
                    <i class="fa-solid fa-book"></i><span>Books</span>
                </a>
                <a href="{{ route('blog.index') }}" class="hover:text-gray-200 flex items-center space-x-1">
                    <i class="fa-solid fa-blog"></i><span>Blog Posts</span>
                </a>
                <a href="{{ route('cart.index') }}" class="hover:text-gray-200 relative flex items-center space-x-1">
                    <i class="fa-solid fa-cart-shopping"></i><span>Cart</span>
                    @php $cartCount = collect(session('cart', []))->sum('qty'); @endphp
                    @if ($cartCount > 0)
                        <span
                            class="absolute -top-2 -right-3 bg-red-600 text-white text-xs font-bold px-2 py-0.5 rounded-full">
                            {{ $cartCount }}
                        </span>
                    @endif
                </a>
                <a href="{{ route('contact.show') }}" class="hover:text-gray-200 flex items-center space-x-1">
                    <i class="fa-solid fa-envelope"></i><span>Contact</span>
                </a>

                <!-- Auth Links -->
                @guest
                    <a href="{{ route('login') }}" class="hover:text-gray-200 flex items-center space-x-1">
                        <i class="fa-solid fa-right-to-bracket"></i><span>Login</span>
                    </a>
                    <a href="{{ route('register') }}" class="hover:text-gray-200 flex items-center space-x-1">
                        <i class="fa-solid fa-user-plus"></i><span>Register</span>
                    </a>
                @else
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open"
                            class="flex items-center space-x-2 hover:text-gray-200 focus:outline-none">
                            <i class="fa-solid fa-user-circle"></i><span>Account</span>
                            <i class="fa-solid fa-caret-down"></i>
                        </button>

                        <!-- Dropdown -->
                        <div x-show="open" x-cloak @click.away="open = false"
                            class="absolute right-0 mt-2 w-48 bg-white text-gray-700 rounded-md shadow-lg py-2 z-50">
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 hover:bg-gray-100">
                                <i class="fa-solid fa-id-card mr-2"></i> Profile
                            </a>
                            @if (auth()->user()->is_admin)
                                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 hover:bg-gray-100">
                                    <i class="fa-solid fa-user-shield mr-2"></i> Admin
                                </a>
                            @endif
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 hover:bg-gray-100">
                                    <i class="fa-solid fa-right-from-bracket mr-2"></i> Logout
                                </button>
                            </form>
                        </div>
                    </div>
                @endguest
            </nav>

            <!-- Mobile Menu Button -->
            <div class="md:hidden">
                <button @click="openMenu = !openMenu" class="focus:outline-none">
                    <i class="fa fa-bars text-2xl"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu (Dropdown) -->
        <div x-show="openMenu" x-cloak @click.away="openMenu = false"
            class="md:hidden bg-white text-gray-900 shadow-lg">
            <div class="flex flex-col space-y-2 p-4">
                <a href="{{ route('home') }}" class="hover:text-blue-600 flex items-center space-x-1">
                    <i class="fa-solid fa-house"></i><span>Home</span>
                </a>
                <a href="{{ route('books.index') }}" class="hover:text-blue-600 flex items-center space-x-1">
                    <i class="fa-solid fa-book"></i><span>Books</span>
                </a>
                <a href="{{ route('blog.index') }}" class="hover:text-blue-600 flex items-center space-x-1">
                    <i class="fa-solid fa-blog"></i><span>Blog Posts</span>
                </a>
                <a href="{{ route('cart.index') }}" class="hover:text-blue-600 flex items-center space-x-1">
                    <i class="fa-solid fa-cart-shopping"></i><span>Cart</span>
                </a>
                <a href="{{ route('contact.show') }}" class="hover:text-blue-600 flex items-center space-x-1">
                    <i class="fa-solid fa-envelope"></i><span>Contact</span>
                </a>

                @guest
                    <a href="{{ route('login') }}" class="hover:text-blue-600 flex items-center space-x-1">
                        <i class="fa-solid fa-right-to-bracket"></i><span>Login</span>
                    </a>
                    <a href="{{ route('register') }}" class="hover:text-blue-600 flex items-center space-x-1">
                        <i class="fa-solid fa-user-plus"></i><span>Register</span>
                    </a>
                @else
                    <a href="{{ route('profile.edit') }}" class="hover:text-blue-600 flex items-center space-x-1">
                        <i class="fa-solid fa-id-card"></i><span>Profile</span>
                    </a>
                    @if (auth()->user()->is_admin)
                        <a href="{{ route('admin.dashboard') }}" class="hover:text-blue-600 flex items-center space-x-1">
                            <i class="fa-solid fa-user-shield"></i><span>Admin</span>
                        </a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex items-center space-x-1 hover:text-blue-600 w-full text-left">
                            <i class="fa-solid fa-right-from-bracket"></i><span>Logout</span>
                        </button>
                    </form>
                @endguest
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    @stack('scripts')
    @include('partials.footer')

</body>

</html>

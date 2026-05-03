<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#BBD12C" />
    <!-- SEO -->
    <meta name="robots" content="index, follow">
    <meta name="description" content="Camara de Comercio de Ambato">
    <meta name="keywords" content="Camara de Comercio de Ambato">
    <meta name="author" content="CMA">

    <!-- Canonical URL -->
    <link rel="canonical" href="{{ config('app.url', 'CMA') }}">
    <title>{{-- {{ config('app.name', 'Laravel') }} --}} CAMARA DE COMERCIO DE AMBATO</title>
    {{-- <link rel="shortcut icon" href="{{ asset('imagenes/IST_LOGO.webp') }}"> --}}
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=abel:400|ubuntu:300,400,500,700" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Styles -->
    @livewireStyles

</head>

<body x-data="{ open: false }" :class="{ 'overflow-hidden': open, }">
    @include('layouts.includes.navigation')

    @include('layouts.includes.sidebar')

    <div class="p-2 md:p-4 sm:ml-64">
        <div
            class="max-w-7xl mx-auto p-2 md:p-4 border-2 border-gray-200 rounded-lg dark:border-gray-700 mt-20 md:mt-16">
            {{ $slot }}
        </div>
    </div>

    <div x-cloak x-on:click="open = false" x-show="open"
        class="bg-gray-900 bg-opacity-50 fixed inset-0 z-30 sm:hidden"></div>

    @stack('modals')

    @livewireScripts

    @stack('js')
    @isset($js)
        {{ $js }}
    @endisset

</body>

</html>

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

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

        <div class="flex min-h-screen">
            
             <!---- sidebar ------>
            <aside class=" flex-shrink-0 bg-white text-gray-800 p-6 border-r" style="width:13em;">

                <nav class="space-y-2">

                    <!-- Dashboard -->
                    <a href="{{ route('dashboard') }}"
                    class="block px-2 py-2 rounded hover:bg-gray-100">
                        Dashboard
                    </a>

                    <!-- Members Dropdown -->
                    <div x-data="{ open: false }">
                        <button
                            @click="open = !open"
                            class="w-full flex justify-between items-center px-2 py-2 rounded hover:bg-gray-100"
                        >
                            <span>Members</span>

                            <svg class="w-4 h-4 transition-transform"
                                :class="{ 'rotate-180': open }"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <div x-show="open"
                            x-transition
                            class="ml-6 mt-2 space-y-1">

                            <a href="#"
                            class="block px-4 py-2 rounded hover:bg-gray-100">
                                Add Member
                            </a>

                            <a href="#"
                            class="block px-4 py-2 rounded hover:bg-gray-100">
                                Member List
                            </a>

                            <a href="#"
                            class="block px-4 py-2 rounded hover:bg-gray-100">
                                Member Reports
                            </a>

                        </div>
                    </div>

                </nav>

            </aside>

            <div class="flex-1">
                @if (isset($header))
                    <header class="bg-white shadow">
                        <div class="py-6 px-6">
                            {{ $header }}
                        </div>
                    </header>
                @endif

                <main class="p-6">
                    {{ $slot }}
                </main>
            </div>

        </div>
        </div>
    </body>
</html>

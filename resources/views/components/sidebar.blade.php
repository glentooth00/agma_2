<!-- resources/views/components/sidebar.blade.php -->
<aside class="w-64 h-screen bg-gray-900 text-white flex flex-col fixed left-0 top-0">
    <!-- Sidebar Header / Logo -->
    <div class="h-16 flex items-center justify-center border-b border-gray-800 font-bold text-xl tracking-wider">
        {{ $brand ?? 'MY APP' }}
    </div>

    <!-- Navigation Links -->
    <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
        {{ $slot }}
    </nav>

    <!-- Sidebar Footer -->
    @if(isset($footer))
        <div class="p-4 border-t border-gray-800 text-sm text-gray-400">
            {{ $footer }}
        </div>
    @endif
</aside>

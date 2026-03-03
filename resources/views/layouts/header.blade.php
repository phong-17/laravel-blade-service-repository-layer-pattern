<header class="bg-white shadow-md">
    <nav class="container mx-auto px-4">
        <div class="flex items-center justify-between h-16">
            <!-- Logo -->
            <div class="flex-shrink-0">
                <a href="/" class="text-2xl font-bold text-blue-600">
                    AWS Learn
                </a>
            </div>

            <!-- Desktop Menu -->
            <div class="hidden md:flex md:items-center md:space-x-1">
                @if (isset($menus) && $menus->count() > 0)
                    @foreach ($menus as $menu)
                        <a href="{{ route('menus.blog', ['slug' => $menu->slug]) }}"
                            class="px-4 py-2 rounded-md text-sm font-medium text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors duration-200 flex items-center gap-2">
                            @if ($menu->icon)
                                <i class="{{ $menu->icon }}"></i>
                            @endif
                            {{ $menu->title }}
                        </a>
                    @endforeach
                @else
                    <p class="text-gray-500 text-sm">No menus available</p>
                @endif
            </div>

            <!-- Mobile menu button -->
            <div class="md:hidden">
                <button type="button" id="mobile-menu-button"
                    class="inline-flex items-center justify-center p-2 rounded-md text-gray-700 hover:text-blue-600 hover:bg-blue-50 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-blue-500">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden pb-3 pt-2 space-y-1">
            @if (isset($menus) && $menus->count() > 0)
                @foreach ($menus as $menu)
                    <a href="{{ route('menus.blog', ['slug' => $menu->slug]) }}"
                        class="block px-4 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors duration-200">
                        @if ($menu->icon)
                            <i class="{{ $menu->icon }}"></i>
                        @endif
                        {{ $menu->title }}
                    </a>
                @endforeach
            @else
                <p class="px-4 py-2 text-gray-500 text-sm">No menus available</p>
            @endif
        </div>
    </nav>
</header>

<script>
    // Toggle mobile menu
    document.getElementById('mobile-menu-button')?.addEventListener('click', function() {
        const mobileMenu = document.getElementById('mobile-menu');
        mobileMenu.classList.toggle('hidden');
    });
</script>

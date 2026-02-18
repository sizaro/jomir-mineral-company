<div x-data="{ open: false }" class="md:hidden">

    {{-- Hamburger --}}
    <button @click="open = true"
            class="p-2 text-white hover:text-yellow-500">
        ☰
    </button>

    {{-- Overlay --}}
    <div x-show="open"
         x-transition.opacity
         class="fixed inset-0 bg-black/40 z-40"
         @click="open = false">
    </div>

    {{-- Slide Panel --}}
    <div x-show="open"
         x-transition:enter="transition transform duration-300"
         x-transition:enter-start="translate-x-full"
         x-transition:enter-end="translate-x-0"
         x-transition:leave="transition transform duration-300"
         x-transition:leave-start="translate-x-0"
         x-transition:leave-end="translate-x-full"
         class="fixed top-0 right-0 h-full w-80 bg-white shadow-xl z-50">

        <div class="p-6 space-y-6">

            {{-- Close Button --}}
            <div class="flex justify-between items-center">
                <span class="font-semibold text-lg">Menu</span>
                <button @click="open = false" class="text-gray-600">✕</button>
            </div>

            <nav class="flex flex-col space-y-4 mt-6">

                <a href="{{ url('/') }}"
                   class="pl-3 border-l-4
                   {{ request()->routeIs('home')
                        ? 'text-green-600 border-green-600 font-semibold'
                        : 'border-transparent hover:border-amber-400 hover:text-amber-600' }}">
                    Home
                </a>

                <a href="{{ url('/services') }}"
                   class="pl-3 border-l-4
                   {{ request()->routeIs('services')
                        ? 'text-green-600 border-green-600 font-semibold'
                        : 'border-transparent hover:border-amber-400 hover:text-amber-600' }}">
                    Services
                </a>

                <a href="{{ url('/about') }}"
                   class="pl-3 border-l-4
                   {{ request()->routeIs('about')
                        ? 'text-green-600 border-green-600 font-semibold'
                        : 'border-transparent hover:border-amber-400 hover:text-amber-600' }}">
                    About
                </a>

                <a href="{{ url('/products') }}"
                   class="pl-3 border-l-4
                   {{ request()->routeIs('products')
                        ? 'text-green-600 border-green-600 font-semibold'
                        : 'border-transparent hover:border-amber-400 hover:text-amber-600' }}">
                    Products
                </a>

                <a href="{{ url('/contact') }}"
                   class="pl-3 border-l-4
                   {{ request()->routeIs('contact')
                        ? 'text-green-600 border-green-600 font-semibold'
                        : 'border-transparent hover:border-amber-400 hover:text-amber-600' }}">
                    Contact
                </a>

            </nav>

        </div>
    </div>

</div>

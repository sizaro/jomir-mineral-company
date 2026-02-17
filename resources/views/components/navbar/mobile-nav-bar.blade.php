<div x-data="{ open: false }" class="md:hidden relative">

    <button @click="open = !open"
            class="p-2 text-neutral-700">
        ☰
    </button>

    <div x-show="open"
         x-transition
         class="absolute top-14 left-0 w-full bg-white shadow-lg border-t">

        <div class="flex flex-col px-6 py-4 space-y-4">

            <a href="{{ url('/') }}" class="hover:text-amber-600">Home</a>
            <a href="{{ url('/services') }}" class="hover:text-amber-400">Services</a>
            <a href="{{ url('/about') }}" class="hover:text-amber-400">About</a>
            <a href="{{ url('/products') }}" class="hover:text-amber-400">Products</a>
            <a href="{{ url('/contact') }}" class="hover:text-amber-400">Contact</a>

            <a href="{{ url('/login') }}"
               class="mt-2 bg-amber-500 text-white px-4 py-2 rounded-lg text-center">
                Login
            </a>

        </div>

    </div>
</div>

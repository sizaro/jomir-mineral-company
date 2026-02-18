<div class="hidden md:flex md:space-x-8 md:items-center">

    <a href="{{ url('/') }}"
       class="text-sm font-medium transition pb-1 border-b-2
       {{ request()->routeIs('home') ? 'text-green-400 border-green-400' : 'text-white border-transparent hover:text-amber-400 hover:border-amber-400' }}">
        Home
    </a>

    <a href="{{ url('/services') }}"
       class="text-sm font-medium transition pb-1 border-b-2
       {{ request()->routeIs('services') ? 'text-green-400 border-green-400' : 'text-white border-transparent hover:text-amber-400 hover:border-amber-400' }}">
        Services
    </a>

    <a href="{{ url('/about') }}"
       class="text-sm font-medium transition pb-1 border-b-2
       {{ request()->routeIs('about') ? 'text-green-400 border-green-400' : 'text-white border-transparent hover:text-amber-400 hover:border-amber-400' }}">
        About
    </a>

    <a href="{{ url('/products') }}"
       class="text-sm font-medium transition pb-1 border-b-2
       {{ request()->routeIs('products') ? 'text-green-400 border-green-400' : 'text-white border-transparent hover:text-amber-400 hover:border-amber-400' }}">
        Products
    </a>

    <a href="{{ url('/contact') }}"
       class="text-sm font-medium transition pb-1 border-b-2
       {{ request()->routeIs('contact') ? 'text-green-400 border-green-400' : 'text-white border-transparent hover:text-amber-400 hover:border-amber-400' }}">
        Contact
    </a>

</div>

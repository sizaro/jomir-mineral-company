<div
  class="w-full bg-sky-800 border-b border-sky-800/30
         flex items-center justify-between
         px-4 py-3
         sticky top-0 z-50"
>
  <!-- Logo -->
  <div class="flex-shrink-0 flex items-center">
    <a
      href="{{ url('/') }}"
      class="text-xl font-bold text-white tracking-wide hover:text-yellow-500 transition"
    >
      Jomir Mineral Company
    </a>
  </div>

  {{-- Desktop Menu --}}
  <x-navbar.desktop-nav-bar />

  {{-- Mobile Menu --}}
  <x-navbar.mobile-nav-bar />
</div>

<?php

use Livewire\Component;
use Livewire\Attributes\Layout;

new #[Layout('layouts::public', [
    'title' => 'Home',
    'description' => 'Strategic Mineral Extraction Across The Globe'
])] class extends Component
{
    public array $stats = [
        ['value' => '15+', 'label' => 'Mining Sites'],
        ['value' => '250K+', 'label' => 'Tons Extracted'],
        ['value' => '10+', 'label' => 'Global Partners'],
        ['value' => '20+', 'label' => 'Years Experience'],
    ];

    public array $minerals = [
        ['name' => 'Gold', 'image' => 'gold.jpg'],
        ['name' => 'Copper', 'image' => 'copper.jpg'],
        ['name' => 'Mercury', 'image' => 'mercury.jpg'],
    ];

    public array $whatWeDo = [
        ['title' => 'Exploration & Geological Surveys', 'desc' => 'Advanced geological studies and exploration for strategic mineral deposits.', 'image' => 'exploration.jpg'],
        ['title' => 'Mineral Extraction & Processing', 'desc' => 'Efficient and responsible mining and processing operations.', 'image' => 'processing.jpg'],
        ['title' => 'Export & Global Trade', 'desc' => 'Delivering premium minerals to global markets with full compliance.', 'image' => 'export.jpg'],
    ];

    public array $howWeDoIt = [
        ['title' => 'Sustainable Practices', 'desc' => 'We prioritize eco-friendly mining to preserve natural habitats.', 'image' => 'sustainability.jpg'],
        ['title' => 'Modern Equipment', 'desc' => 'State-of-the-art machinery ensures efficiency and safety.', 'image' => 'equipment.jpg'],
        ['title' => 'Skilled Workforce', 'desc' => 'Highly trained teams executing operations with precision.', 'image' => 'workforce.jpg'],
    ];
};

?>

<div class="bg-gray-50 text-black overflow-x-hidden">

    {{-- ================= HERO ================= --}}
    <header class="relative">

        <x-navbar.nav-bar />

        {{-- Desktop --}}
        <div class="hidden md:block relative h-[90vh]">
            <img src="/images/Gold.jpg.webp"
                 class="absolute inset-0 w-full h-full object-cover"
                 alt="Mining Operations">
            <div class="absolute inset-0 bg-black/60"></div>
            <div class="relative z-10 flex items-center h-full max-w-7xl mx-auto px-6">
                <div class="max-w-2xl"
                     x-data="{ show: false }"
                     x-init="setTimeout(() => show = true, 200)"
                     :class="show ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-10'"
                     class="transition-all duration-1000">
                    <h1 class="text-5xl font-bold mb-6 leading-tight text-gray-100">
                        Powering The World's Future Through Responsible Mining
                    </h1>
                    <p class="text-gray-200 mb-8 text-lg">
                        Delivering sustainable minerals that drive growth and empower communities
                    </p>
                    <a href="#contact"
                       class="inline-block px-8 py-4 bg-yellow-500 text-black font-semibold rounded
                              hover:bg-yellow-600 transition duration-300">
                        Explore Our Operations
                    </a>
                </div>
            </div>
        </div>

        {{-- Mobile --}}
        <div class="md:hidden">
            <img src="/images/Gold.jpg.webp"
                 class="w-full h-[350px] object-cover"
                 alt="Mining">
            <div class="bg-gray-200 px-6 py-12 text-left">
                <h1 class="text-2xl font-bold mb-6 leading-tight text-blue-800">
                        Powering The World's Future Through Responsible Mining
                    </h1>
                    <p class="text-blue-800 mb-8 text-lg">
                        Delivering sustainable minerals that drive growth and empower communities
                    </p>
                <a href="#contact"
                   class="inline-block px-6 py-3 bg-yellow-500 text-black font-semibold rounded
                          hover:bg-yellow-600 transition duration-300">
                    Explore
                </a>
            </div>
        </div>

    </header>

    {{-- ================= ABOUT ================= --}}
    <section class="py-24 bg-white max-w-4xl mx-auto px-6 text-center">
    <h2 class="text-3xl font-bold mb-6 text-blue-800">
        About Jomir Mineral Company
        <span class="block w-16 h-1 bg-yellow-500 mt-3 mx-auto"></span>
    </h2>
    <p class="text-gray-700 leading-relaxed">
        Jomir Mineral Company is a leading African mining enterprise specializing in the responsible extraction of gold, copper, and other strategic minerals. 
        With decades of experience, we combine advanced technology, sustainable practices, and a highly skilled workforce to deliver premium minerals while supporting local communities and protecting the environment.
    </p>
</section>


    {{-- ================= WHAT WE DO ================= --}}
    <section class="py-24 bg-gray-50">
        <div class="max-w-7xl mx-auto px-6">
            <h2 class="text-3xl font-bold text-center text-blue-800 mb-16">
                What We Do
            </h2>
            <div class="grid md:grid-cols-3 gap-10">
                @foreach($whatWeDo as $item)
                    <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg hover:-translate-y-2 transition duration-500">
                        <img src="{{ asset('images/' . $item['image']) }}"
                             class="w-full h-40 object-cover rounded mb-4 group-hover:scale-105 transition duration-700"
                             loading="lazy" alt="{{ $item['title'] }}">
                        <h3 class="text-xl font-semibold mb-2 text-blue-800">{{ $item['title'] }}</h3>
                        <p class="text-gray-600 text-sm">{{ $item['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ================= HOW WE DO IT ================= --}}
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <h2 class="text-3xl font-bold text-center text-blue-800 mb-16">
                How We Do It
            </h2>
            <div class="grid md:grid-cols-3 gap-10">
                @foreach($howWeDoIt as $item)
                    <div class="relative group rounded-xl overflow-hidden shadow hover:shadow-lg transition duration-500">
                        <img src="{{ asset('images/' . $item['image']) }}"
                             class="w-full h-56 object-cover group-hover:scale-105 transition duration-700"
                             loading="lazy" alt="{{ $item['title'] }}">
                        <div class="absolute inset-0 bg-black/50 flex flex-col justify-center items-center opacity-0 group-hover:opacity-100 transition duration-500 p-4">
                            <h3 class="text-xl font-semibold text-yellow-500 mb-2">{{ $item['title'] }}</h3>
                            <p class="text-gray-200 text-sm text-center">{{ $item['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ================= MINERALS ================= --}}
    <section class="py-24 bg-gray-50">
        <div class="max-w-7xl mx-auto px-6">
            <h2 class="text-3xl font-bold text-center text-blue-800 mb-16">
                Our Minerals
            </h2>
            <div class="grid md:grid-cols-3 gap-10">
                @foreach($minerals as $mineral)
                    <div class="group bg-white rounded-xl overflow-hidden border border-gray-200 hover:border-yellow-500 hover:-translate-y-2 transition duration-500">
                        <img src="{{ asset('images/' . $mineral['image']) }}"
                             loading="lazy"
                             class="w-full h-56 object-cover group-hover:scale-110 transition duration-700"
                             alt="{{ $mineral['name'] }}">
                        <div class="p-6">
                            <h3 class="text-xl font-semibold text-yellow-500">{{ $mineral['name'] }}</h3>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ================= STATS ================= --}}
    <section class="py-24 bg-black text-white">
        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-4 gap-10 text-center">
            @foreach($stats as $stat)
                <div class="hover:text-yellow-400 transition duration-300">
                    <h3 class="text-4xl font-bold mb-2 text-blue-800">{{ $stat['value'] }}</h3>
                    <p class="text-gray-300 text-sm">{{ $stat['label'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ================= CTA ================= --}}
    <section id="contact" class="py-24 text-center bg-gray-200 text-blue-800">
        <h2 class="text-3xl font-bold mb-6 text-blue-800">Partner With Jomir Mineral Company</h2>
        <a href="#"
           class="inline-block px-10 py-4 bg-yellow-600 text-white font-semibold rounded
                  hover:bg-yellow-500 transition duration-300">
            Contact Our Team
        </a>
    </section>

</div>

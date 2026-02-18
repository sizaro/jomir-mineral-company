<?php

use Livewire\Component;
use Livewire\Attributes\Layout;

new #[Layout('layouts::public', [
    'title' => 'Products',
    'description' => 'Premium Gold, Copper & Strategic Mineral Supply'
])] class extends Component
{
    public array $products = [
        [
            'name' => 'Gold (Au)',
            'desc' => 'High-purity gold sourced through responsible mining operations, suitable for industrial, investment, and commercial applications.',
            'image' => 'gold.jpg'
        ],
        [
            'name' => 'Copper (Cu)',
            'desc' => 'Premium-grade copper extracted and processed to meet global industrial standards for construction and manufacturing.',
            'image' => 'copper.jpg'
        ],
        [
            'name' => 'Mercury (Hg)',
            'desc' => 'Strategically sourced mercury processed under strict safety and regulatory compliance standards.',
            'image' => 'mercury.jpg'
        ],
        [
            'name' => 'Industrial Mineral Blends',
            'desc' => 'Custom mineral blends prepared to meet specific industrial and commercial project requirements.',
            'image' => 'minerals.jpg'
        ],
        [
            'name' => 'Refined Ore Concentrates',
            'desc' => 'Processed and refined concentrates ready for international shipment and further industrial application.',
            'image' => 'processing.jpg'
        ],
        [
            'name' => 'Bulk Export Shipments',
            'desc' => 'Large-scale mineral supply solutions for international partners and global commodity markets.',
            'image' => 'export.jpg'
        ],
    ];
};

?>

<div class="bg-gray-50 text-black overflow-x-hidden">

    {{-- ================= HERO ================= --}}
    <header class="relative">

        <x-navbar.nav-bar />

        <div class="relative h-[50vh]">
            <div class="absolute inset-0 bg-black/60"></div>

            <div class="relative z-10 flex items-center h-full max-w-7xl mx-auto px-6">
                <div class="max-w-2xl">
                    <h1 class="text-4xl md:text-5xl font-bold mb-6 text-gray-100">
                        Premium Mineral Products for Global Markets
                    </h1>
                    <p class="text-gray-200 text-lg">
                        Supplying responsibly sourced minerals with consistent quality and international compliance.
                    </p>
                </div>
            </div>
        </div>

    </header>

    {{-- ================= INTRO ================= --}}
    <section class="py-20 bg-white max-w-4xl mx-auto px-6 text-center">
        <h2 class="text-3xl font-bold mb-6 text-blue-800">
            Our Product Portfolio
            <span class="block w-16 h-1 bg-yellow-500 mt-3 mx-auto"></span>
        </h2>
        <p class="text-gray-700 leading-relaxed">
            Jomir Mineral Company delivers high-quality minerals extracted and processed under strict operational, environmental, and international trade standards.
        </p>
    </section>

    {{-- ================= PRODUCTS GRID ================= --}}
    <section class="py-24 bg-gray-50">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid md:grid-cols-3 gap-10">

                @foreach($products as $product)
                    <div class="bg-white rounded-xl shadow hover:shadow-lg hover:-translate-y-2 transition duration-500 overflow-hidden group border border-gray-200 hover:border-yellow-500">

                        <img src="{{ asset('images/' . $product['image']) }}"
                             class="w-full h-52 object-cover group-hover:scale-105 transition duration-700"
                             loading="lazy"
                             alt="{{ $product['name'] }}">

                        <div class="p-6">
                            <h3 class="text-xl font-semibold text-blue-800 mb-3">
                                {{ $product['name'] }}
                            </h3>
                            <p class="text-gray-600 text-sm leading-relaxed">
                                {{ $product['desc'] }}
                            </p>

                            <a href="#contact"
                               class="inline-block mt-4 text-yellow-600 font-semibold hover:underline">
                                Request Specification →
                            </a>
                        </div>

                    </div>
                @endforeach

            </div>
        </div>
    </section>

    {{-- ================= QUALITY SECTION ================= --}}
    <section class="py-24 bg-white">
        <div class="max-w-6xl mx-auto px-6 text-center">
            <h2 class="text-3xl font-bold text-blue-800 mb-12">
                Quality & Compliance
            </h2>

            <div class="grid md:grid-cols-3 gap-10">

                <div class="bg-gray-50 p-8 rounded-xl shadow">
                    <h3 class="text-lg font-semibold text-blue-800 mb-3">Strict Quality Control</h3>
                    <p class="text-gray-600 text-sm">
                        Every batch undergoes inspection to ensure purity, grading accuracy, and international compliance.
                    </p>
                </div>

                <div class="bg-gray-50 p-8 rounded-xl shadow">
                    <h3 class="text-lg font-semibold text-blue-800 mb-3">Certified Processing</h3>
                    <p class="text-gray-600 text-sm">
                        Modern facilities and controlled environments guarantee consistent mineral quality.
                    </p>
                </div>

                <div class="bg-gray-50 p-8 rounded-xl shadow">
                    <h3 class="text-lg font-semibold text-blue-800 mb-3">Global Export Standards</h3>
                    <p class="text-gray-600 text-sm">
                        Full documentation, regulatory compliance, and reliable international logistics.
                    </p>
                </div>

            </div>
        </div>
    </section>

    {{-- ================= CTA ================= --}}
    <section id="contact" class="py-24 bg-gray-200 text-center">
        <h2 class="text-3xl font-bold mb-6 text-blue-800">
            Interested in Our Products?
        </h2>
        <a href="#"
           class="inline-block px-10 py-4 bg-yellow-600 text-white font-semibold rounded
                  hover:bg-yellow-500 transition duration-300">
            Contact Our Sales Team
        </a>
    </section>

</div>

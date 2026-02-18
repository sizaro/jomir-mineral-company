<?php

use Livewire\Component;
use Livewire\Attributes\Layout;

new #[Layout('layouts::public', [
    'title' => 'Services',
    'description' => 'Comprehensive Mining & Mineral Solutions'
])] class extends Component
{
    public array $services = [
        [
            'title' => 'Geological Exploration',
            'desc' => 'Comprehensive geological surveys and feasibility studies to identify high-value mineral deposits using advanced mapping and data analysis technologies.',
            'image' => 'exploration.jpg'
        ],
        [
            'title' => 'Mineral Extraction',
            'desc' => 'Efficient and responsible extraction of gold, copper, and strategic minerals using modern equipment and strict safety standards.',
            'image' => 'mining.jpg'
        ],
        [
            'title' => 'Ore Processing & Refining',
            'desc' => 'High-performance processing facilities ensuring maximum mineral recovery and premium-grade output for global markets.',
            'image' => 'processing.jpg'
        ],
        [
            'title' => 'Logistics & Export',
            'desc' => 'Reliable transportation, compliance management, and international export services delivering minerals worldwide.',
            'image' => 'export.jpg'
        ],
        [
            'title' => 'Environmental Management',
            'desc' => 'Sustainable land restoration, environmental monitoring, and eco-conscious operational practices.',
            'image' => 'sustainability.jpg'
        ],
        [
            'title' => 'Consulting & Partnerships',
            'desc' => 'Strategic advisory services and investment partnerships supporting mining development across Africa.',
            'image' => 'consulting.jpg'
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
                        Comprehensive Mining & Mineral Services
                    </h1>
                    <p class="text-gray-200 text-lg">
                        From exploration to global export, Jomir delivers end-to-end mineral solutions with precision and responsibility.
                    </p>
                </div>
            </div>
        </div>

    </header>

    {{-- ================= INTRO ================= --}}
    <section class="py-20 bg-white max-w-4xl mx-auto px-6 text-center">
        <h2 class="text-3xl font-bold mb-6 text-blue-800">
            Our Expertise
            <span class="block w-16 h-1 bg-yellow-500 mt-3 mx-auto"></span>
        </h2>
        <p class="text-gray-700 leading-relaxed">
            Jomir Mineral Company provides integrated mining services covering the full mineral lifecycle, ensuring operational excellence, environmental responsibility, and global compliance.
        </p>
    </section>

    {{-- ================= SERVICES GRID ================= --}}
    <section class="py-24 bg-gray-50">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid md:grid-cols-3 gap-10">

                @foreach($services as $service)
                    <div class="bg-white rounded-xl shadow hover:shadow-lg hover:-translate-y-2 transition duration-500 overflow-hidden group border border-gray-200 hover:border-yellow-500">

                        <img src="{{ asset('images/' . $service['image']) }}"
                             class="w-full h-48 object-cover group-hover:scale-105 transition duration-700"
                             loading="lazy"
                             alt="{{ $service['title'] }}">

                        <div class="p-6">
                            <h3 class="text-xl font-semibold text-blue-800 mb-3">
                                {{ $service['title'] }}
                            </h3>
                            <p class="text-gray-600 text-sm leading-relaxed">
                                {{ $service['desc'] }}
                            </p>
                        </div>

                    </div>
                @endforeach

            </div>
        </div>
    </section>

    {{-- ================= PROCESS SECTION ================= --}}
    <section class="py-24 bg-white">
        <div class="max-w-6xl mx-auto px-6 text-center">
            <h2 class="text-3xl font-bold text-blue-800 mb-12">
                How We Deliver Excellence
            </h2>

            <div class="grid md:grid-cols-3 gap-10">

                <div class="bg-gray-50 p-8 rounded-xl shadow">
                    <h3 class="text-lg font-semibold text-blue-800 mb-3">Strategic Planning</h3>
                    <p class="text-gray-600 text-sm">
                        Detailed project assessments and structured operational planning.
                    </p>
                </div>

                <div class="bg-gray-50 p-8 rounded-xl shadow">
                    <h3 class="text-lg font-semibold text-blue-800 mb-3">Operational Execution</h3>
                    <p class="text-gray-600 text-sm">
                        Advanced equipment, skilled teams, and strict safety protocols.
                    </p>
                </div>

                <div class="bg-gray-50 p-8 rounded-xl shadow">
                    <h3 class="text-lg font-semibold text-blue-800 mb-3">Sustainable Impact</h3>
                    <p class="text-gray-600 text-sm">
                        Environmental protection and long-term community engagement.
                    </p>
                </div>

            </div>
        </div>
    </section>

    {{-- ================= CTA ================= --}}
    <section class="py-24 bg-gray-200 text-center">
        <h2 class="text-3xl font-bold mb-6 text-blue-800">
            Let’s Build the Future Together
        </h2>
        <a href="#contact"
           class="inline-block px-10 py-4 bg-yellow-600 text-white font-semibold rounded
                  hover:bg-yellow-500 transition duration-300">
            Request a Consultation
        </a>
    </section>

</div>

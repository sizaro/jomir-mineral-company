<?php

use Livewire\Component;
use Livewire\Attributes\Layout;

new #[Layout('layouts::public', [
    'title' => 'About Us',
    'description' => 'Learn about Jomir Mineral Company, our mission, operations, and commitment to responsible mining.'
])] class extends Component
{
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
                        Building Africa’s Mineral Future
                    </h1>
                    <p class="text-gray-200 text-lg">
                        Committed to responsible mining, sustainable growth, and global mineral supply excellence.
                    </p>
                </div>
            </div>
        </div>

    </header>

    {{-- ================= COMPANY OVERVIEW ================= --}}
    <section class="py-24 bg-white max-w-4xl mx-auto px-6 text-center">
        <h2 class="text-3xl font-bold mb-6 text-blue-800">
            About Jomir Mineral Company
            <span class="block w-16 h-1 bg-yellow-500 mt-3 mx-auto"></span>
        </h2>
        <p class="text-gray-700 leading-relaxed">
            Jomir Mineral Company is a Ghana-based mining enterprise specializing in the responsible extraction, processing, and export of gold, copper, and strategic minerals, delivering consistent value through operational excellence, regulatory compliance, and sustainable resource management.
        </p>
    </section>

    {{-- ================= MISSION & VISION ================= --}}
    <section class="py-24 bg-gray-50">
        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-16">

            <div class="bg-white p-10 rounded-xl shadow">
                <h3 class="text-2xl font-bold text-blue-800 mb-4">
                    Our Mission
                </h3>
                <p class="text-gray-600 leading-relaxed">
                    To responsibly develop mineral resources while upholding the highest standards of safety, environmental stewardship, and ethical trade, creating long-term value for our partners and communities.
                </p>
            </div>

            <div class="bg-white p-10 rounded-xl shadow">
                <h3 class="text-2xl font-bold text-blue-800 mb-4">
                    Our Vision
                </h3>
                <p class="text-gray-600 leading-relaxed">
                    To become a leading African mineral supplier recognized globally for quality, integrity, innovation, and sustainable mining practices.
                </p>
            </div>

        </div>
    </section>

    {{-- ================= OPERATIONS ================= --}}
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-16 items-center">

            <div>
                <img src="/images/operations.jpg"
                     class="rounded-xl shadow-lg"
                     alt="Mining Operations">
            </div>

            <div>
                <h2 class="text-3xl font-bold text-blue-800 mb-6">
                    Our Operations
                </h2>
                <p class="text-gray-600 leading-relaxed mb-6">
                    Jomir operates through structured mining, processing, and logistics systems that ensure mineral purity, operational efficiency, and compliance with both local and international regulations.
                </p>
                <p class="text-gray-600 leading-relaxed">
                    Our integrated approach allows us to manage the entire supply chain — from extraction and refining to export documentation and global delivery — guaranteeing reliability and consistency for our international partners.
                </p>
            </div>

        </div>
    </section>

    {{-- ================= VALUES ================= --}}
    <section class="py-24 bg-gray-50">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <h2 class="text-3xl font-bold text-blue-800 mb-12">
                Our Core Values
            </h2>

            <div class="grid md:grid-cols-3 gap-10">

                <div class="bg-white p-8 rounded-xl shadow">
                    <h3 class="text-lg font-semibold text-blue-800 mb-3">
                        Integrity
                    </h3>
                    <p class="text-gray-600 text-sm">
                        Transparent business practices and ethical operations guide every decision we make.
                    </p>
                </div>

                <div class="bg-white p-8 rounded-xl shadow">
                    <h3 class="text-lg font-semibold text-blue-800 mb-3">
                        Sustainability
                    </h3>
                    <p class="text-gray-600 text-sm">
                        Responsible resource management and environmental care are central to our operations.
                    </p>
                </div>

                <div class="bg-white p-8 rounded-xl shadow">
                    <h3 class="text-lg font-semibold text-blue-800 mb-3">
                        Excellence
                    </h3>
                    <p class="text-gray-600 text-sm">
                        Continuous improvement and operational precision ensure consistent product quality.
                    </p>
                </div>

            </div>
        </div>
    </section>

    {{-- ================= CTA ================= --}}
    <section class="py-24 bg-gray-200 text-center">
        <h2 class="text-3xl font-bold mb-6 text-blue-800">
            Partner With Jomir Mineral Company
        </h2>
        <a href="/contact"
           class="inline-block px-10 py-4 bg-yellow-600 text-white font-semibold rounded
                  hover:bg-yellow-500 transition duration-300">
            Contact Our Team
        </a>
    </section>

</div>

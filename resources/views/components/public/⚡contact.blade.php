<?php

use Livewire\Component;
use Livewire\Attributes\Layout;

new #[Layout('layouts::public', [
    'title' => 'Contact Us',
    'description' => 'Get in touch with Jomir Mineral Company for partnerships, product inquiries and export information.'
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
                        Let’s Build Strategic Partnerships
                    </h1>
                    <p class="text-gray-200 text-lg">
                        Reach out to our team for product specifications, export inquiries, and long-term supply agreements.
                    </p>
                </div>
            </div>
        </div>

    </header>

    {{-- ================= CONTACT SECTION ================= --}}
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-16">

            {{-- Contact Info --}}
            <div>
                <h2 class="text-3xl font-bold mb-6 text-blue-800">
                    Contact Information
                    <span class="block w-16 h-1 bg-yellow-500 mt-3"></span>
                </h2>

                <p class="text-gray-600 mb-8 leading-relaxed">
                    Our team is available to discuss mineral supply contracts, export logistics, and strategic collaboration opportunities.
                </p>

                <div class="space-y-6 text-gray-700">

                    <div>
                        <h3 class="font-semibold text-blue-800">Head Office</h3>
                        <p>Kampala, Uganda</p>
                    </div>

                    <div>
                        <h3 class="font-semibold text-blue-800">Email</h3>
                        <p>info@jomirminerals.com</p>
                    </div>

                    <div>
                        <h3 class="font-semibold text-blue-800">Phone</h3>
                        <p>+256 000 000 000</p>
                    </div>

                    <div>
                        <h3 class="font-semibold text-blue-800">Business Hours</h3>
                        <p>Monday – Friday | 8:00 AM – 5:00 PM</p>
                    </div>

                </div>
            </div>

            {{-- Contact Form --}}
            <div class="bg-gray-50 p-10 rounded-xl shadow">

                <h2 class="text-2xl font-bold mb-8 text-blue-800">
                    Send Us a Message
                </h2>

                <form class="space-y-6">

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Full Name
                        </label>
                        <input type="text"
                               class="w-full px-4 py-3 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-yellow-500"
                               placeholder="Your Name">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Email Address
                        </label>
                        <input type="email"
                               class="w-full px-4 py-3 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-yellow-500"
                               placeholder="your@email.com">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Subject
                        </label>
                        <input type="text"
                               class="w-full px-4 py-3 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-yellow-500"
                               placeholder="Inquiry Subject">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Message
                        </label>
                        <textarea rows="5"
                                  class="w-full px-4 py-3 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-yellow-500"
                                  placeholder="Write your message..."></textarea>
                    </div>

                    <button type="submit"
                            class="w-full py-4 bg-yellow-600 text-white font-semibold rounded
                                   hover:bg-yellow-500 transition duration-300">
                        Submit Inquiry
                    </button>

                </form>

            </div>

        </div>
    </section>

    {{-- ================= MAP / LOCATION SECTION ================= --}}
    <section class="py-24  text-center">
        <h2 class="text-3xl font-bold mb-6 text-blue-800">
            Our Location
        </h2>
        <p class="text-gray-700 mb-8">
            Strategically located in Uganda to serve regional and international markets efficiently.
        </p>

        <div class="max-w-5xl mx-auto px-6 flex justify-center items-center p-4">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d31917.831152417424!2d32.611404201248845!3d0.3836140372396944!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x177db75dc54a9d87%3A0x619d8fa09dfa8bc6!2sNamugongo%2C%20Kampala!5e0!3m2!1sen!2sug!4v1771398264350!5m2!1sen!2sug" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </section>

</div>

@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')
<section class="py-16 bg-gray-50">
    <div class="container mx-auto">
        {{-- Heading --}}
        <div class="text-center mb-12">
            <small class="text-blue-600 font-semibold uppercase">Contact Us</small>
            <h2 class="text-3xl md:text-4xl font-bold mt-2">If you have any comments <br> please apply now</h2>
        </div>

        <div class="grid md:grid-cols-2 gap-10 items-center">
            {{-- foto kiri --}}
            <div class="flex justify-center">
                <img src="{{ asset('https://media.tenor.com/AhYfXfT0qVcAAAAM/call-me-call.gif') }}" alt="Contact" class="max-w-sm rounded-xl shadow-lg">
            </div>

            {{-- form kanan --}}
            <div>
                <h3 class="text-xl font-semibold text-blue-600 mb-4">Send Your Message</h3>
                <p class="text-gray-500 text-sm mb-6">
                    The contact form is currently inactive. Get a functional and working contact form with Ajax & PHP in a few minutes. 
                    Just copy and paste the files, add a little code and you’re done. 
                    <a href="#" class="text-blue-600 font-semibold">Download Now.</a>
                </p>

                <form action="#" method="POST" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-2 gap-4">
                        <input type="text" name="name" placeholder="Your Name"
                            class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <input type="email" name="email" placeholder="Your Email"
                            class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <input type="text" name="phone" placeholder="Your Phone"
                            class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <input type="text" name="project" placeholder="Your Project"
                            class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>

                    <input type="text" name="subject" placeholder="Subject"
                        class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">

                    <textarea name="message" rows="4" placeholder="Message"
                        class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none"></textarea>

                    <button type="submit"
                        class="w-full bg-blue-600 text-white font-semibold py-3 rounded-lg hover:bg-blue-700 transition">
                        Send Message
                    </button>
                </form>
            </div>
        </div>

<section class="mb-16 mt-16 pb-12">
    <div class="container mx-auto">
        <iframe 
            src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d3020.8788099624167!2d107.05761!3d-6.280597!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e698f0038ba2015%3A0x9e7eb65c4054aa31!2sPT.SRIWIJAYA%20ABADI%20SOLUSINDO!5e1!3m2!1sid!2sid!4v1756318784581!5m2!1sid!2sid" 
            class="w-full h-150 rounded-lg shadow" 
            allowfullscreen="" loading="lazy">
        </iframe>
    </div>
</section>      
        </div>
    </div>
@endsection

<footer class="bg-gray-900 text-gray-300 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid sm:grid-cols-2 md:grid-cols-4 gap-8">
            <div>
                <p class="text-xl font-bold text-white mb-4">ZenithaLMS</p>
                <p class="text-gray-400">A learning management system built with Laravel.</p>
            </div>
            <div>
                <h2 class="text-white font-semibold mb-4">Product</h2>
                <ul class="space-y-2">
                    <li><a href="{{ route('features') }}" class="hover:text-white">Features</a></li>
                    <li><a href="{{ route('pricing') }}" class="hover:text-white">Pricing</a></li>
                </ul>
            </div>
            <div>
                <h2 class="text-white font-semibold mb-4">Explore</h2>
                <ul class="space-y-2">
                    <li><a href="{{ route('zenithalms.courses.index') }}" class="hover:text-white">Courses</a></li>
                    <li><a href="{{ route('zenithalms.ebooks.index') }}" class="hover:text-white">Ebooks</a></li>
                    <li><a href="{{ route('zenithalms.blog.index') }}" class="hover:text-white">Blog</a></li>
                </ul>
            </div>
            <div>
                <h2 class="text-white font-semibold mb-4">Company</h2>
                <ul class="space-y-2">
                    <li><a href="{{ route('about') }}" class="hover:text-white">About</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-white">Contact</a></li>
                    <li><a href="{{ route('privacy') }}" class="hover:text-white">Privacy Policy</a></li>
                </ul>
            </div>
        </div>
        <p class="border-t border-gray-800 mt-8 pt-8 text-center">&copy; {{ date('Y') }} ZenithaLMS. All rights reserved.</p>
    </div>
</footer>
@if ($whatsapp = preg_replace('/\D/', '', (string) config('zenithalms.contact.whatsapp')))
    <a href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener" aria-label="Chat on WhatsApp"
       class="fixed bottom-6 end-6 z-50 bg-green-600 hover:bg-green-700 text-white font-semibold px-5 py-3 rounded-full shadow-lg">WhatsApp</a>
@endif

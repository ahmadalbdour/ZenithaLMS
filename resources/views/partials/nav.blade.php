@php($links = ['home' => 'Home', 'zenithalms.courses.index' => 'Courses', 'features' => 'Features', 'pricing' => 'Pricing', 'about' => 'About', 'contact' => 'Contact'])
<nav class="bg-white shadow-lg sticky top-0 z-50" x-data="{ menuOpen: false }" @keydown.escape="menuOpen = false" aria-label="Main">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <a href="{{ route('home') }}" class="flex items-center gap-3 text-xl sm:text-2xl font-bold text-gray-900">
                    <span class="w-8 h-8 bg-gradient-to-r from-blue-600 to-blue-700 rounded-lg" aria-hidden="true"></span>
                    ZenithaLMS
                </a>
                <div class="hidden lg:flex md:ms-10 md:gap-4 lg:gap-8">
                    @foreach ($links as $name => $label)
                        <a href="{{ route($name) }}" @if (request()->routeIs($name)) aria-current="page" @endif
                           class="{{ request()->routeIs($name) ? 'text-gray-900' : 'text-gray-500' }} hover:text-blue-600 px-3 py-2 text-sm font-medium">{{ $label }}</a>
                    @endforeach
                </div>
            </div>
            <div class="hidden lg:flex items-center gap-4">
                @guest
                    <a href="{{ route('login') }}" class="text-gray-500 hover:text-gray-900 px-3 py-2 text-sm font-medium">Sign In</a>
                    <a href="{{ route('register') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">Get Started</a>
                @else
                    <a href="{{ route('dashboard') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">Dashboard</a>
                @endguest
            </div>
            <button type="button" class="lg:hidden self-center p-2 text-gray-600" @click="menuOpen = !menuOpen"
                    :aria-expanded="menuOpen.toString()" aria-controls="mobile-menu" aria-label="Menu">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" viewBox="0 0 24 24" aria-hidden="true">
                    <path x-show="!menuOpen" d="M4 6h16M4 12h16M4 18h16" />
                    <path x-show="menuOpen" x-cloak d="M6 6l12 12M18 6L6 18" />
                </svg>
            </button>
        </div>
        <div id="mobile-menu" x-show="menuOpen" x-cloak class="lg:hidden pb-4 space-y-1">
            @foreach ($links as $name => $label)
                <a href="{{ route($name) }}" class="block px-3 py-2 rounded-lg text-gray-700 hover:bg-gray-100">{{ $label }}</a>
            @endforeach
            @guest
                <a href="{{ route('login') }}" class="block px-3 py-2 rounded-lg text-gray-700 hover:bg-gray-100">Sign In</a>
                <a href="{{ route('register') }}" class="block px-3 py-2 rounded-lg bg-blue-600 text-white text-center">Get Started</a>
            @else
                <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded-lg bg-blue-600 text-white text-center">Dashboard</a>
            @endguest
        </div>
    </div>
</nav>

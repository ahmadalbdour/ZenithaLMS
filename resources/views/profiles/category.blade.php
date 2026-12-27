<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ in_array(app()->getLocale(), ['ar', 'fa', 'he', 'ur'], true) ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $category->name }} - Category Profile</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">
    <div class="min-h-screen">
        <!-- Navigation -->
        <nav class="bg-white shadow-sm border-b">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <a href="{{ route('dashboard') }}" class="text-xl font-bold text-gray-900">
                            ZenithaLMS
                        </a>
                    </div>
                    <div class="flex items-center space-x-4 rtl:space-x-reverse">
                        <a href="{{ route('zenithalms.courses.index') }}" class="text-gray-600 hover:text-gray-900">Courses</a>
                        <a href="{{ route('dashboard') }}" class="text-gray-600 hover:text-gray-900">Dashboard</a>
                        @if(auth()->check())
                            <a href="{{ route('profile.edit') }}" class="text-gray-600 hover:text-gray-900">Profile</a>
                        @endif
                    </div>
                </div>
            </div>
        </nav>

        <!-- Category Header -->
        <div class="bg-white shadow">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">{{ $category->name }}</h1>
                        @if($category->description)
                            <p class="mt-2 text-lg text-gray-600">{{ $category->description }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-blue-100 rounded-lg p-3">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                        </div>
                        <div class="ms-4">
                            <p class="text-sm font-medium text-gray-600">Total Courses</p>
                            <p class="text-2xl font-semibold text-gray-900">{{ $stats['total_courses'] }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-green-100 rounded-lg p-3">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div class="ms-4">
                            <p class="text-sm font-medium text-gray-600">Free Courses</p>
                            <p class="text-2xl font-semibold text-gray-900">{{ $stats['free_courses'] }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-purple-100 rounded-lg p-3">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                            </svg>
                        </div>
                        <div class="ms-4">
                            <p class="text-sm font-medium text-gray-600">Paid Courses</p>
                            <p class="text-2xl font-semibold text-gray-900">{{ $stats['paid_courses'] }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-orange-100 rounded-lg p-3">
                            <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                        </div>
                        <div class="ms-4">
                            <p class="text-sm font-medium text-gray-600">Total Enrollments</p>
                            <p class="text-2xl font-semibold text-gray-900">{{ $stats['total_enrollments'] }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Left Column -->
                <div class="lg:col-span-2 space-y-8">
                    <!-- Courses -->
                    @if($category->courses->count() > 0)
                        <div class="bg-white rounded-lg shadow">
                            <div class="px-6 py-4 border-b">
                                <h2 class="text-lg font-semibold text-gray-900">Category Courses</h2>
                            </div>
                            <div class="p-6">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    @foreach($category->courses as $course)
                                        <div class="border rounded-lg p-4 hover:shadow-md transition-shadow">
                                            <div class="flex items-start space-x-4 rtl:space-x-reverse">
                                                @if($course->thumbnail)
                                                    <img src="{{ $course->thumbnail_url }}" 
                                                         alt="{{ $course->title }}" 
                                                         class="w-20 h-20 rounded-lg object-cover">
                                                @else
                                                    <div class="w-20 h-20 rounded-lg bg-gray-200 flex items-center justify-center">
                                                        <span class="text-xs text-gray-500">No Image</span>
                                                    </div>
                                                @endif
                                                <div class="flex-1">
                                                    <h3 class="font-medium text-gray-900">{{ $course->title }}</h3>
                                                    <p class="text-sm text-gray-600 mt-1 line-clamp-2">{{ $course->description }}</p>
                                                    <div class="mt-2 flex items-center justify-between">
                                                        <div>
                                                            @if($course->is_free)
                                                                <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full bg-green-100 text-green-800">
                                                                    Free
                                                                </span>
                                                            @else
                                                                <span class="text-sm text-gray-900 font-medium">
                                                                    ${{ number_format($course->price, 2) }}
                                                                </span>
                                                            @endif
                                                        </div>
                                                        <a href="{{ route('profile.course', $course->slug) }}" 
                                                           class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                                            View Course
                                                        </a>
                                                    </div>
                                                    @if($course->instructor)
                                                        <p class="text-xs text-gray-500 mt-2">
                                                            By {{ $course->instructor->name }}
                                                        </p>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Subcategories -->
                    @if($category->subcategories->count() > 0)
                        <div class="bg-white rounded-lg shadow">
                            <div class="px-6 py-4 border-b">
                                <h2 class="text-lg font-semibold text-gray-900">Subcategories</h2>
                            </div>
                            <div class="p-6">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    @foreach($category->subcategories as $subcategory)
                                        <div class="border rounded-lg p-4 hover:shadow-md transition-shadow">
                                            <h3 class="font-medium text-gray-900">{{ $subcategory->name }}</h3>
                                            @if($subcategory->description)
                                                <p class="text-sm text-gray-600 mt-1">{{ $subcategory->description }}</p>
                                            @endif>
                                            <div class="mt-2">
                                                <a href="{{ route('profile.category', $subcategory->slug) }}" 
                                                   class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                                    View Subcategory →
                                                </a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Right Column -->
                <div class="space-y-8">
                    <!-- Category Stats -->
                    <div class="bg-white rounded-lg shadow">
                        <div class="px-6 py-4 border-b">
                            <h2 class="text-lg font-semibold text-gray-900">Category Statistics</h2>
                        </div>
                        <div class="p-6">
                            <div class="space-y-4">
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Total Courses</span>
                                    <span class="text-sm font-medium text-gray-900">{{ $stats['total_courses'] }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Free Courses</span>
                                    <span class="text-sm font-medium text-gray-900">{{ $stats['free_courses'] }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Paid Courses</span>
                                    <span class="text-sm font-medium text-gray-900">{{ $stats['paid_courses'] }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Total Enrollments</span>
                                    <span class="text-sm font-medium text-gray-900">{{ $stats['total_enrollments'] }}</span>
                                </div>
                                @if($stats['average_price'] > 0)
                                    <div class="flex justify-between">
                                        <span class="text-sm text-gray-600">Average Price</span>
                                        <span class="text-sm font-medium text-gray-900">${{ number_format($stats['average_price'], 2) }}</span>
                                    </div>
                                @endif
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Subcategories</span>
                                    <span class="text-sm font-medium text-gray-900">{{ $stats['total_subcategories'] }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Popular Courses -->
                    @if($category->courses->count() > 0)
                        <div class="bg-white rounded-lg shadow">
                            <div class="px-6 py-4 border-b">
                                <h2 class="text-lg font-semibold text-gray-900">Popular Courses</h2>
                            </div>
                            <div class="p-6">
                                <div class="space-y-3">
                                    @foreach($category->courses->sortByDesc('enrollments_count')->take(5) as $course)
                                        <div class="flex items-center space-x-3 rtl:space-x-reverse">
                                            @if($course->thumbnail)
                                                <img src="{{ $course->thumbnail_url }}" 
                                                     alt="{{ $course->title }}" 
                                                     class="w-10 h-10 rounded object-cover">
                                            @else
                                                <div class="w-10 h-10 rounded bg-gray-200 flex items-center justify-center">
                                                    <span class="text-xs text-gray-500">No Img</span>
                                                </div>
                                            @endif
                                            <div class="flex-1">
                                                <p class="text-sm font-medium text-gray-900">{{ $course->title }}</p>
                                                <p class="text-xs text-gray-500">
                                                    {{ $course->enrollments_count ?? 0 }} enrolled
                                                </p>
                                            </div>
                                            <div class="flex-shrink-0">
                                                <a href="{{ route('profile.course', $course->slug) }}" 
                                                   class="text-blue-600 hover:text-blue-800 text-xs font-medium">
                                                    View
                                                </a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Quick Actions -->
                    <div class="bg-white rounded-lg shadow">
                        <div class="px-6 py-4 border-b">
                            <h2 class="text-lg font-semibold text-gray-900">Quick Actions</h2>
                        </div>
                        <div class="p-6">
                            <div class="space-y-3">
                                <a href="{{ route('zenithalms.courses.index') }}" 
                                   class="block w-full text-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                                    Browse All Courses
                                </a>
                                <a href="{{ route('dashboard') }}" 
                                   class="block w-full text-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700">
                                    Back to Dashboard
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

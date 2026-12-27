<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ in_array(app()->getLocale(), ['ar', 'fa', 'he', 'ur'], true) ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $branch->name }} - Branch Profile</title>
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
                        <a href="{{ route('dashboard') }}" class="text-gray-600 hover:text-gray-900">Dashboard</a>
                        @if(auth()->check())
                            <a href="{{ route('profile.edit') }}" class="text-gray-600 hover:text-gray-900">Profile</a>
                        @endif
                    </div>
                </div>
            </div>
        </nav>

        <!-- Branch Header -->
        <div class="bg-white shadow">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">{{ $branch->name }}</h1>
                        @if($branch->address)
                            <p class="mt-2 text-lg text-gray-600">{{ $branch->address }}</p>
                        @endif
                        @if($branch->organization)
                            <div class="mt-4">
                                <span class="text-sm text-gray-500">Organization:</span>
                                <a href="{{ route('profile.organization', $branch->organization->slug) }}" 
                                   class="ms-2 text-blue-600 hover:text-blue-800">
                                    {{ $branch->organization->name }}
                                </a>
                            </div>
                        @endif
                        @if($branch->phone)
                            <div class="mt-2">
                                <span class="text-sm text-gray-500">Phone:</span>
                                <span class="ms-2 text-gray-900">{{ $branch->phone }}</span>
                            </div>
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
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                        </div>
                        <div class="ms-4">
                            <p class="text-sm font-medium text-gray-600">Total Users</p>
                            <p class="text-2xl font-semibold text-gray-900">{{ $stats['total_users'] }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-green-100 rounded-lg p-3">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                        <div class="flex-shrink-0 bg-purple-100 rounded-lg p-3">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                        </div>
                        <div class="ms-4">
                            <p class="text-sm font-medium text-gray-600">Departments</p>
                            <p class="text-2xl font-semibold text-gray-900">{{ $stats['total_departments'] }}</p>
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
                            <p class="text-sm font-medium text-gray-600">Students</p>
                            <p class="text-2xl font-semibold text-gray-900">{{ $stats['total_students'] }}</p>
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
                    <!-- Departments -->
                    @if($branch->departments->count() > 0)
                        <div class="bg-white rounded-lg shadow">
                            <div class="px-6 py-4 border-b">
                                <h2 class="text-lg font-semibold text-gray-900">Branch Departments</h2>
                            </div>
                            <div class="p-6">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    @foreach($branch->departments as $department)
                                        <div class="border rounded-lg p-4 hover:shadow-md transition-shadow">
                                            <h3 class="font-medium text-gray-900">{{ $department->name }}</h3>
                                            @if($department->description)
                                                <p class="text-sm text-gray-600 mt-1">{{ $department->description }}</p>
                                            @endif
                                            <div class="mt-2 flex items-center justify-between">
                                                <span class="text-sm text-gray-500">
                                                    {{ $department->users->count() }} users
                                                </span>
                                                <a href="{{ route('profile.department', $department->id) }}" 
                                                   class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                                    View Department
                                                </a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Courses -->
                    @if($branch->courses->count() > 0)
                        <div class="bg-white rounded-lg shadow">
                            <div class="px-6 py-4 border-b">
                                <h2 class="text-lg font-semibold text-gray-900">Branch Courses</h2>
                            </div>
                            <div class="p-6">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    @foreach($branch->courses as $course)
                                        <div class="border rounded-lg p-4 hover:shadow-md transition-shadow">
                                            <div class="flex items-start space-x-3 rtl:space-x-reverse">
                                                @if($course->thumbnail)
                                                    <img src="{{ $course->thumbnail_url }}" 
                                                         alt="{{ $course->title }}" 
                                                         class="w-16 h-16 rounded-lg object-cover">
                                                @else
                                                    <div class="w-16 h-16 rounded-lg bg-gray-200 flex items-center justify-center">
                                                        <span class="text-xs text-gray-500">No Image</span>
                                                    </div>
                                                @endif
                                                <div class="flex-1">
                                                    <h3 class="font-medium text-gray-900">{{ $course->title }}</h3>
                                                    <p class="text-sm text-gray-600 mt-1">
                                                        {{ $course->instructor->name ?? 'No Instructor' }}
                                                    </p>
                                                    @if($course->is_free)
                                                        <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full bg-green-100 text-green-800 mt-1">
                                                            Free
                                                        </span>
                                                    @else
                                                        <span class="text-sm text-gray-900 font-medium mt-1 block">
                                                            ${{ number_format($course->price, 2) }}
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Users -->
                    @if($branch->users->count() > 0)
                        <div class="bg-white rounded-lg shadow">
                            <div class="px-6 py-4 border-b">
                                <h2 class="text-lg font-semibold text-gray-900">Branch Members</h2>
                            </div>
                            <div class="p-6">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    @foreach($branch->users as $user)
                                        <div class="border rounded-lg p-4 hover:shadow-md transition-shadow">
                                            <div class="flex items-center space-x-3 rtl:space-x-reverse">
                                                @if($user->avatar)
                                                    <img src="{{ $user->avatar_url }}" 
                                                         alt="{{ $user->name }}" 
                                                         class="w-12 h-12 rounded-full object-cover">
                                                @else
                                                    <div class="w-12 h-12 rounded-full bg-gray-300 flex items-center justify-center">
                                                        <span class="text-sm font-medium text-gray-600">
                                                            {{ substr($user->name, 0, 1) }}
                                                        </span>
                                                    </div>
                                                @endif
                                                <div class="flex-1">
                                                    <h3 class="font-medium text-gray-900">{{ $user->name }}</h3>
                                                    <p class="text-sm text-gray-600">{{ $user->email }}</p>
                                                    @if($user->roles->count() > 0)
                                                        <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-800 mt-1">
                                                            {{ $user->roles->first()->name }}
                                                        </span>
                                                    @endif
                                                </div>
                                                <div class="flex-shrink-0">
                                                    <a href="{{ route('profile.user', $user->id) }}" 
                                                       class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                                        View Profile
                                                    </a>
                                                </div>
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
                    <!-- Branch Stats -->
                    <div class="bg-white rounded-lg shadow">
                        <div class="px-6 py-4 border-b">
                            <h2 class="text-lg font-semibold text-gray-900">Branch Statistics</h2>
                        </div>
                        <div class="p-6">
                            <div class="space-y-4">
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Total Users</span>
                                    <span class="text-sm font-medium text-gray-900">{{ $stats['total_users'] }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Students</span>
                                    <span class="text-sm font-medium text-gray-900">{{ $stats['total_students'] }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Instructors</span>
                                    <span class="text-sm font-medium text-gray-900">{{ $stats['total_instructors'] }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Departments</span>
                                    <span class="text-sm font-medium text-gray-900">{{ $stats['total_departments'] }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Total Courses</span>
                                    <span class="text-sm font-medium text-gray-900">{{ $stats['total_courses'] }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Active Courses</span>
                                    <span class="text-sm font-medium text-gray-900">{{ $stats['active_courses'] }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Branch Info -->
                    <div class="bg-white rounded-lg shadow">
                        <div class="px-6 py-4 border-b">
                            <h2 class="text-lg font-semibold text-gray-900">Branch Information</h2>
                        </div>
                        <div class="p-6">
                            <div class="space-y-3">
                                @if($branch->address)
                                    <div>
                                        <p class="text-sm font-medium text-gray-500">Address</p>
                                        <p class="text-gray-900">{{ $branch->address }}</p>
                                    </div>
                                @endif
                                @if($branch->phone)
                                    <div>
                                        <p class="text-sm font-medium text-gray-500">Phone</p>
                                        <p class="text-gray-900">{{ $branch->phone }}</p>
                                    </div>
                                @endif
                                @if($branch->organization)
                                    <div>
                                        <p class="text-sm font-medium text-gray-500">Organization</p>
                                        <a href="{{ route('profile.organization', $branch->organization->slug) }}" 
                                           class="text-blue-600 hover:text-blue-800">
                                            {{ $branch->organization->name }}
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="bg-white rounded-lg shadow">
                        <div class="px-6 py-4 border-b">
                            <h2 class="text-lg font-semibold text-gray-900">Quick Actions</h2>
                        </div>
                        <div class="p-6">
                            <div class="space-y-3">
                                <a href="{{ route('dashboard') }}" 
                                   class="block w-full text-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                                    Back to Dashboard
                                </a>
                                @if($branch->organization)
                                    <a href="{{ route('profile.organization', $branch->organization->slug) }}" 
                                       class="block w-full text-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700">
                                        View Organization
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

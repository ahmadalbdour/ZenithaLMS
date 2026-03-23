<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $organization->name }} - Organization Profile</title>
    <script src="https://cdn.tailwindcss.com"></script>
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
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('organizations.index') }}" class="text-gray-600 hover:text-gray-900">Organizations</a>
                        <a href="{{ route('dashboard') }}" class="text-gray-600 hover:text-gray-900">Dashboard</a>
                        @if(auth()->check())
                            <a href="{{ route('profile.edit') }}" class="text-gray-600 hover:text-gray-900">Profile</a>
                        @endif
                    </div>
                </div>
            </div>
        </nav>

        <!-- Organization Header -->
        <div class="bg-white shadow">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-4">
                            @if($organization->is_active)
                                <span class="inline-flex px-3 py-1 text-xs font-medium rounded-full bg-green-100 text-green-800">
                                    Active
                                </span>
                            @else
                                <span class="inline-flex px-3 py-1 text-xs font-medium rounded-full bg-red-100 text-red-800">
                                    Inactive
                                </span>
                            @endif
                            @if($organization->subscription_tier)
                                <span class="inline-flex px-3 py-1 text-xs font-medium rounded-full bg-purple-100 text-purple-800">
                                    {{ ucfirst($organization->subscription_tier) }} Plan
                                </span>
                            @endif
                        </div>
                        <h1 class="text-3xl font-bold text-gray-900">{{ $organization->name }}</h1>
                        <p class="mt-2 text-lg text-gray-600">{{ $organization->description }}</p>
                        
                        <div class="mt-4 flex items-center space-x-6">
                            @if($organization->email)
                                <span class="text-sm text-gray-600">
                                    📧 {{ $organization->email }}
                                </span>
                            @endif
                            @if($organization->phone)
                                <span class="text-sm text-gray-600">
                                    📞 {{ $organization->phone }}
                                </span>
                            @endif
                            @if($organization->domain)
                                <span class="text-sm text-gray-600">
                                    🌐 {{ $organization->domain }}
                                </span>
                            @endif
                            @if($organization->city)
                                <span class="text-sm text-gray-600">
                                    📍 {{ $organization->city }}, {{ $organization->country }}
                                </span>
                            @endif
                        </div>
                    </div>
                    
                    <div class="mt-6 lg:mt-0 lg:ml-8">
                        @if($organization->logo)
                            <img src="{{ Storage::url($organization->logo) }}" 
                                 alt="{{ $organization->name }}" 
                                 class="w-full lg:w-32 h-32 object-contain rounded-lg shadow-lg">
                        @else
                            <div class="w-full lg:w-32 h-32 rounded-lg bg-gray-200 flex items-center justify-center shadow-lg">
                                <span class="text-gray-500 text-sm">Logo</span>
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
                        <div class="ml-4">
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
                        <div class="ml-4">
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
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Branches</p>
                            <p class="text-2xl font-semibold text-gray-900">{{ $stats['total_branches'] }}</p>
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
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Departments</p>
                            <p class="text-2xl font-semibold text-gray-900">{{ $stats['total_departments'] }}</p>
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
                    @if($organization->courses->count() > 0)
                        <div class="bg-white rounded-lg shadow">
                            <div class="px-6 py-4 border-b">
                                <h2 class="text-lg font-semibold text-gray-900">Courses</h2>
                            </div>
                            <div class="p-6">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    @foreach($organization->courses->take(6) as $course)
                                        <div class="border rounded-lg p-4 hover:shadow-md transition-shadow">
                                            <div class="flex items-start space-x-3">
                                                @if($course->thumbnail)
                                                    <img src="{{ Storage::url($course->thumbnail) }}" 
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
                                @if($organization->courses->count() > 6)
                                    <div class="mt-4 text-center">
                                        <a href="#" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                            View All Courses →
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                    <!-- Branches -->
                    @if($organization->branches->count() > 0)
                        <div class="bg-white rounded-lg shadow">
                            <div class="px-6 py-4 border-b">
                                <h2 class="text-lg font-semibold text-gray-900">Branches</h2>
                            </div>
                            <div class="p-6">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    @foreach($organization->branches as $branch)
                                        <div class="border rounded-lg p-4 hover:shadow-md transition-shadow">
                                            <h3 class="font-medium text-gray-900">{{ $branch->name }}</h3>
                                            @if($branch->address)
                                                <p class="text-sm text-gray-600 mt-1">{{ $branch->address }}</p>
                                            @endif
                                            @if($branch->phone)
                                                <p class="text-sm text-gray-600 mt-1">📞 {{ $branch->phone }}</p>
                                            @endif>
                                            <div class="mt-2">
                                                <span class="text-sm text-gray-500">
                                                    {{ $branch->users->count() }} users
                                                </span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Departments -->
                    @if($organization->departments->count() > 0)
                        <div class="bg-white rounded-lg shadow">
                            <div class="px-6 py-4 border-b">
                                <h2 class="text-lg font-semibold text-gray-900">Departments</h2>
                            </div>
                            <div class="p-6">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    @foreach($organization->departments as $department)
                                        <div class="border rounded-lg p-4 hover:shadow-md transition-shadow">
                                            <h3 class="font-medium text-gray-900">{{ $department->name }}</h3>
                                            @if($department->description)
                                                <p class="text-sm text-gray-600 mt-1">{{ $department->description }}</p>
                                            @endif
                                            <div class="mt-2">
                                                <span class="text-sm text-gray-500">
                                                    {{ $department->users->count() }} users
                                                </span>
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
                    <!-- User Distribution -->
                    <div class="bg-white rounded-lg shadow">
                        <div class="px-6 py-4 border-b">
                            <h2 class="text-lg font-semibold text-gray-900">User Distribution</h2>
                        </div>
                        <div class="p-6">
                            <div class="space-y-4">
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600">Students</span>
                                    <span class="text-sm font-medium text-gray-900">{{ $stats['total_students'] }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600">Instructors</span>
                                    <span class="text-sm font-medium text-gray-900">{{ $stats['total_instructors'] }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600">Other Roles</span>
                                    <span class="text-sm font-medium text-gray-900">
                                        {{ $stats['total_users'] - $stats['total_students'] - $stats['total_instructors'] }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Users -->
                    @if($organization->users->count() > 0)
                        <div class="bg-white rounded-lg shadow">
                            <div class="px-6 py-4 border-b">
                                <h2 class="text-lg font-semibold text-gray-900">Recent Users</h2>
                            </div>
                            <div class="p-6">
                                <div class="space-y-3">
                                    @foreach($organization->users->take(5) as $user)
                                        <div class="flex items-center space-x-3">
                                            @if($user->avatar)
                                                <img src="{{ Storage::url($user->avatar) }}" 
                                                     alt="{{ $user->name }}" 
                                                     class="w-8 h-8 rounded-full object-cover">
                                            @else
                                                <div class="w-8 h-8 rounded-full bg-gray-300 flex items-center justify-center">
                                                    <span class="text-xs font-medium text-gray-600">
                                                        {{ substr($user->name, 0, 1) }}
                                                    </span>
                                                </div>
                                            @endif
                                            <div class="flex-1">
                                                <p class="text-sm font-medium text-gray-900">{{ $user->name }}</p>
                                                <p class="text-xs text-gray-500">{{ $user->email }}</p>
                                            </div>
                                            @if($user->roles->count() > 0)
                                                <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-800">
                                                    {{ $user->roles->first()->name }}
                                                </span>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                                @if($organization->users->count() > 5)
                                    <div class="mt-4 text-center">
                                        <a href="#" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                            View All Users →
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                    <!-- Organization Info -->
                    <div class="bg-white rounded-lg shadow">
                        <div class="px-6 py-4 border-b">
                            <h2 class="text-lg font-semibold text-gray-900">Organization Info</h2>
                        </div>
                        <div class="p-6">
                            <div class="space-y-3">
                                @if($organization->address)
                                    <div>
                                        <p class="text-sm font-medium text-gray-500">Address</p>
                                        <p class="text-gray-900">{{ $organization->address }}</p>
                                    </div>
                                @endif
                                @if($organization->city && $organization->country)
                                    <div>
                                        <p class="text-sm font-medium text-gray-500">Location</p>
                                        <p class="text-gray-900">{{ $organization->city }}, {{ $organization->country }}</p>
                                    </div>
                                @endif
                                @if($organization->subscription_expires_at)
                                    <div>
                                        <p class="text-sm font-medium text-gray-500">Subscription Expires</p>
                                        <p class="text-gray-900">{{ $organization->subscription_expires_at->format('M d, Y') }}</p>
                                    </div>
                                @endif
                                @if($organization->max_students)
                                    <div>
                                        <p class="text-sm font-medium text-gray-500">Max Students</p>
                                        <p class="text-gray-900">{{ $organization->max_students }}</p>
                                    </div>
                                @endif
                                @if($organization->max_instructors)
                                    <div>
                                        <p class="text-sm font-medium text-gray-500">Max Instructors</p>
                                        <p class="text-gray-900">{{ $organization->max_instructors }}</p>
                                    </div>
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

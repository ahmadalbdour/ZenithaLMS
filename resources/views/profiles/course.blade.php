<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $course->title }} - Course Profile</title>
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
                        <a href="{{ route('courses.index') }}" class="text-gray-600 hover:text-gray-900">Courses</a>
                        <a href="{{ route('dashboard') }}" class="text-gray-600 hover:text-gray-900">Dashboard</a>
                        @if(auth()->check())
                            <a href="{{ route('profile.edit') }}" class="text-gray-600 hover:text-gray-900">Profile</a>
                        @endif
                    </div>
                </div>
            </div>
        </nav>

        <!-- Course Header -->
        <div class="bg-white shadow">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-4">
                            @if($course->category)
                                <span class="inline-flex px-3 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-800">
                                    {{ $course->category->name }}
                                </span>
                            @endif
                            @if($course->is_featured)
                                <span class="inline-flex px-3 py-1 text-xs font-medium rounded-full bg-yellow-100 text-yellow-800">
                                    Featured
                                </span>
                            @endif
                            @if($course->is_free)
                                <span class="inline-flex px-3 py-1 text-xs font-medium rounded-full bg-green-100 text-green-800">
                                    Free
                                </span>
                            @endif
                        </div>
                        <h1 class="text-3xl font-bold text-gray-900">{{ $course->title }}</h1>
                        <p class="mt-2 text-lg text-gray-600">{{ $course->description }}</p>
                        
                        <div class="mt-4 flex items-center space-x-6">
                            @if($course->instructor)
                                <div class="flex items-center space-x-2">
                                    @if($course->instructor->avatar)
                                        <img src="{{ Storage::url($course->instructor->avatar) }}" 
                                             alt="{{ $course->instructor->name }}" 
                                             class="w-8 h-8 rounded-full object-cover">
                                    @else
                                        <div class="w-8 h-8 rounded-full bg-gray-300 flex items-center justify-center">
                                            <span class="text-xs font-medium text-gray-600">
                                                {{ substr($course->instructor->name, 0, 1) }}
                                            </span>
                                        </div>
                                    @endif
                                    <span class="text-sm text-gray-600">
                                        {{ $course->instructor->name }}
                                    </span>
                                </div>
                            @endif
                            <span class="text-sm text-gray-600">
                                📚 {{ $stats['total_lessons'] }} lessons
                            </span>
                            <span class="text-sm text-gray-600">
                                ⏱️ {{ $course->duration_minutes }} minutes
                            </span>
                            <span class="text-sm text-gray-600">
                                📊 {{ $stats['total_enrollments'] }} enrolled
                            </span>
                        </div>
                    </div>
                    
                    <div class="mt-6 lg:mt-0 lg:ml-8">
                        @if($course->thumbnail)
                            <img src="{{ Storage::url($course->thumbnail) }}" 
                                 alt="{{ $course->title }}" 
                                 class="w-full lg:w-64 h-48 object-cover rounded-lg shadow-lg">
                        @else
                            <div class="w-full lg:w-64 h-48 rounded-lg bg-gray-200 flex items-center justify-center shadow-lg">
                                <span class="text-gray-500">Course Image</span>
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
                            <p class="text-sm font-medium text-gray-600">Total Enrollments</p>
                            <p class="text-2xl font-semibold text-gray-900">{{ $stats['total_enrollments'] }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-green-100 rounded-lg p-3">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Completed</p>
                            <p class="text-2xl font-semibold text-gray-900">{{ $stats['completed_enrollments'] }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-yellow-100 rounded-lg p-3">
                            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Average Rating</p>
                            <p class="text-2xl font-semibold text-gray-900">{{ number_format($stats['average_rating'], 1) }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-purple-100 rounded-lg p-3">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Lessons</p>
                            <p class="text-2xl font-semibold text-gray-900">{{ $stats['total_lessons'] }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Left Column - Course Content -->
                <div class="lg:col-span-2 space-y-8">
                    <!-- Course Description -->
                    <div class="bg-white rounded-lg shadow">
                        <div class="px-6 py-4 border-b">
                            <h2 class="text-lg font-semibold text-gray-900">About This Course</h2>
                        </div>
                        <div class="p-6">
                            <div class="prose max-w-none">
                                <p class="text-gray-700">{{ $course->description }}</p>
                                @if($course->content)
                                    <div class="mt-4">
                                        {!! $course->content !!}
                                    </div>
                                @endif
                            </div>
                            
                            @if($course->requirements && count($course->requirements) > 0)
                                <div class="mt-6">
                                    <h3 class="text-md font-semibold text-gray-900 mb-3">Requirements</h3>
                                    <ul class="list-disc list-inside space-y-1">
                                        @foreach($course->requirements as $requirement)
                                            <li class="text-gray-600">{{ $requirement }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            @if($course->what_you_will_learn && count($course->what_you_will_learn) > 0)
                                <div class="mt-6">
                                    <h3 class="text-md font-semibold text-gray-900 mb-3">What You'll Learn</h3>
                                    <ul class="list-disc list-inside space-y-1">
                                        @foreach($course->what_you_will_learn as $learning)
                                            <li class="text-gray-600">{{ $learning }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Lessons -->
                    @if($course->lessons->count() > 0)
                        <div class="bg-white rounded-lg shadow">
                            <div class="px-6 py-4 border-b">
                                <h2 class="text-lg font-semibold text-gray-900">Course Content</h2>
                            </div>
                            <div class="p-6">
                                <div class="space-y-3">
                                    @foreach($course->lessons as $index => $lesson)
                                        <div class="border rounded-lg p-4 hover:shadow-md transition-shadow">
                                            <div class="flex items-center justify-between">
                                                <div class="flex items-center space-x-3">
                                                    <span class="flex-shrink-0 w-8 h-8 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-sm font-medium">
                                                        {{ $index + 1 }}
                                                    </span>
                                                    <div>
                                                        <h3 class="font-medium text-gray-900">{{ $lesson->title }}</h3>
                                                        <p class="text-sm text-gray-600 mt-1">{{ $lesson->description }}</p>
                                                    </div>
                                                </div>
                                                <div class="flex items-center space-x-2">
                                                    @if($lesson->duration_minutes)
                                                        <span class="text-sm text-gray-500">{{ $lesson->duration_minutes }} min</span>
                                                    @endif
                                                    @if($lesson->is_free || $enrollment)
                                                        <button class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                                            View
                                                        </button>
                                                    @else
                                                        <span class="text-gray-400 text-sm">Locked</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Instructor Info -->
                    @if($course->instructor)
                        <div class="bg-white rounded-lg shadow">
                            <div class="px-6 py-4 border-b">
                                <h2 class="text-lg font-semibold text-gray-900">Your Instructor</h2>
                            </div>
                            <div class="p-6">
                                <div class="flex items-center space-x-4">
                                    @if($course->instructor->avatar)
                                        <img src="{{ Storage::url($course->instructor->avatar) }}" 
                                             alt="{{ $course->instructor->name }}" 
                                             class="w-16 h-16 rounded-full object-cover">
                                    @else
                                        <div class="w-16 h-16 rounded-full bg-gray-300 flex items-center justify-center">
                                            <span class="text-lg font-medium text-gray-600">
                                                {{ substr($course->instructor->name, 0, 1) }}
                                            </span>
                                        </div>
                                    @endif
                                    <div class="flex-1">
                                        <h3 class="font-medium text-gray-900">{{ $course->instructor->name }}</h3>
                                        <p class="text-sm text-gray-600 mt-1">{{ $course->instructor->email }}</p>
                                        @if($course->instructor->bio)
                                            <p class="text-sm text-gray-700 mt-2">{{ $course->instructor->bio }}</p>
                                        @endif
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm text-gray-500">Courses</p>
                                        <p class="text-lg font-semibold text-gray-900">{{ $course->instructor->instructorCourses()->count() }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Right Column -->
                <div class="space-y-8">
                    <!-- Enrollment Card -->
                    <div class="bg-white rounded-lg shadow">
                        <div class="p-6">
                            @if(!$course->is_free)
                                <div class="text-center mb-4">
                                    <p class="text-3xl font-bold text-gray-900">${{ number_format($course->price, 2) }}</p>
                                </div>
                            @else
                                <div class="text-center mb-4">
                                    <p class="text-2xl font-bold text-green-600">Free</p>
                                </div>
                            @endif

                            @if($enrollment)
                                <div class="text-center">
                                    <span class="inline-flex px-4 py-2 text-sm font-medium rounded-full bg-green-100 text-green-800">
                                        ✓ Enrolled
                                    </span>
                                    @if($enrollment->progress_percentage)
                                        <div class="mt-4">
                                            <div class="flex items-center justify-between text-sm text-gray-600 mb-1">
                                                <span>Progress</span>
                                                <span>{{ $enrollment->progress_percentage }}%</span>
                                            </div>
                                            <div class="w-full bg-gray-200 rounded-full h-2">
                                                <div class="bg-green-600 h-2 rounded-full" style="width: {{ $enrollment->progress_percentage }}%"></div>
                                            </div>
                                        </div>
                                    @endif
                                    <a href="#" class="mt-4 block w-full px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700">
                                        Continue Learning
                                    </a>
                                </div>
                            @else
                                <form action="{{ route('courses.enroll', $course->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                        {{ $course->is_free ? 'Enroll Now' : 'Buy Course' }}
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>

                    <!-- Course Stats -->
                    <div class="bg-white rounded-lg shadow">
                        <div class="px-6 py-4 border-b">
                            <h2 class="text-lg font-semibold text-gray-900">Course Stats</h2>
                        </div>
                        <div class="p-6">
                            <div class="space-y-4">
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Students</span>
                                    <span class="text-sm font-medium text-gray-900">{{ $stats['total_enrollments'] }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Completed</span>
                                    <span class="text-sm font-medium text-gray-900">{{ $stats['completed_enrollments'] }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Lessons</span>
                                    <span class="text-sm font-medium text-gray-900">{{ $stats['total_lessons'] }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Assignments</span>
                                    <span class="text-sm font-medium text-gray-900">{{ $stats['total_assignments'] }}</span>
                                </div>
                                @if($stats['average_rating'] > 0)
                                    <div class="flex justify-between">
                                        <span class="text-sm text-gray-600">Rating</span>
                                        <span class="text-sm font-medium text-gray-900">{{ number_format($stats['average_rating'], 1) }} ⭐</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    @if(auth()->check() && auth()->user()->can('update', $course))
                        <div class="bg-white rounded-lg shadow">
                            <div class="px-6 py-4 border-b">
                                <h2 class="text-lg font-semibold text-gray-900">Instructor Actions</h2>
                            </div>
                            <div class="p-6">
                                <div class="space-y-3">
                                    <a href="{{ route('courses.edit', $course->id) }}" 
                                       class="block w-full text-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                                        Edit Course
                                    </a>
                                    <a href="{{ route('courses.analytics', $course->id) }}" 
                                       class="block w-full text-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-purple-600 hover:bg-purple-700">
                                        View Analytics
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</body>
</html>

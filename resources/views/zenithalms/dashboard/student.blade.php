@extends('zenithalms.layouts.app')

@section('title', 'Student Dashboard - ZenithaLMS')

@section('content')
<div class="bg-gradient-to-r from-primary-500 to-accent-purple text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <h1 class="text-3xl md:text-4xl font-bold">Student Dashboard</h1>
        <p class="mt-2 text-primary-100">Welcome back, {{ $user->name }}!</p>
    </div>
</div>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="rounded-xl border bg-white p-5"><p class="text-2xl font-bold text-neutral-900 break-words">{{ $stats['enrolled_courses'] }}</p><p class="text-sm text-neutral-600">Courses in progress</p></div>
        <div class="rounded-xl border bg-white p-5"><p class="text-2xl font-bold text-neutral-900 break-words">{{ $stats['completed_courses'] }}</p><p class="text-sm text-neutral-600">Completed courses</p></div>
        <div class="rounded-xl border bg-white p-5"><p class="text-2xl font-bold text-neutral-900 break-words">{{ round($stats['progress_summary']['average_progress'] ?? 0) }}%</p><p class="text-sm text-neutral-600">Average progress</p></div>
        <div class="rounded-xl border bg-white p-5"><p class="text-2xl font-bold text-neutral-900 break-words">{{ $stats['unread_notifications'] }}</p><p class="text-sm text-neutral-600">Unread notifications</p></div>
    </div>

    <h2 class="mt-10 mb-4 text-2xl font-bold text-neutral-900">My courses</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($stats['current_courses'] as $course)
            <div class="rounded-xl border bg-white p-5 flex flex-col">
                <h3 class="font-bold text-lg break-words">{{ $course->title }}</h3>
                <p class="mt-2 text-sm text-neutral-600">Progress: {{ round($course->pivot->progress_percentage) }}%</p>
                <div class="mt-2 mb-4 h-2 rounded-full bg-neutral-200"><div class="h-2 rounded-full bg-primary-500" style="width: {{ $course->pivot->progress_percentage }}%"></div></div>
                <a href="{{ route('zenithalms.courses.learn', $course->slug) }}" class="mt-auto px-4 py-2 rounded-lg bg-primary-500 text-white text-center font-semibold hover:bg-primary-600">Continue</a>
            </div>
        @empty
            <p class="text-neutral-600">You are not taking any course right now.</p>
        @endforelse
    </div>
    <div class="mt-10 flex flex-wrap gap-4">
        <a href="{{ route('zenithalms.courses.index') }}" class="px-4 py-2 rounded-lg bg-primary-500 text-white">Browse courses</a>
        <a href="{{ route('zenithalms.tenant.notifications.index') }}" class="px-4 py-2 rounded-lg border bg-white">Notifications</a>
        <a href="{{ route('zenithalms.tenant.payment.history') }}" class="px-4 py-2 rounded-lg border bg-white">Payment history</a>
    </div>
</div>
@endsection

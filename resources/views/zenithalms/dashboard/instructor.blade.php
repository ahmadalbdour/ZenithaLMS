@extends('zenithalms.layouts.app')

@section('title', 'Instructor Dashboard - ZenithaLMS')

@section('content')
<div class="bg-gradient-to-r from-primary-500 to-accent-purple text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <h1 class="text-3xl md:text-4xl font-bold">Instructor Dashboard</h1>
        <p class="mt-2 text-primary-100">Welcome back, {{ $user->name }}!</p>
    </div>
</div>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="rounded-xl border bg-white p-5"><p class="text-2xl font-bold text-neutral-900 break-words">{{ $stats['total_courses'] }}</p><p class="text-sm text-neutral-600">Courses</p></div>
        <div class="rounded-xl border bg-white p-5"><p class="text-2xl font-bold text-neutral-900 break-words">{{ $stats['active_courses'] }}</p><p class="text-sm text-neutral-600">Published courses</p></div>
        <div class="rounded-xl border bg-white p-5"><p class="text-2xl font-bold text-neutral-900 break-words">{{ $stats['total_students'] }}</p><p class="text-sm text-neutral-600">Enrollments</p></div>
        <div class="rounded-xl border bg-white p-5"><p class="text-2xl font-bold text-neutral-900 break-words">${{ number_format($stats['total_revenue'], 2) }}</p><p class="text-sm text-neutral-600">Revenue</p></div>
    </div>

    <h2 class="mt-10 mb-4 text-2xl font-bold text-neutral-900">My courses</h2>
    <div class="overflow-x-auto rounded-xl border bg-white">
        <table class="min-w-full text-sm">
            <thead class="bg-neutral-50 text-neutral-500"><tr><th class="px-4 py-3 text-start">Course</th><th class="px-4 py-3 text-start">Status</th><th class="px-4 py-3 text-start">Students</th></tr></thead>
            <tbody class="divide-y">
                @forelse($stats['recent_courses'] as $course)
                    <tr>
                        <td class="px-4 py-3">@if($course->is_published)<a href="{{ route('zenithalms.courses.show', $course->slug) }}" class="text-primary-600 hover:underline">{{ $course->title }}</a>@else{{ $course->title }}@endif</td>
                        <td class="px-4 py-3">{{ $course->is_published ? 'Published' : 'Draft' }}</td>
                        <td class="px-4 py-3">{{ $course->enrollments_count }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="px-4 py-8 text-center text-neutral-500">No courses yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

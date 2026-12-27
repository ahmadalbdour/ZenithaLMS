@extends('zenithalms.layouts.app')

@section('title', $virtualClass->title.' - ZenithaLMS')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <a href="{{ route('zenithalms.virtual-class.index') }}" class="text-primary-600 hover:underline">All virtual classes</a>
    <h1 class="mt-4 text-3xl font-bold text-neutral-900 break-words">{{ $virtualClass->title }}</h1>
    <p class="mt-4 text-neutral-700 break-words">{{ $virtualClass->description }}</p>
    <dl class="mt-8 rounded-xl border bg-white divide-y">
        <div class="flex justify-between gap-4 p-4"><dt class="text-neutral-500">Status</dt><dd>{{ ucfirst($virtualClass->status) }}</dd></div>
        <div class="flex justify-between gap-4 p-4"><dt class="text-neutral-500">Time</dt><dd>{{ $virtualClass->scheduled_at->format('M j, Y g:i A') }}</dd></div>
        <div class="flex justify-between gap-4 p-4"><dt class="text-neutral-500">Duration</dt><dd>{{ $virtualClass->duration_minutes }} minutes</dd></div>
        <div class="flex justify-between gap-4 p-4"><dt class="text-neutral-500">Instructor</dt><dd>{{ $virtualClass->instructor?->name }}</dd></div>
        @if($virtualClass->course)
            <div class="flex justify-between gap-4 p-4"><dt class="text-neutral-500">Course</dt><dd><a href="{{ route('zenithalms.courses.show', $virtualClass->course->slug) }}" class="text-primary-600 hover:underline">{{ $virtualClass->course->title }}</a></dd></div>
        @endif
    </dl>
    {{-- The meeting address and password are for participants only --}}
    @if($isEnrolled && $virtualClass->meeting_link)
        <a href="{{ $virtualClass->meeting_link }}" target="_blank" rel="noopener noreferrer" class="inline-block mt-6 px-6 py-3 rounded-xl bg-primary-500 text-white">Open the meeting</a>
        @if($virtualClass->meeting_password)<p class="mt-3 text-neutral-700">Password: {{ $virtualClass->meeting_password }}</p>@endif
    @endif
</div>
@endsection

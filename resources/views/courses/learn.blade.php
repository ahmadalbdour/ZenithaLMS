@extends('zenithalms.layouts.app')

@section('title', ($current?->title ?? $course->title).' - ZenithaLMS')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 grid grid-cols-1 lg:grid-cols-3 gap-8">
    <article class="lg:col-span-2 min-w-0">
        <a href="{{ route('zenithalms.courses.show', $course->slug) }}" class="text-primary-600 hover:underline">{{ $course->title }}</a>
        @if($current)
            <h1 class="text-3xl font-bold text-neutral-900 mt-3 break-words">{{ $current->title }}</h1>
            <p class="text-sm text-neutral-500 mt-1">{{ $current->duration_minutes }} minutes</p>
            @if($current->video_url)
                <a href="{{ $current->video_url }}" target="_blank" rel="noopener noreferrer" class="inline-block mt-6 px-4 py-2 rounded-lg bg-neutral-900 text-white">Watch the video</a>
            @endif
            <div class="mt-6 rounded-xl border bg-white p-6 text-neutral-700 leading-relaxed break-words">{!! nl2br(e(trim(html_entity_decode(strip_tags($current->content ?? $current->description ?? 'This lesson has no text yet.'))))) !!}</div>
            @if($completed->contains($current->id))
                <p class="mt-6 font-semibold text-green-700">You completed this lesson.</p>
            @else
                <form method="POST" action="{{ route('zenithalms.courses.complete', [$course->slug, $current->id]) }}" class="mt-6">
                    @csrf
                    <button type="submit" class="px-6 py-3 rounded-xl bg-primary-500 text-white font-semibold hover:bg-primary-600">Mark as completed</button>
                </form>
            @endif
        @else
            <p class="mt-6 rounded-xl border bg-white p-6 text-neutral-600">This course has no lessons yet.</p>
        @endif
    </article>
    <aside>
        <p class="font-semibold text-neutral-900">Progress: {{ round($enrollment->progress_percentage) }}%</p>
        <div class="mt-2 h-2 rounded-full bg-neutral-200"><div class="h-2 rounded-full bg-primary-500" style="width: {{ $enrollment->progress_percentage }}%"></div></div>
        <ol class="mt-6 rounded-xl border bg-white divide-y">
            @foreach($lessons as $lesson)
                <li>
                    <a href="{{ route('zenithalms.courses.learn', [$course->slug, $lesson->id]) }}" @if($current?->is($lesson)) aria-current="page" @endif class="flex items-center gap-3 p-4 hover:bg-neutral-50 {{ $current?->is($lesson) ? 'font-semibold text-primary-600' : 'text-neutral-700' }}">
                        <span class="material-icons-round text-base" aria-hidden="true">{{ $completed->contains($lesson->id) ? 'check_circle' : 'radio_button_unchecked' }}</span>
                        <span class="min-w-0 break-words">{{ $lesson->title }}</span>
                    </a>
                </li>
            @endforeach
        </ol>
    </aside>
</div>
@endsection

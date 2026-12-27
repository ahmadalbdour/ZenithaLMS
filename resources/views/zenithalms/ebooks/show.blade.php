@extends('zenithalms.layouts.app')

@section('title', $ebook->title.' - ZenithaLMS')
@section('description', \Illuminate\Support\Str::limit(strip_tags($ebook->description), 155))

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <a href="{{ route('zenithalms.ebooks.index') }}" class="text-primary-600 hover:underline">All ebooks</a>
    <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-8">
        <img src="{{ $ebook->thumbnail_url }}" alt="" class="w-full rounded-xl object-cover">
        <div class="md:col-span-2 min-w-0">
            <h1 class="text-3xl font-bold text-neutral-900 break-words">{{ $ebook->title }}</h1>
            <p class="mt-2 text-neutral-600">{{ $ebook->user?->name }}@if($ebook->category) &middot; {{ $ebook->category->name }}@endif</p>
            <p class="mt-4 text-2xl font-bold text-primary-600">{{ $ebook->is_free ? 'Free' : '$'.number_format($ebook->price, 2) }}</p>
            <div class="mt-4 text-neutral-700 break-words">{!! nl2br(e(strip_tags($ebook->description))) !!}</div>
            <p class="mt-4 text-sm text-neutral-500">{{ strtoupper($ebook->file_type) }} &middot; {{ $ebook->file_size_formatted }}</p>
            <div class="mt-6">
                @guest
                    <a href="{{ route('login') }}" class="inline-block px-6 py-3 rounded-xl bg-primary-500 text-white">Sign in to download</a>
                @elseif($hasAccess)
                    <a href="{{ route('zenithalms.ebooks.download', $ebook->id) }}" class="inline-block px-6 py-3 rounded-xl bg-primary-500 text-white">Download</a>
                @else
                    <p class="text-neutral-600">You need to buy this ebook to download it.</p>
                @endguest
            </div>
        </div>
    </div>
    @if($similarEbooks->isNotEmpty())
        <h2 class="mt-12 mb-4 text-xl font-bold">Similar ebooks</h2>
        <ul class="space-y-2">
            @foreach($similarEbooks as $similar)
                <li><a href="{{ route('zenithalms.ebooks.show', $similar->slug) }}" class="text-primary-600 hover:underline">{{ $similar->title }}</a></li>
            @endforeach
        </ul>
    @endif
</div>
@endsection

@extends('zenithalms.layouts.app')

@section('title', $blog->title.' - ZenithaLMS')
@section('description', \Illuminate\Support\Str::limit($blog->excerpt, 155))

@section('content')
<article class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <a href="{{ route('zenithalms.blog.index') }}" class="text-purple-600 hover:underline">Back to blog</a>
    <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 mt-6 break-words">{{ $blog->title }}</h1>
    <p class="mt-4 text-sm text-gray-500">
        {{ $blog->user?->name }} &middot; {{ ($blog->published_at ?? $blog->created_at)->format('M j, Y') }} &middot; {{ $blog->reading_time }}
    </p>
    @if($blog->featured_image)
        <img src="{{ $blog->featured_image_url }}" alt="" class="mt-8 w-full rounded-xl">
    @endif
    <div class="mt-8 text-gray-700 leading-relaxed break-words">{!! nl2br(e(strip_tags($blog->content))) !!}</div>

    @if($relatedPosts->isNotEmpty())
        <section class="mt-12 border-t pt-8">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Related posts</h2>
            <ul class="space-y-2">
                @foreach($relatedPosts as $post)
                    <li><a href="{{ route('zenithalms.blog.show', $post->slug) }}" class="text-purple-600 hover:underline">{{ $post->title }}</a></li>
                @endforeach
            </ul>
        </section>
    @endif
</article>
@endsection

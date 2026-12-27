@extends('zenithalms.layouts.app')

@section('title', 'Virtual Classes - ZenithaLMS')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-3xl md:text-4xl font-bold text-neutral-900 mb-6">Virtual classes</h1>
    <form method="GET" class="flex flex-wrap gap-3 mb-8">
        <input type="search" name="search" value="{{ request('search') }}" aria-label="Search classes" placeholder="Search classes" class="rounded-lg border-neutral-300 min-w-0 flex-1">
        <button type="submit" class="px-4 py-2 rounded-lg bg-primary-500 text-white">Search</button>
    </form>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($virtualClasses as $virtualClass)
            <a href="{{ route('zenithalms.virtual-class.show', $virtualClass->id) }}" class="block rounded-xl border bg-white p-5 hover:shadow-lg">
                <p class="text-sm text-primary-600">{{ ucfirst($virtualClass->status) }}</p>
                <h2 class="font-bold text-lg break-words">{{ $virtualClass->title }}</h2>
                <p class="mt-2 text-sm text-neutral-600">{{ $virtualClass->scheduled_at->format('M j, Y g:i A') }} &middot; {{ $virtualClass->duration_minutes }} minutes</p>
                <p class="text-sm text-neutral-600">{{ $virtualClass->instructor?->name }}</p>
            </a>
        @empty
            <p class="text-neutral-600">No virtual classes found.</p>
        @endforelse
    </div>
    <div class="mt-8">{{ $virtualClasses->links() }}</div>
</div>
@endsection

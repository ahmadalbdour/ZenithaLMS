@extends('zenithalms.layouts.app')

@section('title', 'Ebooks - ZenithaLMS')

@section('content')
<div class="bg-gradient-to-r from-primary-500 to-accent-purple text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 text-center">
        <h1 class="text-4xl font-bold">Ebooks</h1>
        <p class="mt-2 text-primary-100">Read and download books that go with your courses</p>
    </div>
</div>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <form method="GET" action="{{ route('zenithalms.ebooks.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3 mb-8">
        <input type="search" name="search" value="{{ request('search') }}" aria-label="Search ebooks" placeholder="Search ebooks" class="rounded-lg border-neutral-300 min-w-0">
        <select name="category" aria-label="Category" class="rounded-lg border-neutral-300 min-w-0">
            <option value="">All categories</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        <select name="price_type" aria-label="Price" class="rounded-lg border-neutral-300 min-w-0">
            <option value="">All prices</option>
            <option value="free" @selected(request('price_type') === 'free')>Free</option>
            <option value="paid" @selected(request('price_type') === 'paid')>Paid</option>
        </select>
        <button type="submit" class="px-4 py-2 rounded-lg bg-primary-500 text-white">Search</button>
    </form>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @forelse($ebooks as $ebook)
            <a href="{{ route('zenithalms.ebooks.show', $ebook->slug) }}" class="block rounded-xl border bg-white overflow-hidden hover:shadow-lg">
                <img src="{{ $ebook->thumbnail_url }}" alt="" loading="lazy" class="h-40 w-full object-cover">
                <div class="p-4">
                    <h2 class="font-bold break-words">{{ $ebook->title }}</h2>
                    <p class="text-sm text-neutral-600">{{ $ebook->user?->name }}</p>
                    <p class="mt-2 font-semibold text-primary-600">{{ $ebook->is_free ? 'Free' : '$'.number_format($ebook->price, 2) }}</p>
                </div>
            </a>
        @empty
            <p class="text-neutral-600">No ebooks found.</p>
        @endforelse
    </div>
    <div class="mt-8">{{ $ebooks->withQueryString()->links() }}</div>
</div>
@endsection

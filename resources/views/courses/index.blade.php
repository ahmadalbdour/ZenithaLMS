@extends('zenithalms.layouts.app')

@section('title', 'Courses - ZenithaLMS')

@section('content')
<!-- Header -->
<div class="bg-gradient-to-r from-primary-500 to-accent-purple text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">Explore Courses</h1>
            <p class="text-xl text-primary-100 max-w-3xl mx-auto">
                Discover our comprehensive collection of courses taught by industry experts
            </p>
        </div>
    </div>
</div>

<!-- Search and Filters -->
<div class="bg-white border-b shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
        <form method="GET" action="{{ route('zenithalms.courses.index') }}" class="grid grid-cols-2 lg:grid-cols-6 gap-3">
            <input type="search" name="search" value="{{ request('search') }}" aria-label="Search courses" placeholder="Search courses" class="col-span-2 lg:col-span-1 rounded-xl border-neutral-300 text-sm min-w-0">
            <select name="category" aria-label="All categories" class="rounded-xl border-neutral-300 text-sm min-w-0">
                <option value="">All categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->name }}</option>
                @endforeach
            </select>
            <select name="level" aria-label="All levels" class="rounded-xl border-neutral-300 text-sm min-w-0">
                <option value="">All levels</option>
                <option value="beginner" @selected(request('level') === 'beginner')>Beginner</option>
                <option value="intermediate" @selected(request('level') === 'intermediate')>Intermediate</option>
                <option value="advanced" @selected(request('level') === 'advanced')>Advanced</option>
                <option value="expert" @selected(request('level') === 'expert')>Expert</option>
            </select>
            <select name="price_type" aria-label="All prices" class="rounded-xl border-neutral-300 text-sm min-w-0">
                <option value="">All prices</option>
                <option value="free" @selected(request('price_type') === 'free')>Free</option>
                <option value="paid" @selected(request('price_type') === 'paid')>Paid</option>
            </select>
            <select name="sort" aria-label="Newest first" class="rounded-xl border-neutral-300 text-sm min-w-0">
                <option value="">Newest first</option>
                <option value="price_asc" @selected(request('sort') === 'price_asc')>Price: low to high</option>
                <option value="price_desc" @selected(request('sort') === 'price_desc')>Price: high to low</option>
                <option value="featured" @selected(request('sort') === 'featured')>Featured</option>
            </select>
            <button type="submit" class="col-span-2 lg:col-span-1 px-4 py-2 rounded-xl bg-primary-500 text-white font-semibold hover:bg-primary-600">Search</button>
        </form>
    </div>
</div>

<!-- Main Content -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    @if($courses->isEmpty())
        <div class="text-center py-12">
            <div class="material-icons-round text-6xl text-neutral-300 mb-4">search_off</div>
            <h3 class="text-xl font-semibold text-neutral-600 mb-2">No courses found</h3>
            <p class="text-neutral-500">Try adjusting your search criteria or filters.</p>
        </div>
    @else
        <!-- Course Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($courses as $course)
                <div class="bg-white rounded-2xl border border-neutral-200 overflow-hidden hover:shadow-xl transition-all duration-300 group w-full max-w-full">
                    <!-- Course Image -->
                    <div class="relative h-48 bg-gradient-to-br from-primary-100 to-accent-purple/20 overflow-hidden w-full">
                        <img src="{{ $course->thumbnail_url ?? asset('images/course-placeholder.png') }}"
                             alt="{{ $course->title }}"
                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300"
                             onerror="this.src='{{ asset('images/course-placeholder.png') }}'">

                        <!-- Badges -->
                        <div class="absolute top-3 start-3 flex gap-2">
                            @if($course->is_featured ?? false)
                                <span class="px-2 py-1 bg-accent-yellow text-white text-xs font-bold rounded-full">
                                    FEATURED
                                </span>
                            @endif
                            @if($course->is_free)
                                <span class="px-2 py-1 bg-accent-green text-white text-xs font-bold rounded-full">
                                    FREE
                                </span>
                            @endif
                        </div>

                        <!-- Price -->
                        <div class="absolute bottom-3 end-3">
                            @if($course->is_free)
                                <span class="px-3 py-1 bg-accent-green text-white text-sm font-bold rounded-full">
                                    Free
                                </span>
                            @else
                                <span class="px-3 py-1 bg-primary-500 text-white text-sm font-bold rounded-full">
                                    ${{ number_format((float)$course->price, 2) }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Course Content -->
                    <div class="p-6 w-full">
                        <!-- Category and Level -->
                        <div class="flex items-center gap-2 mb-3 flex-wrap">
                            @if($course->category)
                                <span class="px-2 py-1 bg-primary-100 text-primary-600 text-xs font-semibold rounded-full">
                                    {{ $course->category->name }}
                                </span>
                            @endif
                            @if($course->level)
                                <span class="px-2 py-1 bg-neutral-100 text-neutral-600 text-xs font-semibold rounded-full">
                                    {{ ucfirst($course->level) }}
                                </span>
                            @endif
                        </div>

                        <!-- Title -->
                        <h3 class="text-lg font-bold text-neutral-900 mb-2 line-clamp-2 overflow-hidden">
                            {{ $course->title }}
                        </h3>

                        <!-- Description -->
                        <p class="text-neutral-600 text-sm mb-4 line-clamp-3 overflow-hidden">
                            {{ $course->description }}
                        </p>

                        <!-- Meta Info -->
                        <div class="flex items-center justify-between text-sm text-neutral-500 mb-4">
                            <div class="flex items-center gap-1">
                                <span class="material-icons-round text-sm">person</span>
                                <span>{{ $course->instructor_name ?? 'Instructor' }}</span>
                            </div>
                            <div class="flex items-center gap-1">
                                <span class="material-icons-round text-sm">schedule</span>
                                <span>{{ $course->duration_minutes ? round($course->duration_minutes / 60) : 0 }}h</span>
                            </div>
                        </div>

                        <!-- Action Button -->
                        <a href="{{ route('zenithalms.courses.show', $course->slug) }}"
                           class="w-full px-4 py-2 bg-primary-500 text-white rounded-xl font-semibold hover:bg-primary-600 transition-colors text-center">
                            View Course
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-12">
            {{ $courses->links() }}
        </div>
    @endif
</div>
@endsection

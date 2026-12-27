<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ in_array(app()->getLocale(), ['ar', 'fa', 'he', 'ur'], true) ? 'rtl' : 'ltr' }}">
<head>
    @include('partials.head', ['title' => 'Features - ZenithaLMS', 'description' => 'Courses, lessons, progress tracking, ebooks, virtual classes and dashboards in one open-source LMS.'])
</head>
<body class="bg-gray-50">
    @include('partials.nav')

    <section class="bg-gradient-to-r from-blue-600 to-blue-700 text-white py-20">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">Features</h1>
            <p class="text-xl text-blue-100">What you can do with ZenithaLMS today.</p>
        </div>
    </section>

    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ([
                ['Course catalog', 'Search courses and filter them by category, level and price.'],
                ['Lessons and progress', 'Enroll in a course, work through its lessons and pick up where you stopped.'],
                ['Course builder', 'Instructors arrange lessons and quizzes inside their courses.'],
                ['Ebook library', 'Publish free or paid ebooks and control who can download them.'],
                ['Virtual classes', 'Schedule live classes. The meeting link and password are shown to participants only.'],
                ['Blog', 'Publish articles for your students and visitors.'],
                ['Dashboards for each role', 'Students, instructors, organizations and administrators each get their own dashboard.'],
                ['Notifications', 'Students and staff see updates about their account and payments.'],
                ['Wallet and payment history', 'Students see their balance and past payments. Connect a payment provider before selling courses.'],
                ['Account security', 'Email verification, password reset and two-factor authentication.'],
                ['Several organizations', 'Run separate organizations, each with its own database.'],
                ['REST API', 'Connect other apps to courses, ebooks, quizzes and forums with token authentication.'],
            ] as [$name, $text])
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-2">{{ $name }}</h2>
                    <p class="text-gray-600">{{ $text }}</p>
                </div>
            @endforeach
        </div>
        <div class="text-center mt-12 px-4">
            <a href="{{ route('zenithalms.courses.index') }}" class="inline-block bg-blue-600 text-white px-8 py-4 rounded-lg font-semibold hover:bg-blue-700">Browse Courses</a>
        </div>
    </section>

    @include('partials.footer')
</body>
</html>

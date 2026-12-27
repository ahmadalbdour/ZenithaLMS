<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ in_array(app()->getLocale(), ['ar', 'fa', 'he', 'ur'], true) ? 'rtl' : 'ltr' }}">
<head>
    @include('partials.head', ['title' => 'Privacy Policy - ZenithaLMS', 'description' => 'What data ZenithaLMS stores and why.'])
</head>
<body class="bg-gray-50">
    @include('partials.nav')
    <main class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-16 space-y-6 text-gray-700">
        <h1 class="text-4xl font-bold text-gray-900">Privacy Policy</h1>
        <p>This page describes the data that the ZenithaLMS software stores. Whoever runs this site is responsible for it and should review this text before launch.</p>
        <h2 class="text-2xl font-semibold text-gray-900">What is stored</h2>
        <ul class="list-disc ps-6 space-y-2">
            <li>Account details: your name, email address, hashed password and any profile fields you fill in.</li>
            <li>Learning activity: enrolments, progress, quiz attempts and certificates.</li>
            <li>Payment records: amount, status and reference.</li>
            <li>Contact form messages: these are sent by email to the site owner.</li>
        </ul>
        <h2 class="text-2xl font-semibold text-gray-900">Cookies</h2>
        <p>The site uses cookies to keep you signed in and to protect forms against forged requests.</p>
        <h2 class="text-2xl font-semibold text-gray-900">Your choices</h2>
        <p>You can edit or delete your account from your profile. For any other request, use the <a href="{{ route('contact') }}" class="text-blue-600 underline">contact page</a>.</p>
    </main>
    @include('partials.footer')
</body>
</html>

@extends('zenithalms.layouts.app')

@section('title', 'Notifications - ZenithaLMS')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Notifications</h1>
        @if($notifications->contains(fn ($notification) => ! $notification->is_read))
            <form method="POST" action="{{ route('zenithalms.tenant.notifications.read-all') }}">
                @csrf
                <button type="submit" class="text-purple-600 hover:underline">Mark all as read</button>
            </form>
        @endif
    </div>
    <ul class="space-y-4">
        @forelse($notifications as $notification)
            <li class="rounded-xl border p-4 {{ $notification->is_read ? 'bg-white' : 'bg-purple-50 border-purple-200' }}">
                <p class="font-semibold text-gray-900">{{ $notification->title ?? 'Notification' }}</p>
                <p class="text-gray-600 break-words">{{ $notification->message }}</p>
                <p class="mt-1 text-sm text-gray-500">{{ $notification->created_at->diffForHumans() }}</p>
            </li>
        @empty
            <li class="rounded-xl border bg-white p-8 text-center text-gray-500">You have no notifications.</li>
        @endforelse
    </ul>
    <div class="mt-6">{{ $notifications->links() }}</div>
</div>
@endsection

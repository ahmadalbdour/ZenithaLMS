@extends('zenithalms.layouts.app')

@section('title', 'Payment History - ZenithaLMS')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Payment history</h1>
    <div class="overflow-x-auto rounded-xl border bg-white">
        <table class="min-w-full text-start text-sm">
            <thead class="bg-gray-50 text-gray-500">
                <tr><th class="px-4 py-3 text-start">Date</th><th class="px-4 py-3 text-start">Item</th><th class="px-4 py-3 text-start">Amount</th><th class="px-4 py-3 text-start">Status</th></tr>
            </thead>
            <tbody class="divide-y">
                @forelse($payments as $payment)
                    <tr>
                        <td class="px-4 py-3 whitespace-nowrap">{{ $payment->created_at->format('M j, Y') }}</td>
                        <td class="px-4 py-3">{{ $payment->course?->title ?? $payment->ebook?->title ?? 'Payment' }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">{{ number_format($payment->amount, 2) }} {{ $payment->currency }}</td>
                        <td class="px-4 py-3">{{ ucfirst($payment->status) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-8 text-center text-gray-500">You have no payments yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $payments->links() }}</div>
</div>
@endsection

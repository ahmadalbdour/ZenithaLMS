@extends('zenithalms.layouts.app')

@section('title', 'My Wallet - ZenithaLMS')

@section('content')
<div class="bg-gray-50 min-h-screen py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header Section -->
        <div class="mb-10">
            <h1 class="text-3xl font-bold text-gray-900">My Wallet</h1>
            <p class="mt-2 text-sm text-gray-600">Manage your credits, view transaction history, and fund your account.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Column: Balance & Quick Actions -->
            <div class="lg:col-span-1 space-y-8">
                <!-- Balance Card -->
                <div class="bg-gradient-to-br from-blue-600 to-indigo-700 rounded-2xl shadow-xl p-8 text-white">
                    <div class="flex items-center justify-between mb-8">
                        <div class="p-3 bg-white/20 rounded-xl">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                            </svg>
                        </div>
                        <span class="text-sm font-medium bg-white/20 px-3 py-1 rounded-full">Active</span>
                    </div>
                    <div>
                        <p class="text-blue-100 text-sm font-medium mb-1">Available Balance</p>
                        <h2 class="text-4xl font-bold tracking-tight">{{ $wallet->formatted_balance }}</h2>
                    </div>
                    <div class="mt-8 pt-8 border-t border-white/10 grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-blue-100 text-xs font-medium mb-1">Total Earned</p>
                            <p class="text-lg font-semibold">${{ number_format($wallet->total_earned, 2) }}</p>
                        </div>
                        <div>
                            <p class="text-blue-100 text-xs font-medium mb-1">Total Spent</p>
                            <p class="text-lg font-semibold">${{ number_format($wallet->total_spent, 2) }}</p>
                        </div>
                    </div>
                </div>

                <!-- Add Funds Form -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
                    <h3 class="text-lg font-bold text-gray-900 mb-6">Add Funds</h3>
                    <form action="{{ route('zenithalms.tenant.payment.add-funds') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Amount to Add (USD)</label>
                            <div class="relative">
                                <span class="absolute start-4 top-1/2 -translate-y-1/2 text-gray-400">$</span>
                                <input type="number" name="amount" min="1" max="1000" step="0.01" value="50.00" class="w-full ps-8 pe-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Payment Method</label>
                            <select name="payment_gateway" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all appearance-none">
                                <option value="stripe">Stripe / Credit Card</option>
                                <option value="paypal">PayPal</option>
                                <option value="razorpay">Razorpay</option>
                            </select>
                        </div>
                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-xl transition-colors shadow-lg shadow-blue-200">
                            Proceed to Payment
                        </button>
                    </form>
                    <p class="mt-4 text-center text-xs text-gray-400">Secure transactions encrypted with SSL</p>
                </div>
            </div>

            <!-- Right Column: Transaction History -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-8 py-6 border-b border-gray-100 flex items-center justify-between">
                        <h3 class="text-lg font-bold text-gray-900">Transaction History</h3>
                        <button class="text-sm text-blue-600 font-semibold hover:text-blue-700">View All</button>
                    </div>
                    
                    @if($transactions->isEmpty())
                        <div class="p-12 text-center">
                            <div class="inline-flex items-center justify-center w-16 h-16 bg-gray-50 rounded-full mb-4">
                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                </svg>
                            </div>
                            <h4 class="text-gray-900 font-medium mb-1">No transactions yet</h4>
                            <p class="text-gray-500 text-sm">Your financial activities will appear here.</p>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full text-start">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-8 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Transaction</th>
                                        <th class="px-8 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Date</th>
                                        <th class="px-8 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-end">Amount</th>
                                        <th class="px-8 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach($transactions as $transaction)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-8 py-5">
                                            <div class="flex items-center">
                                                <div class="p-2 rounded-lg {{ $transaction->transaction_type === 'credit' ? 'bg-green-50 text-green-600' : 'bg-red-50 text-red-600' }} me-4">
                                                    @if($transaction->transaction_type === 'credit')
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12"></path>
                                                        </svg>
                                                    @else
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 13l-5 5m0 0l-5-5m5 5V6"></path>
                                                        </svg>
                                                    @endif
                                                </div>
                                                <div>
                                                    <p class="text-sm font-bold text-gray-900">{{ $transaction->description }}</p>
                                                    <p class="text-xs text-gray-500">ID: {{ $transaction->reference_id ?? 'N/A' }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-8 py-5 text-sm text-gray-600">
                                            {{ $transaction->created_at->format('M d, Y') }}
                                            <p class="text-xs text-gray-400">{{ $transaction->created_at->format('h:i A') }}</p>
                                        </td>
                                        <td class="px-8 py-5 text-end">
                                            <span class="text-sm font-bold {{ $transaction->transaction_type === 'credit' ? 'text-green-600' : 'text-red-600' }}">
                                                {{ $transaction->transaction_type === 'credit' ? '+' : '-' }}${{ number_format($transaction->amount, 2) }}
                                            </span>
                                        </td>
                                        <td class="px-8 py-5 text-center">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                Completed
                                            </span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

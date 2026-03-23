@extends('zenithalms.layouts.app')

@section('title', 'Organization Dashboard - ZenithaLMS')

@push('styles')
<style>
.organization-card {
    transition: all 0.3s ease;
    border-left: 4px solid transparent;
}
.organization-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}
.stat-card {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: white;
}
.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.2);
}
.quick-action-card {
    transition: all 0.3s ease;
    border: 2px solid transparent;
}
.quick-action-card:hover {
    border-color: #10b981;
    transform: translateY(-3px);
}
.chart-container {
    position: relative;
    height: 300px;
}
.activity-item {
    transition: all 0.2s ease;
}
.activity-item:hover {
    background-color: #f8f9fa;
    transform: translateX(5px);
}
</style>
@endpush

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Enhanced Header -->
    <div class="bg-gradient-to-r from-green-600 to-green-800 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-6">
                <div>
                    <h1 class="text-3xl font-bold">Organization Dashboard</h1>
                    <p class="text-green-100 mt-1">Manage your organization's learning ecosystem</p>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="bg-green-700 text-white px-4 py-2 rounded-full text-sm font-semibold">
                        {{ $user->organization->name ?? 'Your Organization' }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Welcome Section -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-8 organization-card">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">Welcome back, {{ $user->name }}!</h2>
                    <p class="text-gray-600 mt-2">Here's what's happening in your organization today.</p>
                </div>
                <div class="text-right">
                    <p class="text-sm text-gray-500">Organization Admin</p>
                    <p class="text-lg font-semibold text-green-600">{{ now()->format('l, F j, Y') }}</p>
                </div>
            </div>
        </div>

        <!-- Stats Overview -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="stat-card rounded-lg shadow-lg p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-green-700 bg-opacity-50 rounded-full">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-green-100 text-sm">Total Members</p>
                        <p class="text-3xl font-bold">{{ $stats['members_count'] ?? 0 }}</p>
                    </div>
                </div>
            </div>

            <div class="stat-card rounded-lg shadow-lg p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-green-700 bg-opacity-50 rounded-full">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-green-100 text-sm">Total Courses</p>
                        <p class="text-3xl font-bold">{{ $stats['assigned_courses'] ?? 0 }}</p>
                    </div>
                </div>
            </div>

            <div class="stat-card rounded-lg shadow-lg p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-green-700 bg-opacity-50 rounded-full">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-green-100 text-sm">Active Courses</p>
                        <p class="text-3xl font-bold">{{ $stats['active_courses'] ?? 0 }}</p>
                    </div>
                </div>
            </div>

            <div class="stat-card rounded-lg shadow-lg p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-green-700 bg-opacity-50 rounded-full">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-green-100 text-sm">Total Enrollments</p>
                        <p class="text-3xl font-bold">{{ $stats['progress_overview']['total_enrollments'] ?? 0 }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
            <div class="lg:col-span-2">
                <h3 class="text-xl font-semibold text-gray-800 mb-4">Quick Actions</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <a href="#" class="quick-action-card bg-white rounded-lg shadow-md p-6 hover:shadow-lg">
                        <div class="flex items-center">
                            <div class="p-3 bg-green-100 rounded-full">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h4 class="font-semibold text-gray-800">Add Members</h4>
                                <p class="text-sm text-gray-600">Invite new members to your organization</p>
                            </div>
                        </div>
                    </a>

                    <a href="#" class="quick-action-card bg-white rounded-lg shadow-md p-6 hover:shadow-lg">
                        <div class="flex items-center">
                            <div class="p-3 bg-green-100 rounded-full">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h4 class="font-semibold text-gray-800">Create Course</h4>
                                <p class="text-sm text-gray-600">Create a new course for your organization</p>
                            </div>
                        </div>
                    </a>

                    <a href="#" class="quick-action-card bg-white rounded-lg shadow-md p-6 hover:shadow-lg">
                        <div class="flex items-center">
                            <div class="p-3 bg-green-100 rounded-full">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h4 class="font-semibold text-gray-800">View Reports</h4>
                                <p class="text-sm text-gray-600">Generate and view organization reports</p>
                            </div>
                        </div>
                    </a>

                    <a href="#" class="quick-action-card bg-white rounded-lg shadow-md p-6 hover:shadow-lg">
                        <div class="flex items-center">
                            <div class="p-3 bg-green-100 rounded-full">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h4 class="font-semibold text-gray-800">Settings</h4>
                                <p class="text-sm text-gray-600">Manage organization settings</p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Progress Overview -->
            <div>
                <h3 class="text-xl font-semibold text-gray-800 mb-4">Progress Overview</h3>
                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="space-y-4">
                        <div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Total Enrollments</span>
                                <span class="font-semibold">{{ $stats['progress_overview']['total_enrollments'] ?? 0 }}</span>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Completed Courses</span>
                                <span class="font-semibold">{{ $stats['progress_overview']['completed_courses'] ?? 0 }}</span>
                            </div>
                        </div>
                        <div class="pt-4 border-t">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Completion Rate</span>
                                <span class="font-semibold text-green-600">
                                    @if(($stats['progress_overview']['total_enrollments'] ?? 0) > 0)
                                        {{ round((($stats['progress_overview']['completed_courses'] ?? 0) / $stats['progress_overview']['total_enrollments']) * 100, 1) }}%
                                    @else
                                        0%
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-xl font-semibold text-gray-800 mb-4">Organization Overview</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="text-center">
                    <div class="text-3xl font-bold text-green-600">{{ $stats['members_count'] ?? 0 }}</div>
                    <div class="text-sm text-gray-600 mt-1">Active Members</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-bold text-blue-600">{{ $stats['assigned_courses'] ?? 0 }}</div>
                    <div class="text-sm text-gray-600 mt-1">Total Courses</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-bold text-purple-600">{{ $stats['active_courses'] ?? 0 }}</div>
                    <div class="text-sm text-gray-600 mt-1">Published Courses</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

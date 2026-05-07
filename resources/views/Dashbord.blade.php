@extends('layouts.app')
@section('title', 'Dashbord | Admin')
@section('Main-Content')
    <div id="view-dashboard">
        <!-- Page Title -->
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-900">Dashboard Overview</h1>
            <p class="text-sm text-gray-500 mt-1">Welcome back Mrr.Saravuth</p>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-slate-50 rounded-lg text-slate-600">
                        <i class="fas fa-dollar-sign text-xl"></i>
                    </div>
                    <span class="text-green-500 text-sm font-medium flex items-center">
                        <i class="fas fa-arrow-up mr-1"></i> 12%
                    </span>
                </div>
                <h3 class="text-gray-500 text-sm font-medium uppercase tracking-wider">Total Revenue</h3>
                <p class="text-2xl font-bold text-gray-900 mt-1">$45,231.89</p>
            </div>

            <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-blue-50 rounded-lg text-blue-600">
                        <i class="fas fa-users text-xl"></i>
                    </div>

                </div>
                <h3 class="text-gray-500 text-sm font-medium uppercase tracking-wider">User</h3>
                <p class="text-2xl font-bold text-gray-900 mt-1">200</p>
            </div>

            <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-purple-50 rounded-lg text-purple-600">
                        <i class="fas fa-shopping-bag text-xl"></i>
                    </div>
                    <span class="text-red-500 text-sm font-medium flex items-center">
                        <i class="fas fa-arrow-down mr-1"></i> 3%
                    </span>
                </div>
                <h3 class="text-gray-500 text-sm font-medium uppercase tracking-wider">Total Orders</h3>
                <p class="text-2xl font-bold text-gray-900 mt-1">1,205</p>
            </div>

            <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-orange-50 rounded-lg text-orange-600">
                        <i class="fas fa-clock text-xl"></i>
                    </div>
                    <span class="text-green-500 text-sm font-medium flex items-center">
                        <i class="fas fa-arrow-up mr-1"></i> 5%
                    </span>
                </div>
                <h3 class="text-gray-500 text-sm font-medium uppercase tracking-wider">Conversion Rate</h3>
                <p class="text-2xl font-bold text-gray-900 mt-1">12.5%</p>
            </div>
        </div>
    </div>
@endsection

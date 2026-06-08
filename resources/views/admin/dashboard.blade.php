@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard Overview')

@section('content')
<!-- Quick Actions -->
<div class="mb-6 flex flex-wrap gap-3">
    <a href="{{ route('admin.cars.create') }}" class="px-4 py-2 bg-brand-primary text-white rounded-lg hover:bg-brand-primary/90 transition flex items-center space-x-2 shadow-brand-glow">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
        </svg>
        <span>Add Car</span>
    </a>
    <a href="{{ route('admin.offers.create') }}" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition flex items-center space-x-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7" />
        </svg>
        <span>Create Offer</span>
    </a>
    <a href="{{ route('admin.leads.index') }}" class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition flex items-center space-x-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
        </svg>
        <span>View Leads</span>
    </a>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 gap-6 mb-8 md:grid-cols-2 lg:grid-cols-4">
    <!-- Total Cars -->
    <div class="p-6 bg-gradient-to-br from-blue-500 to-blue-600 text-white rounded-xl shadow-lg transform hover:scale-105 transition-all duration-200">
        <div class="flex items-center justify-between mb-4">
            <div>
                <p class="text-sm font-medium text-brand-primary/80">Total Cars</p>
                <p class="text-4xl font-bold mt-2">{{ $total_cars }}</p>
            </div>
            <div class="p-4 bg-white bg-opacity-20 rounded-full backdrop-blur-sm">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                </svg>
            </div>
        </div>
        <div class="flex items-center justify-between text-sm">
            <div>
                <span class="font-semibold">{{ $available_cars }}</span>
                <span class="text-brand-primary/80 ml-1">Available</span>
            </div>
            <div>
                <span class="font-semibold">{{ $sold_cars }}</span>
                <span class="text-brand-primary/80 ml-1">Sold</span>
            </div>
        </div>
        <div class="mt-3 pt-3 border-t border-blue-400 border-opacity-30">
            <a href="{{ route('admin.cars.index') }}" class="text-sm hover:underline flex items-center">
                View all cars
                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </a>
        </div>
    </div>

    <!-- Total Brands -->
    <div class="p-6 bg-gradient-to-br from-green-500 to-green-600 text-white rounded-xl shadow-lg transform hover:scale-105 transition-all duration-200">
        <div class="flex items-center justify-between mb-4">
            <div>
                <p class="text-sm font-medium text-green-100">Brands</p>
                <p class="text-4xl font-bold mt-2">{{ $total_brands }}</p>
            </div>
            <div class="p-4 bg-white bg-opacity-20 rounded-full backdrop-blur-sm">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                </svg>
            </div>
        </div>
        <div class="mt-3 pt-3 border-t border-green-400 border-opacity-30">
            <a href="{{ route('admin.brands.index') }}" class="text-sm hover:underline flex items-center">
                Manage brands
                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </a>
        </div>
    </div>

    <!-- Active Offers -->
    <div class="p-6 bg-gradient-to-br from-yellow-500 to-orange-500 text-white rounded-xl shadow-lg transform hover:scale-105 transition-all duration-200">
        <div class="flex items-center justify-between mb-4">
            <div>
                <p class="text-sm font-medium text-yellow-100">Active Offers</p>
                <p class="text-4xl font-bold mt-2">{{ $active_offers }}</p>
            </div>
            <div class="p-4 bg-white bg-opacity-20 rounded-full backdrop-blur-sm">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7" />
                </svg>
            </div>
        </div>
        <div class="mt-3 pt-3 border-t border-yellow-400 border-opacity-30">
            <a href="{{ route('admin.offers.index') }}" class="text-sm hover:underline flex items-center">
                View all offers
                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </a>
        </div>
    </div>

    <!-- Total Leads -->
    <div class="p-6 bg-gradient-to-br from-purple-500 to-purple-600 text-white rounded-xl shadow-lg transform hover:scale-105 transition-all duration-200">
        <div class="flex items-center justify-between mb-4">
            <div>
                <p class="text-sm font-medium text-purple-100">Total Leads</p>
                <p class="text-4xl font-bold mt-2">{{ $total_leads }}</p>
            </div>
            <div class="p-4 bg-white bg-opacity-20 rounded-full backdrop-blur-sm">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
            </div>
        </div>
        <div class="flex items-center justify-between text-sm">
            <div>
                <span class="font-semibold">{{ $new_leads }}</span>
                <span class="text-purple-100 ml-1">New</span>
            </div>
            <div>
                <span class="font-semibold">{{ $contacted_leads }}</span>
                <span class="text-purple-100 ml-1">Contacted</span>
            </div>
        </div>
        <div class="mt-3 pt-3 border-t border-purple-400 border-opacity-30">
            <a href="{{ route('admin.leads.index') }}" class="text-sm hover:underline flex items-center">
                Manage leads
                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </a>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
    <!-- Recent Cars -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-6 py-4">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-semibold text-white flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                    </svg>
                    Recent Cars
                </h2>
                <a href="{{ route('admin.cars.index') }}" class="text-sm text-white hover:text-brand-primary/80 flex items-center">
                    View All
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            </div>
        </div>
        <div class="p-6">
            @forelse($recent_cars as $car)
                <div class="flex items-center justify-between py-4 border-b last:border-0 hover:bg-gray-50 px-3 -mx-3 rounded-lg transition">
                    <div class="flex items-center space-x-3">
                        <div class="w-12 h-12 bg-gradient-to-br from-gray-100 to-gray-200 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                            </svg>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-900">{{ $car->carModel->brand->name }} {{ $car->carModel->name }}</p>
                            <p class="text-sm text-gray-600">{{ $car->year }} • {{ $car->trim }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-gray-900 mb-1">@price($car->price)</p>
                        <span class="px-3 py-1 text-xs font-medium rounded-full
                            {{ $car->status === 'available' ? 'bg-green-100 text-green-700' : '' }}
                            {{ $car->status === 'sold' ? 'bg-red-100 text-red-700' : '' }}
                            {{ $car->status === 'hot' ? 'bg-orange-100 text-orange-700' : '' }}
                            {{ $car->status === 'new' ? 'bg-brand-primary/10 text-brand-primary' : '' }}
                        ">
                            {{ ucfirst($car->status) }}
                        </span>
                    </div>
                </div>
            @empty
                <div class="text-center py-8">
                    <svg class="w-16 h-16 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                    </svg>
                    <p class="text-gray-500">No cars yet</p>
                    <a href="{{ route('admin.cars.create') }}" class="text-brand-primary hover:underline text-sm mt-2 inline-block">Add your first car</a>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Recent Leads -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-purple-500 to-purple-600 px-6 py-4">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-semibold text-white flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    Recent Leads
                </h2>
                <a href="{{ route('admin.leads.index') }}" class="text-sm text-white hover:text-purple-100 flex items-center">
                    View All
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            </div>
        </div>
        <div class="p-6">
            @forelse($recent_leads as $lead)
                <div class="flex items-center justify-between py-4 border-b last:border-0 hover:bg-gray-50 px-3 -mx-3 rounded-lg transition">
                    <div class="flex items-center space-x-3">
                        <div class="w-12 h-12 bg-gradient-to-br
                            {{ $lead->type === 'buy' ? 'from-blue-100 to-blue-200' : '' }}
                            {{ $lead->type === 'sell' ? 'from-purple-100 to-purple-200' : '' }}
                            {{ $lead->type === 'financing' ? 'from-yellow-100 to-yellow-200' : '' }}
                            rounded-full flex items-center justify-center">
                            <span class="text-lg font-bold
                                {{ $lead->type === 'buy' ? 'text-brand-primary' : '' }}
                                {{ $lead->type === 'sell' ? 'text-purple-600' : '' }}
                                {{ $lead->type === 'financing' ? 'text-yellow-600' : '' }}
                            ">
                                {{ strtoupper(substr($lead->name, 0, 1)) }}
                            </span>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-900">{{ $lead->name }}</p>
                            <p class="text-sm text-gray-600">{{ $lead->phone }} • <span class="font-medium">{{ ucfirst($lead->type) }}</span></p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-gray-600 mb-1">{{ $lead->created_at->diffForHumans() }}</p>
                        <span class="px-3 py-1 text-xs font-medium rounded-full
                            {{ $lead->status === 'new' ? 'bg-brand-primary/10 text-brand-primary animate-pulse' : '' }}
                            {{ $lead->status === 'contacted' ? 'bg-yellow-100 text-yellow-700' : '' }}
                            {{ $lead->status === 'converted' ? 'bg-green-100 text-green-700' : '' }}
                            {{ $lead->status === 'lost' ? 'bg-red-100 text-red-700' : '' }}
                        ">
                            {{ ucfirst($lead->status) }}
                        </span>
                    </div>
                </div>
            @empty
                <div class="text-center py-8">
                    <svg class="w-16 h-16 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    <p class="text-gray-500">No leads yet</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

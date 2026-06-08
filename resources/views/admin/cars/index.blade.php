@extends('layouts.admin')

@section('title', 'Cars')
@section('page-title', 'Cars Inventory')

@section('content')
<!-- Header with Stats -->
<div class="mb-6 grid grid-cols-1 md:grid-cols-4 gap-4">
    <div class="bg-white rounded-lg shadow p-4">
        <p class="text-sm text-gray-600">Total</p>
        <p class="text-2xl font-bold text-gray-900">{{ $cars->total() }}</p>
    </div>
    <div class="bg-green-50 rounded-lg shadow p-4">
        <p class="text-sm text-green-600">Available</p>
        <p class="text-2xl font-bold text-green-700">{{ \App\Models\Car::where('status', 'available')->count() }}</p>
    </div>
    <div class="bg-orange-50 rounded-lg shadow p-4">
        <p class="text-sm text-orange-600">Hot Deals</p>
        <p class="text-2xl font-bold text-orange-700">{{ \App\Models\Car::where('status', 'hot')->count() }}</p>
    </div>
    <div class="bg-red-50 rounded-lg shadow p-4">
        <p class="text-sm text-red-600">Sold</p>
        <p class="text-2xl font-bold text-red-700">{{ \App\Models\Car::where('status', 'sold')->count() }}</p>
    </div>
</div>

<div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <a href="{{ route('admin.cars.create') }}" class="inline-flex items-center px-5 py-3 text-sm font-medium text-white bg-brand-primary rounded-lg hover:bg-brand-primary/90 shadow-brand-glow transition-all duration-200">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
        </svg>
        Add New Car
    </a>

    <form method="GET" class="flex flex-wrap gap-3">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search cars..." class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-brand-primary">

    <select name="status" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-brand-primary">
            <option value="">All Status</option>
            <option value="available" {{ request('status') == 'available' ? 'selected' : '' }}>✓ Available</option>
            <option value="hot" {{ request('status') == 'hot' ? 'selected' : '' }}>🔥 Hot</option>
            <option value="new" {{ request('status') == 'new' ? 'selected' : '' }}>⭐ New</option>
            <option value="sold" {{ request('status') == 'sold' ? 'selected' : '' }}>✕ Sold</option>
        </select>

    <select name="condition" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-brand-primary">
            <option value="">All Conditions</option>
            <option value="new" {{ request('condition') == 'new' ? 'selected' : '' }}>New</option>
            <option value="used" {{ request('condition') == 'used' ? 'selected' : '' }}>Used</option>
        </select>

        <button type="submit" class="px-5 py-2 text-sm font-medium text-white bg-gray-700 rounded-lg hover:bg-gray-800 transition">
            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
            </svg>
            Filter
        </button>

        @if(request('status') || request('condition') || request('search'))
            <a href="{{ route('admin.cars.index') }}" class="px-5 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition">
                ✕ Clear
            </a>
        @endif
    </form>
</div>

<div class="bg-white rounded-xl shadow-lg overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
            <tr>
                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Car</th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Details</th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Price</th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Status</th>
                <th class="px-6 py-4 text-right text-xs font-semibold text-gray-700 uppercase tracking-wider">Actions</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse($cars as $car)
                <tr class="hover:bg-brand-primary/5 transition-colors duration-150">
                    <td class="px-6 py-4">
                        <div class="flex items-center space-x-3">
                            <div class="w-16 h-16 bg-gradient-to-br from-gray-100 to-gray-200 rounded-lg flex items-center justify-center shadow-sm">
                                @if($car->main_image)
                                    <img src="{{ asset('storage/' . $car->main_image) }}" alt="{{ $car->carModel->brand->name }}" class="w-full h-full object-cover rounded-lg">
                                @else
                                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                                    </svg>
                                @endif
                            </div>
                            <div>
                                <div class="text-sm font-semibold text-gray-900">{{ $car->carModel->brand->name }} {{ $car->carModel->name }}</div>
                                <div class="text-sm text-gray-600">{{ $car->trim }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm text-gray-900 font-medium">{{ $car->year }} • {{ number_format($car->mileage) }} km</div>
                        <div class="text-sm text-gray-600 mt-1">
                            <span class="inline-flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                                {{ $car->fuel_type }}
                            </span>
                            <span class="mx-2">•</span>
                            <span>{{ $car->transmission }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-lg font-bold text-gray-900">@price($car->price)</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-3 py-1.5 text-xs font-semibold rounded-full shadow-sm
                            {{ $car->status === 'available' ? 'bg-green-100 text-green-800 border border-green-200' : '' }}
                            {{ $car->status === 'sold' ? 'bg-red-100 text-red-800 border border-red-200' : '' }}
                            {{ $car->status === 'hot' ? 'bg-orange-100 text-orange-800 border border-orange-200' : '' }}
                            {{ $car->status === 'new' ? 'bg-brand-primary/10 text-brand-primary border border-brand-primary/20' : '' }}
                        ">
                            {{ ucfirst($car->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <div class="flex items-center justify-end space-x-2">
                            <a href="{{ route('admin.cars.show', $car) }}" class="p-2 text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition" title="View">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </a>
                            <a href="{{ route('admin.cars.edit', $car) }}" class="p-2 text-brand-primary hover:underline hover:bg-brand-primary/5 rounded-lg transition" title="Edit">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </a>
                            <form action="{{ route('admin.cars.destroy', $car) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this car?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-red-600 hover:text-red-900 hover:bg-red-50 rounded-lg transition" title="Delete">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-16 text-center">
                        <svg class="w-20 h-20 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                        </svg>
                        <p class="text-gray-500 text-lg mb-4">No cars found</p>
                        @if(request()->hasAny(['status', 'condition', 'search']))
                            <a href="{{ route('admin.cars.index') }}" class="text-brand-primary hover:underline font-medium">Clear filters</a>
                        @else
                            <a href="{{ route('admin.cars.create') }}" class="inline-flex items-center px-4 py-2 bg-brand-primary text-white rounded-lg hover:bg-brand-primary/90 transition shadow-brand-glow">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                </svg>
                                Add your first car
                            </a>
                        @endif
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($cars->hasPages())
<div class="mt-6 bg-white rounded-lg shadow p-4">
    {{ $cars->links() }}
</div>
@endif
@endsection

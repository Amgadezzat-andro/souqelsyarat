@extends('layouts.admin')

@section('title', 'View Car')
@section('page-title', 'Car Details')

@section('content')
<div class="max-w-4xl">
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="p-6 border-b">
            <div class="flex items-center justify-between">
                <h2 class="text-2xl font-bold text-gray-900">
                    {{ $car->carModel->brand->name }} {{ $car->carModel->name }} {{ $car->trim }}
                </h2>
                <span class="px-3 py-1 text-sm rounded-full
                    {{ $car->status === 'available' ? 'bg-green-100 text-green-800' : '' }}
                    {{ $car->status === 'sold' ? 'bg-red-100 text-red-800' : '' }}
                    {{ $car->status === 'hot' ? 'bg-orange-100 text-orange-800' : '' }}
                    {{ $car->status === 'new' ? 'bg-brand-primary/10 text-brand-primary' : '' }}
                ">
                    {{ ucfirst($car->status) }}
                </span>
            </div>
        </div>

        <div class="p-6">
            @if($car->images->isNotEmpty())
                <div class="mb-8">
                    <h3 class="text-sm font-medium text-gray-500 mb-3">Gallery</h3>
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                        @foreach($car->images as $img)
                            <div class="relative group rounded-lg overflow-hidden border bg-gray-50">
                                <img src="{{ asset('storage/' . $img->path) }}" alt="Car image" class="w-full h-40 object-cover group-hover:scale-105 transition-transform duration-300">
                                @if($img->is_primary)
                                    <span class="absolute top-1 left-1 bg-brand-primary text-white text-[10px] px-1.5 py-0.5 rounded">Primary</span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h3 class="text-sm font-medium text-gray-500 mb-1">Brand</h3>
                    <p class="text-lg text-gray-900">{{ $car->carModel->brand->name }}</p>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-gray-500 mb-1">Model</h3>
                    <p class="text-lg text-gray-900">{{ $car->carModel->name }}</p>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-gray-500 mb-1">Trim</h3>
                    <p class="text-lg text-gray-900">{{ $car->trim }}</p>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-gray-500 mb-1">Year</h3>
                    <p class="text-lg text-gray-900">{{ $car->year }}</p>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-gray-500 mb-1">Mileage</h3>
                    <p class="text-lg text-gray-900">{{ number_format($car->mileage) }} km</p>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-gray-500 mb-1">Fuel Type</h3>
                    <p class="text-lg text-gray-900">{{ $car->fuel_type }}</p>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-gray-500 mb-1">Transmission</h3>
                    <p class="text-lg text-gray-900">{{ $car->transmission }}</p>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-gray-500 mb-1">Color</h3>
                    <p class="text-lg text-gray-900">{{ $car->color }}</p>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-gray-500 mb-1">Condition</h3>
                    <p class="text-lg text-gray-900">{{ ucfirst($car->condition) }}</p>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-gray-500 mb-1">Price</h3>
                    <p class="text-2xl font-bold text-gray-900">@price($car->price)</p>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-gray-500 mb-1">Created At</h3>
                    <p class="text-lg text-gray-900">{{ $car->created_at->format('Y-m-d H:i') }}</p>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-gray-500 mb-1">Updated At</h3>
                    <p class="text-lg text-gray-900">{{ $car->updated_at->format('Y-m-d H:i') }}</p>
                </div>
            </div>
        </div>

        <div class="p-6 bg-gray-50 border-t flex items-center justify-end space-x-3">
            <a href="{{ route('admin.cars.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                Back to List
            </a>
            <a href="{{ route('admin.cars.edit', $car) }}" class="px-4 py-2 text-sm font-medium text-white bg-brand-primary rounded-lg hover:bg-brand-primary/90 shadow-brand-glow">
                Edit Car
            </a>
        </div>
    </div>
</div>
@endsection

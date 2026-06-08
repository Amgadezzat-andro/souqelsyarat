@extends('layouts.admin')

@section('title', 'Edit Car Model')
@section('page-title', 'Edit Car Model')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('admin.car-models.update', $carModel) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="brand_id" class="block text-sm font-medium text-gray-700 mb-2">Brand</label>
                <select
                    name="brand_id"
                    id="brand_id"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-primary focus:border-brand-primary @error('brand_id') border-red-500 @enderror"
                    required
                >
                    <option value="">Select a brand</option>
                    @foreach($brands as $brand)
                        <option value="{{ $brand->id }}" {{ old('brand_id', $carModel->brand_id) == $brand->id ? 'selected' : '' }}>
                            {{ $brand->name }}
                        </option>
                    @endforeach
                </select>
                @error('brand_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Model Name</label>
                <input
                    type="text"
                    name="name"
                    id="name"
                    value="{{ old('name', $carModel->name) }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-primary focus:border-brand-primary @error('name') border-red-500 @enderror"
                    required
                >
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-end space-x-3">
                <a href="{{ route('admin.car-models.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200">
                    Cancel
                </a>
                <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-brand-primary rounded-lg hover:bg-brand-primary/90 shadow-brand-glow">
                    Update Model
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

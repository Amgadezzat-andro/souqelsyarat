@extends('layouts.admin')

@section('title', 'Edit Car')
@section('page-title', 'Edit Car')

@section('content')
<div class="max-w-4xl">
    <div class="bg-white rounded-lg shadow p-6">
    <form action="{{ route('admin.cars.update', $car) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Brand -->
                <div>
                    <label for="brand_id" class="block text-sm font-medium text-gray-700 mb-2">Brand</label>
                    <select
                        id="brand_id"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-primary focus:border-brand-primary"
                        onchange="updateModels()"
                        required
                    >
                        <option value="">Select a brand</option>
                        @foreach($brands as $brand)
                            <option value="{{ $brand->id }}"
                                data-models="{{ json_encode($brand->carModels) }}"
                                {{ $car->carModel->brand_id == $brand->id ? 'selected' : '' }}
                            >
                                {{ $brand->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Model -->
                <div>
                    <label for="car_model_id" class="block text-sm font-medium text-gray-700 mb-2">Model</label>
                    <select
                        name="car_model_id"
                        id="car_model_id"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-primary focus:border-brand-primary @error('car_model_id') border-red-500 @enderror"
                        required
                    >
                        <option value="{{ $car->car_model_id }}" selected>{{ $car->carModel->name }}</option>
                    </select>
                    @error('car_model_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Trim -->
                <div>
                    <label for="trim" class="block text-sm font-medium text-gray-700 mb-2">Trim</label>
                    <input
                        type="text"
                        name="trim"
                        id="trim"
                        value="{{ old('trim', $car->trim) }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-primary focus:border-brand-primary @error('trim') border-red-500 @enderror"
                        required
                    >
                    @error('trim')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Year -->
                <div>
                    <label for="year" class="block text-sm font-medium text-gray-700 mb-2">Year</label>
                    <input
                        type="number"
                        name="year"
                        id="year"
                        value="{{ old('year', $car->year) }}"
                        min="1900"
                        max="{{ date('Y') + 1 }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-primary focus:border-brand-primary @error('year') border-red-500 @enderror"
                        required
                    >
                    @error('year')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Mileage -->
                <div>
                    <label for="mileage" class="block text-sm font-medium text-gray-700 mb-2">Mileage (km)</label>
                    <input
                        type="number"
                        name="mileage"
                        id="mileage"
                        value="{{ old('mileage', $car->mileage) }}"
                        min="0"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-primary focus:border-brand-primary @error('mileage') border-red-500 @enderror"
                        required
                    >
                    @error('mileage')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Fuel Type -->
                <div>
                    <label for="fuel_type" class="block text-sm font-medium text-gray-700 mb-2">Fuel Type</label>
                    <select
                        name="fuel_type"
                        id="fuel_type"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-primary focus:border-brand-primary @error('fuel_type') border-red-500 @enderror"
                        required
                    >
                        <option value="">Select fuel type</option>
                        <option value="Petrol" {{ old('fuel_type', $car->fuel_type) == 'Petrol' ? 'selected' : '' }}>Petrol</option>
                        <option value="Diesel" {{ old('fuel_type', $car->fuel_type) == 'Diesel' ? 'selected' : '' }}>Diesel</option>
                        <option value="Hybrid" {{ old('fuel_type', $car->fuel_type) == 'Hybrid' ? 'selected' : '' }}>Hybrid</option>
                        <option value="Electric" {{ old('fuel_type', $car->fuel_type) == 'Electric' ? 'selected' : '' }}>Electric</option>
                    </select>
                    @error('fuel_type')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Transmission -->
                <div>
                    <label for="transmission" class="block text-sm font-medium text-gray-700 mb-2">Transmission</label>
                    <select
                        name="transmission"
                        id="transmission"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-primary focus:border-brand-primary @error('transmission') border-red-500 @enderror"
                        required
                    >
                        <option value="">Select transmission</option>
                        <option value="Automatic" {{ old('transmission', $car->transmission) == 'Automatic' ? 'selected' : '' }}>Automatic</option>
                        <option value="Manual" {{ old('transmission', $car->transmission) == 'Manual' ? 'selected' : '' }}>Manual</option>
                    </select>
                    @error('transmission')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Color -->
                <div>
                    <label for="color" class="block text-sm font-medium text-gray-700 mb-2">Color</label>
                    <input
                        type="text"
                        name="color"
                        id="color"
                        value="{{ old('color', $car->color) }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-primary focus:border-brand-primary @error('color') border-red-500 @enderror"
                        required
                    >
                    @error('color')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Price -->
                <div>
                    <label for="price" class="block text-sm font-medium text-gray-700 mb-2">Price (EGP)</label>
                    <input
                        type="number"
                        name="price"
                        id="price"
                        value="{{ old('price', $car->price) }}"
                        min="0"
                        step="0.01"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-primary focus:border-brand-primary @error('price') border-red-500 @enderror"
                        required
                    >
                    @error('price')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Condition -->
                <div>
                    <label for="condition" class="block text-sm font-medium text-gray-700 mb-2">Condition</label>
                    <select
                        name="condition"
                        id="condition"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-primary focus:border-brand-primary @error('condition') border-red-500 @enderror"
                        required
                    >
                        <option value="">Select condition</option>
                        <option value="new" {{ old('condition', $car->condition) == 'new' ? 'selected' : '' }}>New</option>
                        <option value="used" {{ old('condition', $car->condition) == 'used' ? 'selected' : '' }}>Used</option>
                    </select>
                    @error('condition')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status -->
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select
                        name="status"
                        id="status"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-primary focus:border-brand-primary @error('status') border-red-500 @enderror"
                        required
                    >
                        <option value="">Select status</option>
                        <option value="available" {{ old('status', $car->status) == 'available' ? 'selected' : '' }}>Available</option>
                        <option value="hot" {{ old('status', $car->status) == 'hot' ? 'selected' : '' }}>Hot</option>
                        <option value="new" {{ old('status', $car->status) == 'new' ? 'selected' : '' }}>New</option>
                        <option value="sold" {{ old('status', $car->status) == 'sold' ? 'selected' : '' }}>Sold</option>
                    </select>
                    @error('status')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <!-- Existing Images (Reorderable) -->
                <div class="md:col-span-2">
                    <div class="flex items-center justify-between mb-2">
                        <label class="block text-sm font-medium text-gray-700">Existing Images</label>
                        @if(!$car->images->isEmpty())
                            <span class="text-[11px] text-gray-500">Drag to reorder (auto-saves)</span>
                        @endif
                    </div>
                    @if($car->images->isEmpty())
                        <p class="text-sm text-gray-500">No images uploaded yet.</p>
                    @else
                        <div id="image-grid" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4" data-car-id="{{ $car->id }}">
                            @foreach($car->images as $img)
                                <div class="relative group border rounded-lg overflow-hidden bg-gray-50 cursor-move select-none" draggable="true" data-id="{{ $img->id }}">
                                    <img src="{{ asset('storage/' . $img->path) }}" class="w-full h-32 object-cover pointer-events-none" alt="Car image">
                                    <div class="absolute top-1 left-1 flex items-center space-x-1">
                                        <input type="radio" name="primary_image" value="{{ $img->id }}" {{ $img->is_primary ? 'checked' : '' }} title="Primary" class="h-4 w-4 text-brand-primary focus:ring-brand-primary border-gray-300">
                                        @if($img->is_primary)
                                            <span class="px-1.5 py-0.5 rounded text-[10px] bg-brand-primary text-white">Primary</span>
                                        @endif
                                    </div>
                                    <label class="absolute top-1 right-1 bg-white/80 backdrop-blur px-1.5 py-0.5 rounded shadow text-[11px] cursor-pointer hover:bg-red-100 text-red-700">
                                        <input type="checkbox" name="remove_images[]" value="{{ $img->id }}" class="hidden">
                                        Remove
                                    </label>
                                    <div class="absolute bottom-1 left-1 text-[10px] bg-black/40 text-white px-1.5 py-0.5 rounded opacity-0 group-hover:opacity-100 transition">Drag</div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
                <!-- Upload New Images -->
                <div class="md:col-span-2 mt-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Add More Images</label>
                    <input type="file" name="images[]" multiple accept="image/*" class="block w-full text-sm text-gray-700 border border-gray-300 rounded-lg cursor-pointer focus:outline-none focus:ring-brand-primary focus:border-brand-primary">
                    <p class="mt-2 text-xs text-gray-500">Uploading new images will append to gallery. Select a primary above before saving.</p>
                    @error('images.*')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex items-center justify-between space-x-3 mt-6">
                <form action="{{ route('admin.cars.images.regenerate', $car) }}" method="POST" onsubmit="return confirm('Queue regeneration for all images?');">
                    @csrf
                    <button type="submit" class="px-4 py-2 text-xs font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Regenerate Images
                    </button>
                </form>
                <a href="{{ route('admin.cars.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200">
                    Cancel
                </a>
                <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-brand-primary rounded-lg hover:bg-brand-primary/90 shadow-brand-glow">
                    Update Car
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function updateModels() {
    const brandSelect = document.getElementById('brand_id');
    const modelSelect = document.getElementById('car_model_id');
    const selectedOption = brandSelect.options[brandSelect.selectedIndex];

    const currentModelId = modelSelect.value;
    modelSelect.innerHTML = '<option value="">Select a model</option>';

    if (selectedOption.value) {
        const models = JSON.parse(selectedOption.getAttribute('data-models') || '[]');
        models.forEach(model => {
            const option = document.createElement('option');
            option.value = model.id;
            option.textContent = model.name;
            if (model.id == currentModelId) {
                option.selected = true;
            }
            modelSelect.appendChild(option);
        });
    }
}

// Drag & Drop Reordering Logic
document.addEventListener('DOMContentLoaded', () => {
    const grid = document.getElementById('image-grid');
    if(!grid) return;
    let dragEl = null;
    let saveTimeout = null;

    const saveIndicator = (() => {
        const el = document.createElement('div');
        el.className = 'fixed bottom-4 left-1/2 -translate-x-1/2 z-50 px-4 py-2 text-xs font-medium rounded-lg shadow bg-gray-900 text-white hidden';
        el.id = 'reorder-indicator';
        el.textContent = 'Saving order...';
        document.body.appendChild(el);
        return el;
    })();

    function showIndicator(text, success = false){
        saveIndicator.textContent = text;
        saveIndicator.classList.remove('hidden','bg-green-600','bg-red-600');
        saveIndicator.classList.add(success ? 'bg-green-600':'bg-gray-900');
        if(success){
            setTimeout(()=>saveIndicator.classList.add('hidden'), 900);
        }
    }

    grid.addEventListener('dragstart', e => {
        const target = e.target.closest('[draggable="true"]');
        if(!target) return;
        dragEl = target;
        e.dataTransfer.effectAllowed = 'move';
        e.dataTransfer.setData('text/plain', target.dataset.id);
        target.classList.add('ring-2','ring-brand-primary');
    });
    grid.addEventListener('dragend', () => {
        if(dragEl){
            dragEl.classList.remove('ring-2','ring-brand-primary');
        }
        dragEl = null;
    });
    grid.addEventListener('dragover', e => {
        e.preventDefault();
        const target = e.target.closest('[draggable="true"]');
        if(!target || target === dragEl) return;
        const rect = target.getBoundingClientRect();
        const vertical = (e.clientY - rect.top) / rect.height > 0.5;
        grid.insertBefore(dragEl, vertical ? target.nextSibling : target);
    });
    grid.addEventListener('drop', () => {
        queueSave();
    });

    function queueSave(){
        if(saveTimeout) clearTimeout(saveTimeout);
        showIndicator('Saving order...');
        saveTimeout = setTimeout(saveOrder, 400); // debounce
    }

    function saveOrder(){
        const ids = Array.from(grid.querySelectorAll('[data-id]')).map(el => el.getAttribute('data-id'));
        fetch(`{{ route('admin.cars.images.reorder', $car) }}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            },
            body: JSON.stringify({ order: ids })
        }).then(r => r.ok ? r.json() : Promise.reject(r))
          .then(()=> showIndicator('Order saved', true))
          .catch(()=> {
              showIndicator('Save failed', true);
              saveIndicator.classList.replace('bg-green-600','bg-red-600');
          });
    }
});
</script>
@endpush
@endsection

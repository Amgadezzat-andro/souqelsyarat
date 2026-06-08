@extends('layouts.admin')

@section('title', 'Edit Banner')
@section('page-title', 'Edit Banner')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-lg font-semibold text-gray-900">Edit Banner</h2>
            <p class="text-sm text-gray-500 mt-1">Update the banner details and images.</p>
        </div>
        <a href="{{ route('admin.banners.index') }}"
           class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Back
        </a>
    </div>

    <form action="{{ route('admin.banners.update', $banner) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        {{-- Banner Type --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-sm font-semibold text-gray-900 mb-4 pb-3 border-b border-gray-100">Banner Type</h3>
            <div>
                <label for="category" class="block text-sm font-medium text-gray-700 mb-1.5">Where should this banner appear? <span class="text-red-500">*</span></label>
                <select id="category" name="category" required
                        class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-primary focus:ring-brand-primary @error('category') border-red-400 @enderror">
                    @foreach(\App\Models\Banner::categories() as $value => $label)
                        <option value="{{ $value }}" {{ old('category', $banner->category) === $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                <p class="mt-1.5 text-xs text-gray-500"><strong>Homepage Slider</strong>: the large rotating banner at the top. <strong>Under Slider</strong>: the New / Used split panels right below it (add 2 banners — uses Title, Description &amp; Button as the overlay text).</p>
                @error('category') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
        </div>

        {{-- Content --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-sm font-semibold text-gray-900 mb-4 pb-3 border-b border-gray-100">Content</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-1.5">Title (English) <span class="text-red-500">*</span></label>
                    <input type="text" id="title" name="title" value="{{ old('title', $banner->title) }}" required
                           class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-primary focus:ring-brand-primary @error('title') border-red-400 @enderror">
                    @error('title') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="title_ar" class="block text-sm font-medium text-gray-700 mb-1.5">Title (Arabic)</label>
                    <input type="text" id="title_ar" name="title_ar" value="{{ old('title_ar', $banner->title_ar) }}" dir="rtl"
                           class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-primary focus:ring-brand-primary @error('title_ar') border-red-400 @enderror">
                    @error('title_ar') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1.5">Description (English)</label>
                    <textarea id="description" name="description" rows="3"
                              class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-primary focus:ring-brand-primary @error('description') border-red-400 @enderror">{{ old('description', $banner->description) }}</textarea>
                    @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="description_ar" class="block text-sm font-medium text-gray-700 mb-1.5">Description (Arabic)</label>
                    <textarea id="description_ar" name="description_ar" rows="3" dir="rtl"
                              class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-primary focus:ring-brand-primary @error('description_ar') border-red-400 @enderror">{{ old('description_ar', $banner->description_ar) }}</textarea>
                    @error('description_ar') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        {{-- Images --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-sm font-semibold text-gray-900 mb-1">Images &amp; Video</h3>
            <p class="text-xs text-gray-500 mb-4 pb-3 border-b border-gray-100">For the homepage slider you can use a video instead of an image. Leave a field empty to keep the current file.</p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="desktop_image" class="block text-sm font-medium text-gray-700 mb-1.5">Desktop Image</label>
                    @if($banner->desktop_image)
                        <img src="{{ $banner->desktop_image_url }}" alt="Current Desktop"
                             class="w-full max-w-xs h-auto rounded-lg ring-1 ring-gray-200 mb-3">
                    @endif
                    <input type="file" id="desktop_image" name="desktop_image" accept="image/*"
                           class="block w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-brand-primary/10 file:text-brand-primary hover:file:bg-brand-primary/20 cursor-pointer">
                    <p class="mt-1.5 text-xs text-gray-500">Leave empty to keep current. Recommended: 1920×600px.</p>
                    @error('desktop_image') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="mobile_image" class="block text-sm font-medium text-gray-700 mb-1.5">Mobile Image</label>
                    @if($banner->mobile_image)
                        <img src="{{ $banner->mobile_image_url }}" alt="Current Mobile"
                             class="w-24 h-auto rounded-lg ring-1 ring-gray-200 mb-3">
                    @endif
                    <input type="file" id="mobile_image" name="mobile_image" accept="image/*"
                           class="block w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-brand-primary/10 file:text-brand-primary hover:file:bg-brand-primary/20 cursor-pointer">
                    <p class="mt-1.5 text-xs text-gray-500">Leave empty to keep current. Recommended: 768×1024px.</p>
                    @error('mobile_image') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div class="md:col-span-2">
                    <label for="video" class="block text-sm font-medium text-gray-700 mb-1.5">Slider Video <span class="text-gray-400 font-normal">(optional)</span></label>
                    @if($banner->video)
                        <video src="{{ $banner->video_url }}" controls muted
                               class="w-full max-w-md h-auto rounded-lg ring-1 ring-gray-200 mb-3"></video>
                    @endif
                    <input type="file" id="video" name="video" accept="video/mp4,video/webm,video/ogg"
                           class="block w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-brand-primary/10 file:text-brand-primary hover:file:bg-brand-primary/20 cursor-pointer">
                    <p class="mt-1.5 text-xs text-gray-500">MP4 / WebM / OGG. Max 60MB. Leave empty to keep current. Plays in the homepage slider instead of an image.</p>
                    @error('video') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        {{-- Call To Action --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-sm font-semibold text-gray-900 mb-4 pb-3 border-b border-gray-100">Call To Action</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="md:col-span-2">
                    <label for="link_url" class="block text-sm font-medium text-gray-700 mb-1.5">Link URL</label>
                    <input type="text" id="link_url" name="link_url" value="{{ old('link_url', $banner->link_url) }}" placeholder="/cars/new or https://example.com"
                           class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-primary focus:ring-brand-primary @error('link_url') border-red-400 @enderror">
                    <p class="mt-1.5 text-xs text-gray-500">A full URL (https://…) or a site path starting with “/” (e.g. /cars/used).</p>
                    @error('link_url') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="button_text" class="block text-sm font-medium text-gray-700 mb-1.5">Button Text (English)</label>
                    <input type="text" id="button_text" name="button_text" value="{{ old('button_text', $banner->button_text) }}"
                           class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-primary focus:ring-brand-primary @error('button_text') border-red-400 @enderror">
                    @error('button_text') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="button_text_ar" class="block text-sm font-medium text-gray-700 mb-1.5">Button Text (Arabic)</label>
                    <input type="text" id="button_text_ar" name="button_text_ar" value="{{ old('button_text_ar', $banner->button_text_ar) }}" dir="rtl"
                           class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-primary focus:ring-brand-primary @error('button_text_ar') border-red-400 @enderror">
                    @error('button_text_ar') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        {{-- Settings --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-sm font-semibold text-gray-900 mb-4 pb-3 border-b border-gray-100">Settings</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 items-start">
                <div>
                    <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-1.5">Sort Order</label>
                    <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $banner->sort_order) }}" min="0"
                           class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-primary focus:ring-brand-primary @error('sort_order') border-red-400 @enderror">
                    <p class="mt-1.5 text-xs text-gray-500">Lower numbers appear first.</p>
                    @error('sort_order') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Visibility</label>
                    <label class="inline-flex items-center gap-2.5 px-4 py-2.5 border border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50">
                        <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $banner->is_active) ? 'checked' : '' }}
                               class="rounded border-gray-300 text-brand-primary focus:ring-brand-primary">
                        <span class="text-sm text-gray-700">Active (show on website)</span>
                    </label>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('admin.banners.index') }}" class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">Cancel</a>
            <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 text-sm font-medium text-white bg-brand-primary rounded-lg hover:bg-brand-primary/90 shadow-brand-glow transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                Update Banner
            </button>
        </div>
    </form>
</div>
@endsection

@extends('layouts.admin')

@section('title', 'Create Blog Post')
@section('page-title', 'Create New Blog Post')

@section('content')
<div class="max-w-4xl">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-6">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-blue-700">
                        <strong>Note:</strong> You can create simple paragraph-only posts without titles or images. Just fill in the content fields below. At least one content field (English or Arabic) is required.
                    </p>
                </div>
            </div>
        </div>

        <form action="{{ route('admin.blogs.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Title (English)</label>
                    <input
                        type="text"
                        name="title"
                        id="title"
                        value="{{ old('title') }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-primary focus:border-brand-primary @error('title') border-red-500 @enderror"
                        onkeyup="generateSlug()"
                    >
                    @error('title')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="title_ar" class="block text-sm font-medium text-gray-700 mb-2">Title (Arabic)</label>
                    <input
                        type="text"
                        name="title_ar"
                        id="title_ar"
                        value="{{ old('title_ar') }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-primary focus:border-brand-primary @error('title_ar') border-red-500 @enderror"
                        dir="rtl"
                    >
                    @error('title_ar')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="slug" class="block text-sm font-medium text-gray-700 mb-2">URL Slug</label>
                    <input
                        type="text"
                        name="slug"
                        id="slug"
                        value="{{ old('slug') }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-primary focus:border-brand-primary @error('slug') border-red-500 @enderror"
                        placeholder="Auto-generated from title"
                    >
                    <p class="mt-1 text-xs text-gray-500">Leave empty to auto-generate from title</p>
                    @error('slug')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="excerpt" class="block text-sm font-medium text-gray-700 mb-2">Excerpt (English)</label>
                    <textarea
                        name="excerpt"
                        id="excerpt"
                        rows="3"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-primary focus:border-brand-primary @error('excerpt') border-red-500 @enderror"
                        placeholder="Short description of the blog post">{{ old('excerpt') }}</textarea>
                    @error('excerpt')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="excerpt_ar" class="block text-sm font-medium text-gray-700 mb-2">Excerpt (Arabic)</label>
                    <textarea
                        name="excerpt_ar"
                        id="excerpt_ar"
                        rows="3"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-primary focus:border-brand-primary @error('excerpt_ar') border-red-500 @enderror"
                        placeholder="وصف قصير للمقال"
                        dir="rtl"
                    >{{ old('excerpt_ar') }}</textarea>
                    @error('excerpt_ar')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="content" class="block text-sm font-medium text-gray-700 mb-2">Content (English)</label>
                    <textarea
                        name="content"
                        id="content"
                        rows="15"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-primary focus:border-brand-primary @error('content') border-red-500 @enderror"
                        placeholder="Main content of the blog post in English">{{ old('content') }}</textarea>
                    @error('content')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="content_ar" class="block text-sm font-medium text-gray-700 mb-2">Content (Arabic)</label>
                    <textarea
                        name="content_ar"
                        id="content_ar"
                        rows="15"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-primary focus:border-brand-primary @error('content_ar') border-red-500 @enderror"
                        placeholder="المحتوى الرئيسي للمقال باللغة العربية"
                        dir="rtl"
                    >{{ old('content_ar') }}</textarea>
                    @error('content_ar')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="featured_image" class="block text-sm font-medium text-gray-700 mb-2">Featured Image <span class="text-gray-400">(Optional)</span></label>
                    <input
                        type="file"
                        name="featured_image"
                        id="featured_image"
                        accept="image/*"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-primary focus:border-brand-primary @error('featured_image') border-red-500 @enderror"
                        onchange="previewImage(this, 'featured_preview')"
                    >
                    <p class="mt-1 text-xs text-gray-500">Recommended: 1200x630px</p>
                    <div id="featured_preview" class="mt-2 hidden">
                        <img src="" alt="Preview" class="max-w-xs rounded-lg border border-gray-300">
                    </div>
                    @error('featured_image')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status <span class="text-red-500">*</span></label>
                    <select
                        name="status"
                        id="status"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-primary focus:border-brand-primary @error('status') border-red-500 @enderror"
                        required
                    >
                        <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="published" {{ old('status') === 'published' ? 'selected' : '' }}>Published</option>
                    </select>
                    @error('status')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="published_at" class="block text-sm font-medium text-gray-700 mb-2">Published Date</label>
                    <input
                        type="datetime-local"
                        name="published_at"
                        id="published_at"
                        value="{{ old('published_at') }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-primary focus:border-brand-primary @error('published_at') border-red-500 @enderror"
                    >
                    <p class="mt-1 text-xs text-gray-500">Leave empty to publish immediately when status is published</p>
                    @error('published_at')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- SEO Section -->
            <div class="border-t border-gray-200 pt-6 mb-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">SEO Settings</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label for="meta_title" class="block text-sm font-medium text-gray-700 mb-2">Meta Title</label>
                        <input
                            type="text"
                            name="meta_title"
                            id="meta_title"
                            value="{{ old('meta_title') }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-primary focus:border-brand-primary @error('meta_title') border-red-500 @enderror"
                            maxlength="255"
                        >
                        <p class="mt-1 text-xs text-gray-500">Leave empty to use post title</p>
                        @error('meta_title')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="meta_description" class="block text-sm font-medium text-gray-700 mb-2">Meta Description</label>
                        <textarea
                            name="meta_description"
                            id="meta_description"
                            rows="3"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-primary focus:border-brand-primary @error('meta_description') border-red-500 @enderror"
                            maxlength="500"
                        >{{ old('meta_description') }}</textarea>
                        <p class="mt-1 text-xs text-gray-500">Recommended: 150-160 characters</p>
                        @error('meta_description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="meta_keywords" class="block text-sm font-medium text-gray-700 mb-2">Meta Keywords</label>
                        <input
                            type="text"
                            name="meta_keywords"
                            id="meta_keywords"
                            value="{{ old('meta_keywords') }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-primary focus:border-brand-primary @error('meta_keywords') border-red-500 @enderror"
                            placeholder="keyword1, keyword2, keyword3"
                        >
                        @error('meta_keywords')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="meta_image" class="block text-sm font-medium text-gray-700 mb-2">Meta Image (OG/Twitter)</label>
                        <input
                            type="file"
                            name="meta_image"
                            id="meta_image"
                            accept="image/*"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-primary focus:border-brand-primary @error('meta_image') border-red-500 @enderror"
                            onchange="previewImage(this, 'meta_preview')"
                        >
                        <p class="mt-1 text-xs text-gray-500">Recommended: 1200x630px</p>
                        <div id="meta_preview" class="mt-2 hidden">
                            <img src="" alt="Preview" class="max-w-xs rounded-lg border border-gray-300">
                        </div>
                        @error('meta_image')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end space-x-3 border-t border-gray-200 pt-6">
                <a href="{{ route('admin.blogs.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200">
                    Cancel
                </a>
                <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-brand-primary rounded-lg hover:bg-brand-primary/90 shadow-brand-glow">
                    Create Blog Post
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function generateSlug() {
    const title = document.getElementById('title').value;
    const slugField = document.getElementById('slug');
    
    if (slugField.value === '' || slugField.dataset.autoGenerated === 'true') {
        const slug = title
            .toLowerCase()
            .replace(/[^\w\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-')
            .trim();
        slugField.value = slug;
        slugField.dataset.autoGenerated = 'true';
    }
}

document.getElementById('slug').addEventListener('input', function() {
    this.dataset.autoGenerated = 'false';
});

function previewImage(input, previewId) {
    const preview = document.getElementById(previewId);
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.querySelector('img').src = e.target.result;
            preview.classList.remove('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    } else {
        preview.classList.add('hidden');
    }
}
</script>
@endsection


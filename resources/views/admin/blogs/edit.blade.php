@extends('layouts.admin')

@section('title', 'Edit Blog Post')
@section('page-title', 'Edit Blog Post')

@section('content')
<div class="max-w-4xl">
    <div class="bg-white rounded-lg shadow p-6">
        <!-- Information Note -->
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
            <p class="text-sm text-blue-700">
                <strong>Note:</strong> Titles and images are optional. You can create paragraph-only blog posts. At least one content field (English or Arabic) is required.
            </p>
        </div>

        <form action="{{ route('admin.blogs.update', $blog) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- English Title -->
                <div class="md:col-span-1">
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Title (English)</label>
                    <input
                        type="text"
                        name="title"
                        id="title"
                        value="{{ old('title', $blog->title) }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-primary focus:border-brand-primary @error('title') border-red-500 @enderror"
                        placeholder="Optional English title"
                    >
                    @error('title')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Arabic Title -->
                <div class="md:col-span-1">
                    <label for="title_ar" class="block text-sm font-medium text-gray-700 mb-2">Title (Arabic)</label>
                    <input
                        type="text"
                        name="title_ar"
                        id="title_ar"
                        value="{{ old('title_ar', $blog->title_ar) }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-primary focus:border-brand-primary @error('title_ar') border-red-500 @enderror"
                        placeholder="عنوان اختياري بالعربية"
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
                        value="{{ old('slug', $blog->slug) }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-primary focus:border-brand-primary @error('slug') border-red-500 @enderror"
                    >
                    <p class="mt-1 text-xs text-gray-500">Leave empty to auto-generate from title</p>
                    @error('slug')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- English Excerpt -->
                <div class="md:col-span-1">
                    <label for="excerpt" class="block text-sm font-medium text-gray-700 mb-2">Excerpt (English)</label>
                    <textarea
                        name="excerpt"
                        id="excerpt"
                        rows="3"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-primary focus:border-brand-primary @error('excerpt') border-red-500 @enderror"
                        placeholder="Optional English excerpt"
                    >{{ old('excerpt', $blog->excerpt) }}</textarea>
                    @error('excerpt')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Arabic Excerpt -->
                <div class="md:col-span-1">
                    <label for="excerpt_ar" class="block text-sm font-medium text-gray-700 mb-2">Excerpt (Arabic)</label>
                    <textarea
                        name="excerpt_ar"
                        id="excerpt_ar"
                        rows="3"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-primary focus:border-brand-primary @error('excerpt_ar') border-red-500 @enderror"
                        placeholder="ملخص اختياري بالعربية"
                        dir="rtl"
                    >{{ old('excerpt_ar', $blog->excerpt_ar) }}</textarea>
                    @error('excerpt_ar')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- English Content -->
                <div class="md:col-span-1">
                    <label for="content" class="block text-sm font-medium text-gray-700 mb-2">Content (English)</label>
                    <textarea
                        name="content"
                        id="content"
                        rows="15"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-primary focus:border-brand-primary @error('content') border-red-500 @enderror"
                        placeholder="English content - at least one content field required"
                    >{{ old('content', $blog->content) }}</textarea>
                    <p class="mt-1 text-xs text-gray-500">Full blog post content (HTML supported)</p>
                    @error('content')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Arabic Content -->
                <div class="md:col-span-1">
                    <label for="content_ar" class="block text-sm font-medium text-gray-700 mb-2">Content (Arabic)</label>
                    <textarea
                        name="content_ar"
                        id="content_ar"
                        rows="15"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-primary focus:border-brand-primary @error('content_ar') border-red-500 @enderror"
                        placeholder="المحتوى بالعربية - يجب ملء حقل محتوى واحد على الأقل"
                        dir="rtl"
                    >{{ old('content_ar', $blog->content_ar) }}</textarea>
                    <p class="mt-1 text-xs text-gray-500">محتوى المقال كاملاً (يدعم HTML)</p>
                    @error('content_ar')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Featured Image (Optional) -->
                <div class="md:col-span-2">
                    <label for="featured_image" class="block text-sm font-medium text-gray-700 mb-2">Featured Image (Optional)</label>
                    @if($blog->featured_image)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $blog->featured_image) }}" alt="Current featured image" class="max-w-xs rounded-lg border border-gray-300 mb-2">
                            <p class="text-xs text-gray-500">Current image</p>
                        </div>
                    @endif
                    <input
                        type="file"
                        name="featured_image"
                        id="featured_image"
                        accept="image/*"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-primary focus:border-brand-primary @error('featured_image') border-red-500 @enderror"
                        onchange="previewImage(this, 'featured_preview')"
                    >
                    <p class="mt-1 text-xs text-gray-500">Leave empty to keep current image. Recommended: 1200x630px</p>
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
                        <option value="draft" {{ old('status', $blog->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="published" {{ old('status', $blog->status) === 'published' ? 'selected' : '' }}>Published</option>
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
                        value="{{ old('published_at', $blog->published_at ? $blog->published_at->format('Y-m-d\TH:i') : '') }}"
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
                            value="{{ old('meta_title', $blog->meta_title) }}"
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
                        >{{ old('meta_description', $blog->meta_description) }}</textarea>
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
                            value="{{ old('meta_keywords', $blog->meta_keywords) }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-primary focus:border-brand-primary @error('meta_keywords') border-red-500 @enderror"
                            placeholder="keyword1, keyword2, keyword3"
                        >
                        @error('meta_keywords')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="meta_image" class="block text-sm font-medium text-gray-700 mb-2">Meta Image (OG/Twitter)</label>
                        @if($blog->meta_image)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $blog->meta_image) }}" alt="Current meta image" class="max-w-xs rounded-lg border border-gray-300 mb-2">
                                <p class="text-xs text-gray-500">Current image</p>
                            </div>
                        @endif
                        <input
                            type="file"
                            name="meta_image"
                            id="meta_image"
                            accept="image/*"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-primary focus:border-brand-primary @error('meta_image') border-red-500 @enderror"
                            onchange="previewImage(this, 'meta_preview')"
                        >
                        <p class="mt-1 text-xs text-gray-500">Leave empty to keep current image. Recommended: 1200x630px</p>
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
                    Update Blog Post
                </button>
            </div>
        </form>
    </div>
</div>

<script>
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


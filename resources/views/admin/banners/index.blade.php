@extends('layouts.admin')

@section('title', 'Banners Management')
@section('page-title', 'Banners')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <h2 class="text-lg font-semibold text-gray-900">Hero Banners</h2>
        <p class="text-sm text-gray-500 mt-1">Manage the sliding banners shown on the homepage. Drag to reorder.</p>
    </div>
    <a href="{{ route('admin.banners.create') }}"
       class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-medium text-white bg-brand-primary rounded-lg hover:bg-brand-primary/90 shadow-brand-glow transition">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        Add New Banner
    </a>
</div>

@if($banners->count() > 0)
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Preview</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Title</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Type</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Order</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Created</th>
                        <th class="px-6 py-3.5 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody id="sortable-banners" class="bg-white divide-y divide-gray-100">
                    @foreach($banners as $banner)
                        <tr data-id="{{ $banner->id }}" class="hover:bg-gray-50/60 transition">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    @if($banner->video)
                                        <div class="text-center">
                                            <video src="{{ $banner->video_url }}" muted preload="metadata"
                                                   class="w-20 h-12 object-cover rounded-md ring-1 ring-gray-200 bg-gray-900"></video>
                                            <span class="block text-[10px] text-gray-400 mt-1">Video</span>
                                        </div>
                                    @endif
                                    @if($banner->desktop_image)
                                        <div class="text-center">
                                            <img src="{{ $banner->desktop_image_url }}" alt="Desktop"
                                                 class="w-20 h-12 object-cover rounded-md ring-1 ring-gray-200">
                                            <span class="block text-[10px] text-gray-400 mt-1">Desktop</span>
                                        </div>
                                    @endif
                                    @if($banner->mobile_image)
                                        <div class="text-center">
                                            <img src="{{ $banner->mobile_image_url }}" alt="Mobile"
                                                 class="w-9 h-12 object-cover rounded-md ring-1 ring-gray-200">
                                            <span class="block text-[10px] text-gray-400 mt-1">Mobile</span>
                                        </div>
                                    @endif
                                    @unless($banner->video || $banner->desktop_image || $banner->mobile_image)
                                        <div class="w-20 h-12 flex items-center justify-center rounded-md ring-1 ring-gray-200 bg-gray-50 text-gray-300">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                        </div>
                                    @endunless
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-semibold text-gray-900">{{ $banner->title }}</div>
                                @if($banner->title_ar)
                                    <div class="text-sm text-gray-500" dir="rtl">{{ $banner->title_ar }}</div>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 text-xs font-medium rounded-full
                                    {{ $banner->category === \App\Models\Banner::CATEGORY_SLIDER ? 'bg-blue-100 text-blue-700' : 'bg-purple-100 text-purple-700' }}">
                                    {{ $banner->category_label }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <button class="toggle-status inline-flex items-center px-3 py-1 text-xs font-medium rounded-full transition
                                    {{ $banner->is_active ? 'bg-green-100 text-green-700 hover:bg-green-200' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}"
                                        data-id="{{ $banner->id }}" data-status="{{ $banner->is_active ? '1' : '0' }}">
                                    <span class="w-1.5 h-1.5 rounded-full mr-1.5 {{ $banner->is_active ? 'bg-green-500' : 'bg-gray-400' }}"></span>
                                    {{ $banner->is_active ? 'Active' : 'Inactive' }}
                                </button>
                            </td>
                            <td class="px-6 py-4">
                                <span class="sort-handle inline-flex items-center gap-1.5 text-sm text-gray-500 cursor-move select-none" title="Drag to reorder">
                                    <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M7 4a1 1 0 11-2 0 1 1 0 012 0zM7 10a1 1 0 11-2 0 1 1 0 012 0zM7 16a1 1 0 11-2 0 1 1 0 012 0zM15 4a1 1 0 11-2 0 1 1 0 012 0zM15 10a1 1 0 11-2 0 1 1 0 012 0zM15 16a1 1 0 11-2 0 1 1 0 012 0z" />
                                    </svg>
                                    {{ $banner->sort_order }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500 whitespace-nowrap">{{ $banner->created_at->format('M d, Y') }}</td>
                            <td class="px-6 py-4 text-right text-sm font-medium whitespace-nowrap">
                                <a href="{{ route('admin.banners.show', $banner) }}" class="text-gray-600 hover:text-gray-900 mr-3">View</a>
                                <a href="{{ route('admin.banners.edit', $banner) }}" class="text-brand-primary hover:underline mr-3">Edit</a>
                                <form action="{{ route('admin.banners.destroy', $banner) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Are you sure you want to delete this banner? This action cannot be undone.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@else
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 py-16 text-center">
        <div class="mx-auto w-16 h-16 flex items-center justify-center rounded-full bg-brand-primary/10 mb-4">
            <svg class="w-8 h-8 text-brand-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
        </div>
        <h3 class="text-base font-semibold text-gray-900">No banners yet</h3>
        <p class="text-sm text-gray-500 mt-1 mb-5">Create your first banner to showcase on the homepage.</p>
        <a href="{{ route('admin.banners.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-medium text-white bg-brand-primary rounded-lg hover:bg-brand-primary/90 shadow-brand-glow transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Add New Banner
        </a>
    </div>
@endif
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    // Drag-to-reorder
    const list = document.getElementById('sortable-banners');
    if (list) {
        Sortable.create(list, {
            handle: '.sort-handle',
            animation: 150,
            ghostClass: 'bg-brand-primary/5',
            onEnd: function() {
                const banners = [];
                document.querySelectorAll('#sortable-banners tr').forEach((row, index) => {
                    banners.push({ id: row.dataset.id, sort_order: index });
                });
                fetch('{{ route("admin.banners.reorder") }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
                    body: JSON.stringify({ banners: banners })
                });
            }
        });
    }

    // Toggle active status
    document.querySelectorAll('.toggle-status').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.dataset.id;
            fetch(`/admin/banners/${id}/toggle-status`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf }
            })
            .then(r => r.json())
            .then(data => {
                if (!data.success) return;
                const active = data.is_active;
                this.dataset.status = active ? '1' : '0';
                this.className = 'toggle-status inline-flex items-center px-3 py-1 text-xs font-medium rounded-full transition ' +
                    (active ? 'bg-green-100 text-green-700 hover:bg-green-200' : 'bg-gray-100 text-gray-600 hover:bg-gray-200');
                this.innerHTML = '<span class="w-1.5 h-1.5 rounded-full mr-1.5 ' +
                    (active ? 'bg-green-500' : 'bg-gray-400') + '"></span>' + (active ? 'Active' : 'Inactive');
            });
        });
    });
});
</script>
@endpush

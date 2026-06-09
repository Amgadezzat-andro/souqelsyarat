@php $selected = $selected ?? []; @endphp
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
    <div class="flex items-center justify-between mb-4 pb-3 border-b border-gray-100">
        <h3 class="text-sm font-semibold text-gray-900">Permissions</h3>
        <label class="inline-flex items-center gap-2 text-xs text-gray-500 cursor-pointer">
            <input type="checkbox" id="toggle-all-perms" class="rounded border-gray-300 text-brand-primary focus:ring-brand-primary">
            Select all
        </label>
    </div>
    <p class="text-xs text-gray-500 mb-4"><strong>View</strong> = read-only access to that section. <strong>Manage</strong> = create, edit and delete.</p>
    <div class="divide-y divide-gray-50">
        @foreach($catalog as $section => $meta)
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 py-3">
                <span class="text-sm font-medium text-gray-700">{{ $meta['label'] }}</span>
                <div class="flex items-center gap-5">
                    @foreach($meta['actions'] as $action)
                        @php $key = $section . '.' . $action; @endphp
                        <label class="inline-flex items-center gap-2 text-sm text-gray-600 cursor-pointer min-w-[80px]">
                            <input type="checkbox" name="permissions[]" value="{{ $key }}"
                                   {{ in_array($key, old('permissions', $selected), true) ? 'checked' : '' }}
                                   class="perm-checkbox rounded border-gray-300 text-brand-primary focus:ring-brand-primary">
                            {{ $actionLabels[$action] ?? ucfirst($action) }}
                        </label>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const all = document.getElementById('toggle-all-perms');
    const boxes = Array.from(document.querySelectorAll('.perm-checkbox'));
    if (!all) return;
    const sync = () => { all.checked = boxes.length > 0 && boxes.every(b => b.checked); };
    all.addEventListener('change', () => { boxes.forEach(b => b.checked = all.checked); });
    boxes.forEach(b => b.addEventListener('change', sync));
    sync();
});
</script>
@endpush

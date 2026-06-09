<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Support\ActivityLogger;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class BlogController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:blogs.view', only: ['index', 'show']),
            new Middleware('permission:blogs.manage', only: ['create', 'store', 'edit', 'update', 'destroy']),
        ];
    }

    public function index(Request $request)
    {
        $query = Blog::query();

        // Filter by status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        $blogs = $query->orderBy('created_at', 'desc')->paginate(20);
        return view('admin.blogs.index', compact('blogs'));
    }

    public function create()
    {
        return view('admin.blogs.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'title_ar' => 'nullable|string|max:255',
            'slug' => 'nullable|string|max:255|unique:blogs,slug',
            'excerpt' => 'nullable|string|max:1000',
            'excerpt_ar' => 'nullable|string|max:1000',
            'content' => 'nullable|string',
            'content_ar' => 'nullable|string',
            'featured_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:255',
            'meta_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'status' => 'required|in:draft,published',
            'published_at' => 'nullable|date',
        ]);

        // Validate that at least one content field is provided
        if (empty($validated['content']) && empty($validated['content_ar'])) {
            return back()->withErrors(['content' => 'At least one content field (English or Arabic) must be provided.']);
        }

        // Generate slug if not provided
        if (empty($validated['slug'])) {
            $title = $validated['title'] ?? $validated['title_ar'] ?? 'blog-post';
            $validated['slug'] = Str::slug($title);
            
            // Ensure slug is unique
            $count = Blog::where('slug', $validated['slug'])->count();
            if ($count > 0) {
                $validated['slug'] = $validated['slug'] . '-' . ($count + 1);
            }
        }

        // Handle featured image upload
        if ($request->hasFile('featured_image')) {
            $validated['featured_image'] = $request->file('featured_image')->store('blogs/featured', 'public');
        }

        // Handle meta image upload
        if ($request->hasFile('meta_image')) {
            $validated['meta_image'] = $request->file('meta_image')->store('blogs/meta', 'public');
        }

        // Set published_at if status is published and date is not provided
        if ($validated['status'] === 'published' && empty($validated['published_at'])) {
            $validated['published_at'] = now();
        }

        $blog = Blog::create($validated);
        ActivityLogger::log('blog.created', $blog, ['attributes' => $blog->toArray()]);

        return redirect()->route('admin.blogs.index')
            ->with('success', 'Blog post created successfully.');
    }

    public function show(Blog $blog)
    {
        return view('admin.blogs.show', compact('blog'));
    }

    public function edit(Blog $blog)
    {
        return view('admin.blogs.edit', compact('blog'));
    }

    public function update(Request $request, Blog $blog)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'title_ar' => 'nullable|string|max:255',
            'slug' => 'nullable|string|max:255|unique:blogs,slug,' . $blog->id,
            'excerpt' => 'nullable|string|max:1000',
            'excerpt_ar' => 'nullable|string|max:1000',
            'content' => 'nullable|string',
            'content_ar' => 'nullable|string',
            'featured_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:255',
            'meta_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'status' => 'required|in:draft,published',
            'published_at' => 'nullable|date',
        ]);

        // Validate that at least one content field is provided
        if (empty($validated['content']) && empty($validated['content_ar'])) {
            return back()->withErrors(['content' => 'At least one content field (English or Arabic) must be provided.']);
        }

        // Generate slug if not provided
        if (empty($validated['slug'])) {
            $title = $validated['title'] ?? $validated['title_ar'] ?? $blog->title ?? $blog->title_ar ?? 'blog-post';
            $validated['slug'] = Str::slug($title);
            
            // Ensure slug is unique (excluding current blog)
            $count = Blog::where('slug', $validated['slug'])->where('id', '!=', $blog->id)->count();
            if ($count > 0) {
                $validated['slug'] = $validated['slug'] . '-' . ($count + 1);
            }
        }

        // Handle featured image upload
        if ($request->hasFile('featured_image')) {
            // Delete old image if exists
            if ($blog->featured_image) {
                Storage::disk('public')->delete($blog->featured_image);
            }
            $validated['featured_image'] = $request->file('featured_image')->store('blogs/featured', 'public');
        }

        // Handle meta image upload
        if ($request->hasFile('meta_image')) {
            // Delete old image if exists
            if ($blog->meta_image) {
                Storage::disk('public')->delete($blog->meta_image);
            }
            $validated['meta_image'] = $request->file('meta_image')->store('blogs/meta', 'public');
        }

        // Set published_at if status is published and date is not provided
        if ($validated['status'] === 'published') {
            if (empty($validated['published_at'])) {
                $validated['published_at'] = $blog->published_at ?: now();
            }
        } elseif ($validated['status'] === 'draft' && empty($validated['published_at'])) {
            // Keep existing published_at for draft, don't reset it
            $validated['published_at'] = $blog->published_at;
        }

        $before = $blog->only(['title', 'slug', 'status', 'published_at']);
        $blog->update($validated);
        ActivityLogger::log('blog.updated', $blog, ['before' => $before, 'after' => $blog->only(['title', 'slug', 'status', 'published_at'])]);

        return redirect()->route('admin.blogs.index')
            ->with('success', 'Blog post updated successfully.');
    }

    public function destroy(Blog $blog)
    {
        // Delete images if they exist
        if ($blog->featured_image) {
            Storage::disk('public')->delete($blog->featured_image);
        }
        if ($blog->meta_image) {
            Storage::disk('public')->delete($blog->meta_image);
        }

        $snapshot = $blog->toArray();
        $blog->delete();
        ActivityLogger::log('blog.deleted', null, ['attributes' => $snapshot], $snapshot['title'] ?? null);

        return redirect()->route('admin.blogs.index')
            ->with('success', 'Blog post deleted successfully.');
    }
}

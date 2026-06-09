<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use App\Support\ActivityLogger;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class BannerController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:banners.view', only: ['index', 'show']),
            new Middleware('permission:banners.manage', only: ['create', 'store', 'edit', 'update', 'destroy', 'toggleStatus', 'reorder']),
        ];
    }

    public function index()
    {
        $banners = Banner::orderBy('category')->ordered()->get();
        return view('admin.banners.index', compact('banners'));
    }

    public function create()
    {
        return view('admin.banners.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'title_ar' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:1000',
            'description_ar' => 'nullable|string|max:1000',
            'category' => ['required', Rule::in(array_keys(Banner::categories()))],
            'desktop_image' => 'required_without:video|nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'mobile_image' => 'required_without:video|nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'video' => 'nullable|mimetypes:video/mp4,video/webm,video/ogg|max:61440',
            'link_url' => ['nullable', 'string', 'max:255', 'regex:/^(https?:\/\/|\/)/'],
            'button_text' => 'nullable|string|max:100',
            'button_text_ar' => 'nullable|string|max:100',
            'is_active' => 'boolean',
            'sort_order' => 'integer|min:0'
        ]);

        $data = $request->all();
        
        // Handle desktop image upload
        if ($request->hasFile('desktop_image')) {
            $desktopFile = $request->file('desktop_image');
            $desktopFileName = 'banner-' . time() . '-desktop.' . $desktopFile->getClientOriginalExtension();
            $desktopFile->move(public_path('images/banners/desktop'), $desktopFileName);
            $data['desktop_image'] = $desktopFileName;
        }

        // Handle mobile image upload
        if ($request->hasFile('mobile_image')) {
            $mobileFile = $request->file('mobile_image');
            $mobileFileName = 'banner-' . time() . '-mobile.' . $mobileFile->getClientOriginalExtension();
            $mobileFile->move(public_path('images/banners/mobile'), $mobileFileName);
            $data['mobile_image'] = $mobileFileName;
        }

        // Handle video upload
        if ($request->hasFile('video')) {
            $videoFile = $request->file('video');
            $videoFileName = 'banner-' . time() . '-video.' . $videoFile->getClientOriginalExtension();
            $videoFile->move(public_path('images/banners/videos'), $videoFileName);
            $data['video'] = $videoFileName;
        }

        $banner = Banner::create($data);

        // Log activity
        ActivityLogger::log('banner.created', $banner, [
            'title' => $banner->title,
            'is_active' => $banner->is_active
        ]);

        return redirect()->route('admin.banners.index')
            ->with('success', 'Banner created successfully.');
    }

    public function show(Banner $banner)
    {
        return view('admin.banners.show', compact('banner'));
    }

    public function edit(Banner $banner)
    {
        return view('admin.banners.edit', compact('banner'));
    }

    public function update(Request $request, Banner $banner)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'title_ar' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:1000',
            'description_ar' => 'nullable|string|max:1000',
            'category' => ['required', Rule::in(array_keys(Banner::categories()))],
            'desktop_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'mobile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'video' => 'nullable|mimetypes:video/mp4,video/webm,video/ogg|max:61440',
            'link_url' => ['nullable', 'string', 'max:255', 'regex:/^(https?:\/\/|\/)/'],
            'button_text' => 'nullable|string|max:100',
            'button_text_ar' => 'nullable|string|max:100',
            'is_active' => 'boolean',
            'sort_order' => 'integer|min:0'
        ]);

        $data = $request->all();
        
        // Handle desktop image upload
        if ($request->hasFile('desktop_image')) {
            // Delete old desktop image
            if ($banner->desktop_image && file_exists(public_path('images/banners/desktop/' . $banner->desktop_image))) {
                unlink(public_path('images/banners/desktop/' . $banner->desktop_image));
            }
            
            $desktopFile = $request->file('desktop_image');
            $desktopFileName = 'banner-' . time() . '-desktop.' . $desktopFile->getClientOriginalExtension();
            $desktopFile->move(public_path('images/banners/desktop'), $desktopFileName);
            $data['desktop_image'] = $desktopFileName;
        }

        // Handle mobile image upload
        if ($request->hasFile('mobile_image')) {
            // Delete old mobile image
            if ($banner->mobile_image && file_exists(public_path('images/banners/mobile/' . $banner->mobile_image))) {
                unlink(public_path('images/banners/mobile/' . $banner->mobile_image));
            }
            
            $mobileFile = $request->file('mobile_image');
            $mobileFileName = 'banner-' . time() . '-mobile.' . $mobileFile->getClientOriginalExtension();
            $mobileFile->move(public_path('images/banners/mobile'), $mobileFileName);
            $data['mobile_image'] = $mobileFileName;
        }

        // Handle video upload
        if ($request->hasFile('video')) {
            // Delete old video
            if ($banner->video && file_exists(public_path('images/banners/videos/' . $banner->video))) {
                unlink(public_path('images/banners/videos/' . $banner->video));
            }

            $videoFile = $request->file('video');
            $videoFileName = 'banner-' . time() . '-video.' . $videoFile->getClientOriginalExtension();
            $videoFile->move(public_path('images/banners/videos'), $videoFileName);
            $data['video'] = $videoFileName;
        }

        $banner->update($data);

        // Log activity
        ActivityLogger::log('banner.updated', $banner, [
            'title' => $banner->title,
            'is_active' => $banner->is_active
        ]);

        return redirect()->route('admin.banners.index')
            ->with('success', 'Banner updated successfully.');
    }

    public function destroy(Banner $banner)
    {
        // Delete images
        if ($banner->desktop_image && file_exists(public_path('images/banners/desktop/' . $banner->desktop_image))) {
            unlink(public_path('images/banners/desktop/' . $banner->desktop_image));
        }
        
        if ($banner->mobile_image && file_exists(public_path('images/banners/mobile/' . $banner->mobile_image))) {
            unlink(public_path('images/banners/mobile/' . $banner->mobile_image));
        }

        if ($banner->video && file_exists(public_path('images/banners/videos/' . $banner->video))) {
            unlink(public_path('images/banners/videos/' . $banner->video));
        }

        // Log activity
        ActivityLogger::log('banner.deleted', null, ['attributes' => $banner->toArray()], $banner->title);

        $banner->delete();

        return redirect()->route('admin.banners.index')
            ->with('success', 'Banner deleted successfully.');
    }

    public function toggleStatus(Banner $banner)
    {
        $banner->update(['is_active' => !$banner->is_active]);

        // Log activity
        ActivityLogger::log('banner.updated', $banner, [
            'title' => $banner->title,
            'is_active' => $banner->is_active
        ]);

        return response()->json([
            'success' => true,
            'is_active' => $banner->is_active
        ]);
    }

    public function reorder(Request $request)
    {
        $request->validate([
            'banners' => 'required|array',
            'banners.*.id' => 'required|exists:banners,id',
            'banners.*.sort_order' => 'required|integer|min:0'
        ]);

        foreach ($request->banners as $bannerData) {
            Banner::where('id', $bannerData['id'])
                ->update(['sort_order' => $bannerData['sort_order']]);
        }

        // Log activity
        ActivityLogger::log('banner.reordered', null, [
            'count' => count($request->banners)
        ]);

        return response()->json(['success' => true]);
    }
}
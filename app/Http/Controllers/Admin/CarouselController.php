<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CarouselSlide;
use App\Services\CarouselImageProcessor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CarouselController extends Controller
{
    protected CarouselImageProcessor $imageProcessor;

    public function __construct(CarouselImageProcessor $imageProcessor)
    {
        $this->imageProcessor = $imageProcessor;
    }

    /**
     * Display a listing of banners.
     */
    /**
     * Display a listing of banners.
     */
    public function index()
    {
        $banners = CarouselSlide::orderBy('order')->orderBy('id')->get();

        return view('admin.carousel.index', compact('banners'));
    }

    /**
     * Show the form for creating a new banner.
     */
    public function create()
    {
        $nextOrder = (int) CarouselSlide::max('order') + 1;
        if ($nextOrder < 1) {
            $nextOrder = 1;
        }

        return view('admin.carousel.create', compact('nextOrder'));
    }

    /**
     * Store a newly created banner in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'        => 'required|string|max:255',
            'image'        => 'required|image|mimes:jpg,jpeg,png,webp|max:10240',
            'mobile_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'order'        => 'nullable|integer|min:1',
            'cta_url'      => 'nullable|url|max:500',
            'is_active'    => 'nullable|boolean',
        ]);

        try {
            $imageName = 'carousel-slide-' . time() . '-' . Str::random(6);
            $this->imageProcessor->process($request->file('image'), $imageName);

            $mobileImageName = null;
            if ($request->hasFile('mobile_image')) {
                $mobileImageName = 'carousel-slide-mobile-' . time() . '-' . Str::random(6);
                $this->imageProcessor->process($request->file('mobile_image'), $mobileImageName);
            }

            $order = $request->filled('order') 
                ? (int) $request->input('order') 
                : (int) CarouselSlide::max('order') + 1;

            $slide = CarouselSlide::create([
                'page_key'           => 'home',
                'title'              => $request->input('title'),
                'subtitle'           => '',
                'eyebrow'            => '',
                'cta_text'           => '',
                'cta_url'            => $request->input('cta_url'),
                'secondary_cta_text' => '',
                'secondary_cta_url'  => null,
                'image_name'         => $imageName,
                'mobile_image_name'  => $mobileImageName,
                'order'              => $order,
                'is_active'          => $request->has('is_active') ? (bool) $request->input('is_active') : true,
                'created_by'         => Auth::id(),
            ]);

            return redirect()->route('admin.banners.index')
                ->with('success', "Banner '{$slide->title}' added successfully!");
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->withErrors(['image' => 'Image upload failed: ' . $e->getMessage()]);
        }
    }

    /**
     * Show the form for editing the specified banner.
     */
    public function edit(CarouselSlide $slide)
    {
        return view('admin.carousel.edit', compact('slide'));
    }

    /**
     * Update the specified banner in storage.
     */
    public function update(Request $request, CarouselSlide $slide)
    {
        $request->validate([
            'title'        => 'required|string|max:255',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'mobile_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'order'        => 'nullable|integer|min:1',
            'cta_url'      => 'nullable|url|max:500',
            'is_active'    => 'nullable|boolean',
        ]);

        try {
            $imageName = $slide->image_name;
            if ($request->hasFile('image')) {
                // Delete old desktop image files
                $this->imageProcessor->deleteImages($slide->image_name);

                $imageName = 'carousel-slide-' . time() . '-' . Str::random(6);
                $this->imageProcessor->process($request->file('image'), $imageName);
            }

            $mobileImageName = $slide->mobile_image_name;
            if ($request->hasFile('mobile_image')) {
                // Delete old mobile image files if set
                if (!empty($slide->mobile_image_name)) {
                    $this->imageProcessor->deleteImages($slide->mobile_image_name);
                }

                $mobileImageName = 'carousel-slide-mobile-' . time() . '-' . Str::random(6);
                $this->imageProcessor->process($request->file('mobile_image'), $mobileImageName);
            }

            $order = $request->filled('order') ? (int) $request->input('order') : $slide->order;

            $slide->update([
                'title'             => $request->input('title'),
                'cta_url'           => $request->input('cta_url'),
                'image_name'        => $imageName,
                'mobile_image_name' => $mobileImageName,
                'order'             => $order,
                'is_active'         => $request->has('is_active') ? (bool) $request->input('is_active') : false,
                'updated_by'        => Auth::id(),
            ]);

            return redirect()->route('admin.banners.index')
                ->with('success', "Banner '{$slide->title}' updated successfully!");
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->withErrors(['image' => 'Banner update failed: ' . $e->getMessage()]);
        }
    }

    /**
     * Remove the specified banner from storage.
     */
    public function destroy(CarouselSlide $slide)
    {
        try {
            // Delete image files
            $this->imageProcessor->deleteImages($slide->image_name);
            if (!empty($slide->mobile_image_name)) {
                $this->imageProcessor->deleteImages($slide->mobile_image_name);
            }

            $title = $slide->title;
            $slide->delete();

            return redirect()->route('admin.banners.index')
                ->with('success', "Banner '{$title}' deleted successfully!");
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to delete banner: ' . $e->getMessage()]);
        }
    }

    /**
     * Reorder banners via AJAX.
     */
    public function reorder(Request $request)
    {
        $validated = $request->validate([
            'slides' => 'required|array',
            'slides.*.id' => 'required|integer|exists:carousel_slides,id',
            'slides.*.order' => 'required|integer|min:0',
        ]);

        try {
            foreach ($validated['slides'] as $slideData) {
                CarouselSlide::where('id', $slideData['id'])
                    ->update(['order' => $slideData['order']]);
            }

            return response()->json(['success' => true, 'message' => 'Carousel reordered successfully!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Brand;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\Size;
use App\Models\Color;
use App\Models\ProductGallery;
use Illuminate\Support\Facades\DB;
use App\Models\Gallery;
use App\Models\Testimonial;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TestimonialsController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::where('status', 1)->get();
        return view('pages.dashboard.testimonials.index', compact('testimonials'));
    }

    public function create()
    {
        $testimonials = Testimonial::where('status', 1)->get();
        return view('pages.dashboard.testimonials.create', compact('testimonials'));
    }

    public function store(Request $request)
    {

        $validated = $request->validate(
            [
                'name' => 'required|string|max:255',
                'designation' => 'required|string|max:255',
                'description' => 'nullable',
                'file_input' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            ],
            [
                'name.required' => 'Testimonial name is required.',
                'designation.required' => 'Designation is required.',
                'file_input.required' => 'Image is required.',
            ]
        );

        $testimonial_img = null;
        
        if ($request->hasFile('file_input')) {

            $testimonial_img = time() . '_testimonial_profile_.' .
                $request->file('file_input')->getClientOriginalExtension();

            $request->file('file_input')->move(
                public_path('assets/frontend/testimonials'),
                $testimonial_img
            );
        }

        Testimonial::create([
            'name'        => $request->name,
            'description' => $request->description,
            'designation' => $request->designation,
            'image'       => $testimonial_img,
            'order'       => $request->order ?? 1,
            'status'      => $request->status ?? 1,
        ]);

        return redirect()->back()->with('success', 'Testimonial created successfully.');
    }

    public function edit($id)
    {
        $testimonial = Testimonial::findOrFail($id);
        return view('pages.dashboard.testimonials.edit', compact('testimonial'));
    }

    public function update(Request $request, $id)
    {
        $testimonial = Testimonial::findOrFail($id);

        $validated = $request->validate(
            [
                'name' => 'required|string|max:255',
                'designation' => 'required|string|max:255',
                'description' => 'nullable',
                'file_input' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            ],
            [
                'name.required' => 'Testimonial name is required.',
                'designation.required' => 'Designation is required.',
                'file_input.required' => 'Image is required.',
            ]
        );

        $testimonial_img = $testimonial->image;

        if ($request->hasFile('file_input')) {

            // Delete old image
            $oldImage = public_path('assets/frontend/testimonials/' . $testimonial->image);

            if (!empty($testimonial->image) && file_exists($oldImage)) {
                unlink($oldImage);
            }

            // Upload new image
            $testimonial_img = time() . '_testimonial_profile.' .
                $request->file('file_input')->getClientOriginalExtension();

            $request->file('file_input')->move(
                public_path('assets/frontend/testimonials'),
                $testimonial_img
            );
        }

        $testimonial->update([
            'name'        => $request->name,
            'description' => $request->description,
            'designation' => $request->designation,
            'image'       => $testimonial_img,
            'order'       => $request->order ?? $testimonial->order,
            'status'      => $request->status ?? $testimonial->status,
        ]);

        return redirect()->back()->with('success', 'Testimonial updated successfully.');
    }

    public function updatetestimonialorder(Request $request, $id)
    {
        $testimonial = Testimonial::findOrFail($id);

        $request->validate([
            'order_no_current' => 'required|integer|min:1'
        ]);

        $testimonial->update([
            'order' => $request->order_no_current
        ]);

        // return response()->json([
        //     'status' => true,
        //     'message' => 'Order updated successfully.'
        // ]);
        return redirect()
        ->back()
        ->with('success', 'Order updated successfully.');
    }

    public function delete($id)
    {
        $testimonial = Testimonial::where('id',$id)->where('status',1)->first();  // Find the user by ID
        if(!$testimonial){
            return redirect()->route('admin.testimonials')->with('error', 'Testimonial is not defined.');
        } // Find the user by ID
        $testimonial->delete();  // Delete the user

        return redirect()->route('admin.testimonials')->with('success', 'Testimonial deleted successfully.');
    }
}

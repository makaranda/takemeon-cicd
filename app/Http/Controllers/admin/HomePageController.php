<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;
use App\Models\ProductGallery;
use Illuminate\Support\Facades\DB;
use App\Models\Gallery;
use App\Models\Page;
use App\Models\Testimonial;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class HomePageController extends Controller
{
    public function index(Request $request, $id = null)
    {
        if ($id === null) {
            //return redirect()->route('admin.dashboard');
        }

        $homepage = Page::where('status', 1)
            ->where('slug', 'home')
            //->where('id', $id)
            ->first();

        if (!$homepage) {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Home page not found.');
        }

        //dd($homepage->attributes['section_1']['title']);

        return view('pages.dashboard.home-page.index', compact('homepage'));
    }

    public function update(Request $request, $id)
    {
    $homepage = Page::where('slug', 'home')
    ->where('id', $id)
    ->firstOrFail();

    
    $request->validate([
        'section_1.title' => 'nullable|string|max:255',
        'section_2.title' => 'nullable|string|max:255',

        'section_1_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        'section_2_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        'section_4_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    $attributes = $homepage->attributes ?? [];

    /*
    |--------------------------------------------------------------------------
    | Existing Images
    |--------------------------------------------------------------------------
    */

    $section1Image = $attributes['section_1']['image'] ?? null;
    $section2Image = $attributes['section_2']['image'] ?? null;
    $section4Image = $attributes['section_4']['image'] ?? null;

    $uploadPath = public_path('assets/frontend/home-page');

    if (!file_exists($uploadPath)) {
        mkdir($uploadPath, 0777, true);
    }

    /*
    |--------------------------------------------------------------------------
    | Section 1 Image
    |--------------------------------------------------------------------------
    */

    if ($request->hasFile('section_1_image')) {

        if (
            !empty($section1Image) &&
            file_exists($uploadPath.'/'.$section1Image)
        ) {
            unlink($uploadPath.'/'.$section1Image);
        }

        $section1Image = time().'_section1.'.
            $request->file('section_1_image')->getClientOriginalExtension();

        $request->file('section_1_image')
            ->move($uploadPath, $section1Image);
    }

    /*
    |--------------------------------------------------------------------------
    | Section 2 Image
    |--------------------------------------------------------------------------
    */

    if ($request->hasFile('section_2_image')) {

        if (
            !empty($section2Image) &&
            file_exists($uploadPath.'/'.$section2Image)
        ) {
            unlink($uploadPath.'/'.$section2Image);
        }

        $section2Image = time().'_section2.'.
            $request->file('section_2_image')->getClientOriginalExtension();

        $request->file('section_2_image')
            ->move($uploadPath, $section2Image);
    }

    /*
    |--------------------------------------------------------------------------
    | Section 4 Image
    |--------------------------------------------------------------------------
    */

    if ($request->hasFile('section_4_image')) {

        if (
            !empty($section4Image) &&
            file_exists($uploadPath.'/'.$section4Image)
        ) {
            unlink($uploadPath.'/'.$section4Image);
        }

        $section4Image = time().'_section4.'.
            $request->file('section_4_image')->getClientOriginalExtension();

        $request->file('section_4_image')
            ->move($uploadPath, $section4Image);
    }

    /*
    |--------------------------------------------------------------------------
    | Build Attributes JSON
    |--------------------------------------------------------------------------
    */

    $newAttributes = [

        'section_1' => [
            'title' => $request->section_1['title'] ?? '',
            'image' => $section1Image,
        ],

        'section_2' => [
            'title' => $request->section_2['title'] ?? '',
            'image' => $section2Image,
        ],

        'section_3' => $request->section_3 ?? [],

        'section_4' => [
            'title' => $request->section_4['title'] ?? '',
            'paragraph_1' => $request->section_4['paragraph_1'] ?? '',
            'paragraph_2' => $request->section_4['paragraph_2'] ?? '',
            'image' => $section4Image,
            'button_name' => $request->section_4['button_name'] ?? '',
            'button_link' => $request->section_4['button_link'] ?? '',
            'section_title_1' => $request->section_4['section_title_1'] ?? '',
            'section_title_2' => $request->section_4['section_title_2'] ?? '',
        ],
    ];

    $homepage->update([
        'attributes' => $newAttributes,
        'status' => $request->has('status') ? 1 : 0,
    ]);

    return redirect()
        ->route('admin.homepage')
        ->with('success', 'Homepage updated successfully.');
    

    }

}

<?php

namespace App\Http\Controllers\frontend;

use App\Helpers\SmsHelper;
use App\Http\Controllers\Controller;
use App\Models\EmpSubCategory;
use App\Models\EmpMainCategory;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ShippingCharge;
use App\Models\User;
use App\Models\EmpDesignation;
use App\Models\EmpIndustry;
use App\Models\Province;
use App\Models\District;
use App\Models\DistrictCity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;
use Stripe\PaymentIntent;
use Stripe\Stripe;

class JobsController extends Controller
{
    public function showAllJobs()
    {
        $jobs = User::where('status', 1)->orderBy('created_at', 'ASC')->get();
        //$users = User::with(['detail', 'socialLinks','expectingArea','UserEducation','schoolLevel','professionalDetail','pastEmployments'])->find(Auth::id());
        $jobsCount = User::where('status', 1)->where('active', 1)->where('role', 'candidate')->count();
        $designations = EmpDesignation::where('status',1)->get(); 
        $industries = EmpIndustry::where('status',1)->get();  
        $categories = EmpMainCategory::where('status',1)->get();  
        $subCategories = EmpSubCategory::where('status',1)->get();  
        $provinces = Province::where('status',1)->get();  
        $districts = District::where('status',1)->get();  
        $districtCities = DistrictCity::where('status',1)->get(); 

        $mainCategory = '';

        $jobIndustry = '';
        $jobRole = '';

        return view('pages.frontend.jobs.index', compact('jobs', 'designations', 'industries', 'categories', 'subCategories', 'provinces', 'districts','districtCities','mainCategory','jobsCount','jobIndustry','jobRole'));
    }

    
    public function viewJob($slug)
    {
        $job = User::with(['detail', 'socialLinks','expectingArea.empIndustries','expectingArea.empDesignation','UserEducation','schoolLevel','professionalDetail','pastEmployments.industry','pastEmployments.designation','pastEmployments.category'])->where('slug', $slug)->where('status', 1)->firstOrFail();
        return view('pages.frontend.jobs.single', compact('job'));
    }


    public function viewCategory($cat_slug)
    {
        //$mainCategory = EmpMainCategory::where('slug', $cat_slug)->where('status', 1)->firstOrFail();
        $mainCategory = EmpIndustry::where('slug', $cat_slug)->where('status', 1)->firstOrFail();
        $jobIndustry = EmpIndustry::where('slug', $cat_slug)->where('status', 1)->firstOrFail();
        //dd($mainCategory);
        $jobs = User::with([
                'detail',
                'socialLinks',
                'expectingArea', // load industry relation too
                'userEducation',
                'schoolLevel',
                'professionalDetail',
                'pastEmployments'
            ])
            ->where('status', 1)
            ->where('active', 1)
            ->where('role', 'candidate')
            ->whereHas('expectingArea', function ($q) use ($jobIndustry) {
                $q->where('job_industry', $jobIndustry->slug);
            })
            ->latest()
            ->get();

        //dd($jobs);

        $jobsCount = $jobs->count();    

        // $jobs = User::where('category_id', $mainCategory->id)
        //    ->where('status', 1)
        //     ->orderBy('created_at', 'ASC')
        //     ->get();

        $designations = EmpDesignation::where('status',1)->get(); 
        $industries = EmpIndustry::where('status',1)->get();  
        $categories = EmpMainCategory::where('status',1)->get();  
        $subCategories = EmpSubCategory::where('status',1)->get();  
        $provinces = Province::where('status',1)->get();  
        $districts = District::where('status',1)->get();  
        $districtCities = DistrictCity::where('status',1)->get(); 

        return view('pages.frontend.jobs.index', compact('jobs', 'designations', 'industries', 'categories', 'subCategories', 'provinces', 'districts','districtCities','mainCategory','jobsCount','jobIndustry'));

    }

    public function viewSubCategory($cat_slug, $cat_sub_slug)
    {
        $jobRole = EmpSubCategory::where('slug', $cat_sub_slug)->where('status', 1)->firstOrFail();
        // $subCategory = EmpSubCategory::where('slug', $cat_sub_slug)->where('category_id', $mainCategory->id)->where('status', 1)->firstOrFail();

        $jobIndustry = EmpIndustry::where('slug', $cat_slug)->where('status', 1)->firstOrFail();
        
        $jobs = User::with([
                'detail',
                'socialLinks',
                'expectingArea',
                'userEducation',
                'schoolLevel',
                'professionalDetail',
                'pastEmployments'
            ])
            ->where('status', 1)
            ->where('active', 1)
            ->where('role', 'candidate')
            ->whereHas('expectingArea', function ($q) use ($jobIndustry, $jobRole) {
                $q->where('job_industry', $jobIndustry->slug)
                ->where('job_role', $jobRole->slug);
            })
            ->latest()
            ->get();

        $jobsCount = $jobs->count(); 

        // $jobs = User::where('category_id', $mainCategory->id)
        //     ->where('sub_category', $subCategory->id)
        //     ->where('status', 1)
        //     ->orderBy('created_at', 'ASC')
        //     ->get();

        //dd($mainCategory->id,$subCategory->id);

        $designations = EmpDesignation::where('status',1)->get(); 
        $industries = EmpIndustry::where('status',1)->get();  
        $categories = EmpMainCategory::where('status',1)->get();  
        $subCategories = EmpSubCategory::where('status',1)->get();  
        $provinces = Province::where('status',1)->get();  
        $districts = District::where('status',1)->get();  
        $districtCities = DistrictCity::where('status',1)->get(); 

        $mainCategory = '';


        return view('pages.frontend.jobs.index', compact('jobs', 'designations', 'industries', 'categories', 'subCategories', 'provinces', 'districts','districtCities','mainCategory','jobsCount','jobIndustry','jobRole'));
    }

    public function ajaxView($id, $slug)
    {
        // $job = User::where('id', $id)
        //     ->where('slug', $slug)
        //     ->first();
        $job = User::with(['detail', 'socialLinks','expectingArea','UserEducation','schoolLevel','professionalDetail','pastEmployments'])->where('id', $id)->where('slug', $slug)->where('status', 1)->firstOrFail();    

        if (!$job) {
            return response()->json(['error' => 'Candidate not found'], 404);
        }

        return response()->json([
            'title' => $job->name,
            'phone' => $job->detail->phone,
            //'price' => number_format($job->price, 2),
            'feature_image' => url('public/assets/frontend/candidates/' . $job->detail->profile_img),
        ]);
    }


    public function fetchJobs(Request $request)
    {
        $query = User::with([
            'detail.city',
            'socialLinks',
            'expectingArea',
            'expectingArea.empIndustries',
            'expectingArea.industry',
            'expectingArea.categories',
            'userEducation',
            'schoolLevel',
            'professionalDetail',
            'pastEmployments.industry',
            'pastEmployments.designation',
            'pastEmployments.category'
        ])
        ->where('status', 1)
        ->where('active', 1)
        ->where('role', 'candidate');
        
        //$total_candidate = $query->count();
        $total_candidate = (clone $query)->count();

        $candidates = $query->paginate(12);

        //  Filter by Category
        /*
        if ($request->filled('category_id')) {
            $query->whereHas('pastEmployments', function ($q) use ($request) {
                $q->whereIn('employee_category', $request->category_id);
            });
        }
        */
        
    /*    
        if ($request->filled('category_id')) {

            $categoryIds = is_array($request->category_id)
                ? $request->category_id
                : [$request->category_id];
                
            $categoryNames = EmpIndustry::whereIn('id',$categoryIds)->get();    
        
           /* $query->whereHas('pastEmployments', function ($q) use ($categoryIds) {
                $q->whereIn('employee_category', $categoryIds);
            });*/
            
      /*      $query->whereHas('expectingArea', function ($q) use ($categoryNames) {
                $q->whereIn('job_industry', $categoryNames->slug);
            });
        }
*/      if($request->filled('job_industry') !== ''){
            if ($request->filled('category_id')) {
                $categoryIds = is_array($request->category_id)
                    ? $request->category_id
                    : [$request->category_id];
            
                // Get only the industry slugs
                $categorySlugs = EmpIndustry::whereIn('id', $categoryIds)
                    ->pluck('slug');
            
                $query->whereHas('expectingArea', function ($q) use ($categorySlugs) {
                    $q->whereIn('job_industry', $categorySlugs);
                });
            }
        }
        //dd($request);
        //$html = '<h1>'.$request->job_industry.'</h1>';
        if ($request->filled('job_industry')) {
            $query->whereHas('expectingArea', function ($q) use ($request) {
                $q->where('job_industry', $request->job_industry);
            });
        } 
        
        if ($request->filled('job_role')) {
            $query->whereHas('expectingArea', function ($q) use ($request) {
                $q->where('job_role', $request->job_role);
            });
        }

        //  Filter by Sex
        if ($request->filled('sex')) {
            $query->whereHas('detail', function ($q) use ($request) {
                $q->whereIn('sex', $request->sex);
            });
        }

        //  Filter by Province
        if ($request->filled('province_id')) {
            $query->whereHas('expectingArea', function ($q) use ($request) {
                $q->where('province_id', $request->province_id);
            });
        }

        //  Filter by District
        if ($request->filled('district_id')) {
            $query->whereHas('detail.city', function ($q) use ($request) {
                $q->where('district_id', $request->district_id);
            });
        }

        //  Filter by City
        if ($request->filled('city_id')) {
            $query->whereHas('detail', function ($q) use ($request) {
                $q->where('city', $request->city_id);
            });
        }

        //  Filter by Salary
        if ($request->filled('salary_from') && $request->filled('salary_to')) {
            $query->whereHas('expectingArea', function ($q) use ($request) {
                $q->whereBetween('expected_salary', [
                    $request->salary_from,
                    $request->salary_to
                ]);
            });
        }

        if ($request->filled('salary_range')) {
            $query->whereHas('expectingArea', function ($q) use ($request) {
                $q->where('expected_salary', $request->salary_range);
            });
        }

       if ($request->filled('amount_from') && $request->filled('amount_to')) {

            $from = (float) $request->amount_from;
            $to   = (float) $request->amount_to;

            $query->whereHas('professionalDetail', function ($q) use ($from, $to) {
                $q->whereNotNull('current_salary')
                ->where('current_salary', '>', $from)
                ->where('current_salary', '<=', $to);
            });
        }

        //  Filter by Education
        if ($request->filled('education_level')) {
            $query->whereHas('userEducation', function ($q) use ($request) {
                $q->where('highest_education_level', $request->education_level);
            });
        }

        //  Filter by Keyword Search
        if ($request->filled('keyword')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->keyword . '%')
                ->orWhere('username', 'like', '%' . $request->keyword . '%')
                ->orWhere('email', 'like', '%' . $request->keyword . '%');
            });
        }

        $sort = $request->sort_by ?? 'DESC';
        $jobs = $query->orderBy('created_at', $sort)->get();
        
        $total_candidate_count = ' Showing '.$jobs->count().' of '.$total_candidate.' Employees ';

        //$jobs = $query->orderBy('created_at', 'desc')->get();

        $html = view('partials.jobs_list', compact('jobs'))->render();
        //$html = '<h1>TEST</h1>';
        return response()->json([
            'success' => true,
            'total_candidate_count' => $total_candidate,
            'html' => $html
            //'html' => $categoryIds
        ]);
    }

    public function getCities($district_id)
    {
        $cities = DistrictCity::where('district_id', $district_id)
                    ->where('status',1)
                    ->orderBy('name','ASC')
                    ->get();

        return response()->json($cities);
    }
}

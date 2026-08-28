<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Helpers\VisitorHelper;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\MainSlider;
use App\Models\MusicTrack;
use App\Models\Page;
use App\Models\ContactUs;
use App\Models\Setting;
use App\Models\Career;
use App\Models\GalleryHome;
use App\Models\Gallery;
use App\Models\GalleryItem;
use App\Models\According;
use App\Models\Programme;
use App\Models\University;
use App\Models\Product;
use App\Models\ProductGallery;
use App\Models\Brand;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\Size;
use App\Models\User;
use App\Models\Color;
use App\Models\ProgramCategory;
use App\Models\ProgramSubCategory;
use App\Models\ProgramSubCategoryItem;
use App\Models\Partner;
use App\Models\Blog;
use App\Models\Country;
use App\Models\Link;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\SubscriptionPlan;
use App\Models\UserSubscription;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
//use App\Observers\VisitorCountObserver;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Models\UserSocialLink;
use App\Models\UserExpectingArea;
use App\Models\UserEducation;
use App\Models\UserDetail;
use App\Models\UserSchoolLevel;
use App\Models\UserProfessionalDetail;
use App\Models\UserPastEmployment;
use App\Models\EmpDesignation;
use App\Models\EmpIndustry;
use App\Models\EmpMainCategory;
use App\Models\EmpSubCategory;
use App\Models\Province;
use App\Models\District;
use App\Models\DistrictCity;
use Illuminate\Support\Facades\File;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use App\Exports\UsersExport;
use App\Exports\UsersFullExport;
use Maatwebsite\Excel\Facades\Excel;

class CompanyController extends Controller
{
    public function index()
    {
        VisitorHelper::updateVisitorCount();
        //$user = Auth::user();
        //$user = Auth::user()->load(['socialLinks', 'expectingArea']);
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

    
    public function companySettingUpdate(Request $request, $user_id)
    {
        if (auth()->id() != $user_id) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized action.'
            ], 403);
        }

        $validated = Validator::make($request->all(), [
            'password' => 'required|string|min:6',
            'confirm_password' => 'required_with:password|same:password',
        ]);


        if ($validated->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $validated->errors(), // field-wise errors
            ], 422);
        }

        DB::beginTransaction();

        try {
            $user = User::findOrFail($user_id);

            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }

            $user->save();

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'User password updated successfully!'
            ]);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => 'Something went wrong!',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function exportFilteredUsers(Request $request){
        $filters = $request->all();
        //dd($filters);
        $random_no = time();
        // Excel::download(new UsersFullExport, 'users_full_report.xlsx');
        return Excel::download(
             new UsersFullExport($filters),
             'users_full_report_'.$random_no.'.xlsx'
        );
    }

    public function downloadFile(Request $request)
    {
        $type = $request->type; // cv or nic
        $file = $request->file;

        if (!$file || !$type) {
            abort(404);
        }

        $basePath = public_path('assets/frontend/candidates/' . $type);
        $path = $basePath . '/' . $file;

        if (!file_exists($path)) {
            abort(404);
        }

        return response()->download($path);
    }
}

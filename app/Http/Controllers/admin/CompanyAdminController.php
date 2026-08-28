<?php

namespace App\Http\Controllers\admin;

use App\Helpers\SmsHelper;
use App\Helpers\EmailHelper;
use App\Http\Controllers\Controller;
use App\Models\District;
use App\Models\DistrictCity;
use App\Models\EmpDesignation;
use App\Models\EmpIndustry;
use App\Models\EmpMainCategory;
use App\Models\EmpSubCategory;
use App\Models\SubscriptionPlan;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\UserDetail;
use App\Models\UserEducation;
use App\Models\UserExpectingArea;
use App\Models\UserPastEmployment;
use App\Models\UserProfessionalDetail;
use App\Models\UserSchoolLevel;
use App\Models\UserSocialLink;
use App\Models\UserSubscription;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\File;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;

class CompanyAdminController extends Controller
{
    public function index()
    {
        $users = User::with('detail')->whereIn('status',[1,0])->where('role','company')->get();  // Fetch all users
        $user_role = ['company'];
        return view('pages.dashboard.companies.index', compact('users','user_role'));
    }

    public function changestatus(Request $request, $id)
    {
        if ($request->alertPageId != $id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Company ID mismatched'
            ], 400);
        }

        $company = User::find($id);

        if (!$company) {
            return response()->json([
                'status' => 'error',
                'message' => 'Company not found'
            ], 404);
        }

        $company->status = $company->status ? 0 : 1;
        $company->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Company status updated successfully'
        ]);
    }
    
    public function sendEmail(Request $request, $id)
    {
        $request->validate([
            'email_subject' => 'required|string|max:255',
            'email_message' => 'required|string'
        ]);

        $candidate = User::find($id);

        if (!$candidate) {
            return response()->json([
                'status' => false,
                'message' => 'Candidate not found.'
            ], 404);
        }

        EmailHelper::sendMail(
            $candidate->email,
            $request->email_subject,
            'templates.email.admin_feedback_candidate_message',
            [
                'user' => $candidate,
                'subject' => $request->email_subject,
                'messageBody' => $request->email_message
            ]
        );

        return response()->json([
            'status' => true,
            'message' => 'Email Message sent successfully.'
        ]);
    }

    public function sendSms(Request $request, $id)
    {
        $request->validate([
            'sms_message' => 'required|string'
        ]);

        $candidate = User::find($id);

        if (!$candidate) {
            return response()->json([
                'status' => false,
                'message' => 'Candidate not found.'
            ], 404);
        }

        if ($candidate->phone) {
            SmsHelper::send(
                $candidate->phone,
                strip_tags($request->sms_message)
            );
        }

        return response()->json([
            'status' => true,
            'message' => 'SMS Message sent successfully.'
        ]);
    }

    /**
     * Show the form for creating a new user.
     */
    public function add()
    {

        $districts = District::where('status',1)->get();
        $emp_industries = EmpIndustry::where('status', 1)->get();
        $emp_main_categories = EmpMainCategory::where('status', 1)->get();
        $emp_designations = EmpDesignation::where('status', 1)->get();

        $user_role = ['company'];
        return view('pages.dashboard.companies.create',compact('user_role','districts','emp_designations','emp_industries','emp_main_categories'));  // Return the create user view
    }

    /**
     * Store a newly created user in the database.
     */
    public function save(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'name' => [
                    'required',
                    'string',
                    'max:255',
                ],
    
                'email' => [
                    'nullable',
                    'required_without:mobile',
                    'email',
                    'max:255',
                    'unique:users,email',
                ],
    
                'mobile' => [
                    'nullable',
                    'required_without:email',
                    'regex:/^[0-9]{10}$/',
                    'unique:users,phone',
                ],
    
                'phone' => [
                    'nullable',
                    'regex:/^[0-9]{10}$/',
                ],
    
                'dob' => [
                    'required',
                    'date',
                    'before:today',
                ],
    
                'nic' => [
                    'required',
                    'string',
                    'max:20',
                ],
    
                'sex' => [
                    'required',
                    'in:Male,Female',
                ],
    
                'address' => [
                    'required',
                    'string',
                    'max:500',
                ],
    
                'district' => [
                    'required',
                    'exists:districts,id',
                ],
    
                'district_cities' => [
                    'required',
                    'exists:district_cities,id',
                ],
                
                'profile_img' => [
                    'nullable',
                    'file',
                    'mimes:jpg,jpeg,png,webp',
                ],
                
                'password' => [
                    'nullable',
                    'string',
                    'min:6',
                    'required_with:confirm_password',
                ],
                
                'confirm_password' => [
                    'nullable',
                    'required_with:password',
                    'same:password',
                ],
            ],
            [
                'name.required' => 'Candidate name is required.',
    
                'email.required' => 'Email address is required.',
                'email.email' => 'Please enter a valid email address.',
                'email.unique' => 'This email address already exists.',
    
                'mobile.required' => 'Mobile number is required.',
                'mobile.regex' => 'Mobile number must contain exactly 10 digits.',
                'mobile.unique' => 'This mobile number already exists.',
    
                'phone.regex' => 'Home phone number must contain exactly 10 digits.',
    
                'dob.required' => 'Date of birth is required.',
                'dob.date' => 'Please enter a valid date of birth.',
                'dob.before' => 'Date of birth must be before today.',
    
                'nic.required' => 'NIC number is required.',
                'nic.max' => 'NIC number may not exceed 20 characters.',
    
                'sex.required' => 'Gender is required.',
                'sex.in' => 'Please select a valid gender.',
    
                'address.required' => 'Address is required.',
    
                'district.required' => 'District is required.',
                'district.exists' => 'The selected district is invalid.',
    
                'district_cities.required' => 'City is required.',
                'district_cities.exists' => 'The selected city is invalid.',
                
                'profile_img.image' => 'Profile image must be an image.',
                'profile_img.mimes' => 'Profile image must be JPG, JPEG, PNG or WEBP.',
                
                'password.min' =>
                    'The password must contain at least 6 characters.',
                
                'password.required_with' =>
                    'Please enter the password when confirming a password.',
                
                'confirm_password.required_with' =>
                    'Please confirm the password.',
                
                'confirm_password.same' =>
                    'The password confirmation does not match.',
                    
            ]
        );
        
         if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        /*
        |--------------------------------------------------------------------------
        | USERS TABLE
        |--------------------------------------------------------------------------
        */

        $slug = $this->generateUniqueSlug($request->name);
        //$randomPassword = random_int(100000, 999999);
        $plainPassword = $request->filled('password')
                            ? $request->password
                            : (string) random_int(100000, 999999);
        $loginURL = route('frontend.userlogin');
        $setting = Setting::first();
        
        $otp = 'No Any OTP Required';
        $username = Str::slug($request->name);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->mobile,
            'username' => $username,
            'slug' => $slug,
            'role' => 'company',
            'status' => $request->boolean('switch_publish'),
            'active' => 1,
            'password' => $plainPassword == ''
                        ? $user->password
                        : Hash::make($plainPassword),
        ]);
        
        // Send SMS
        if($request->mobile){
            SmsHelper::send($request->mobile, "Hi {$request->name},\nYou have successfully registered here,\nEmail: {$request->email}\nPassword: {$plainPassword}\nLogin URL: {$loginURL}\n\nPlease login to your account.\n\nIf you have any questions, feel free to contact us.\n\nThanks,\nTakemeon Team");
        }

        /*
        |--------------------------------------------------------------------------
        | USER DETAILS TABLE
        |--------------------------------------------------------------------------
        */

        $user_details = UserDetail::create([
            'user_id' => $user->id,
            'mobile' => $request->mobile,
            'phone' => $request->phone,
            'state' => $request->district,
            'city' => $request->district_cities,
            'address' => $request->address,
            'dob' => $request->dob,
            'nic' => $request->nic,
            'sex' => '',
        ]);

        /*
        |--------------------------------------------------------------------------
        | USER PROFESSIONAL DETAILS TABLE
        |--------------------------------------------------------------------------
        */

        $professional = UserProfessionalDetail::create([
            'user_id' => $user->id,
        ]);

        /*
        |--------------------------------------------------------------------------
        | Profile Image
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('profile_img')) {

            $fileName = time() . '_profile_img.' .
                $request->file('profile_img')->getClientOriginalExtension();

            $request->file('profile_img')->move(
                public_path('assets/frontend/companies'),
                $fileName
            );

            $user_details->profile_img = $fileName;
            $user_details->save(); // Save UserDetail model
        }

        /*
        |--------------------------------------------------------------------------
        | CV Upload
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('cv_file')) {

            $cvFile = time() . '_cv.' .
                $request->file('cv_file')->getClientOriginalExtension();

            $request->file('cv_file')->move(
                public_path('assets/frontend/candidates/cv'),
                $cvFile
            );

            $professional->cv_file = $cvFile;
        }

        /*
        |--------------------------------------------------------------------------
        | NIC Front Upload
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('nic_front')) {

            $nicFront = time() . '_front.' .
                $request->file('nic_front')->getClientOriginalExtension();

            $request->file('nic_front')->move(
                public_path('assets/frontend/candidates/nic'),
                $nicFront
            );

            $professional->nic_front = $nicFront;
        }

        /*
        |--------------------------------------------------------------------------
        | NIC Back Upload
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('nic_back')) {

            $nicBack = time() . '_back.' .
                $request->file('nic_back')->getClientOriginalExtension();

            $request->file('nic_back')->move(
                public_path('assets/frontend/candidates/nic'),
                $nicBack
            );

            $professional->nic_back = $nicBack;
        }

        $professional->save();

        return redirect()
            ->route('admin.companies')
            ->with('success', 'Company created successfully.');

    }

    private function generateUniqueSlug($username)
    {
        $slug = Str::slug($username);
        $originalSlug = $slug;
        $count = 1;

        while (User::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count;
            $count++;
        }

        return $slug;
    }
    /**
     * Show the form for editing a specific user.
     */
    public function edit($id)
    {
        $user_role = ['company'];

        $districts = District::where('status',1)->get();

        $user = User::with('professionalDetail')
            ->with('detail')
            ->where('id', $id)
            ->where('status', 1)
            ->where('role', 'company')
            ->first();

        if (!$user) {
            return redirect()
                ->route('admin.companies')
                ->with('error', 'Company is not defined.');
        }

        $professional = $user->professionalDetail;

        $emp_industries = EmpIndustry::where('status', 1)->get();
        $emp_main_categories = EmpMainCategory::where('status', 1)->get();
        $emp_designations = EmpDesignation::where('status', 1)->get();

        return view(
            'pages.dashboard.companies.edit',
            compact(
                'user',
                'districts',
                'user_role',
                'professional',
                'emp_industries',
                'emp_main_categories',
                'emp_designations'
            )
        );

        // $user_role = ['admin', 'company'];
        // $user = User::where('id',$id)->where('status',1)->where('role','company')->first();  // Find the user by ID
        // if(!$user){
        //     return redirect()->route('admin.companies')->with('error', 'Company is not defined.');
        // }
        // return view('pages.dashboard.companies.edit', compact('user','user_role'));  // Return the edit user view
    }

    /**
     * Update the user in the database.
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validator = Validator::make(
            $request->all(),
            [
                'name' => [
                    'required',
                    'string',
                    'max:255',
                ],
    
                'email' => [
                    'nullable',
                    'required_without:mobile',
                    'email',
                    'max:255',
                    'unique:users,email',
                ],
    
                'mobile' => [
                    'nullable',
                    'required_without:email',
                    'regex:/^[0-9]{10}$/',
                    'unique:users,phone',
                ],
    
                'phone' => [
                    'nullable',
                    'regex:/^[0-9]{10}$/',
                ],
    
                'dob' => [
                    'required',
                    'date',
                    'before:today',
                ],
    
                'nic' => [
                    'required',
                    'string',
                    'max:20',
                ],
    
                'sex' => [
                    'required',
                    'in:Male,Female',
                ],
    
                'address' => [
                    'required',
                    'string',
                    'max:500',
                ],
    
                'district' => [
                    'required',
                    'exists:districts,id',
                ],
    
                'district_cities' => [
                    'required',
                    'exists:district_cities,id',
                ],
                
                'profile_img' => [
                    'nullable',
                    'file',
                    'mimes:jpg,jpeg,png,webp',
                ],
                
                'password' => [
                    'nullable',
                    'string',
                    'min:6',
                    'required_with:confirm_password',
                ],
                
                'confirm_password' => [
                    'nullable',
                    'required_with:password',
                    'same:password',
                ],
            ],
            [
                'name.required' => 'Candidate name is required.',
    
                'email.required' => 'Email address is required.',
                'email.email' => 'Please enter a valid email address.',
                'email.unique' => 'This email address already exists.',
    
                'mobile.required' => 'Mobile number is required.',
                'mobile.regex' => 'Mobile number must contain exactly 10 digits.',
                'mobile.unique' => 'This mobile number already exists.',
    
                'phone.regex' => 'Home phone number must contain exactly 10 digits.',
    
                'dob.required' => 'Date of birth is required.',
                'dob.date' => 'Please enter a valid date of birth.',
                'dob.before' => 'Date of birth must be before today.',
    
                'nic.required' => 'NIC number is required.',
                'nic.max' => 'NIC number may not exceed 20 characters.',
    
                'sex.required' => 'Gender is required.',
                'sex.in' => 'Please select a valid gender.',
    
                'address.required' => 'Address is required.',
    
                'district.required' => 'District is required.',
                'district.exists' => 'The selected district is invalid.',
    
                'district_cities.required' => 'City is required.',
                'district_cities.exists' => 'The selected city is invalid.',
                
                'profile_img.image' => 'Profile image must be an image.',
                'profile_img.mimes' => 'Profile image must be JPG, JPEG, PNG or WEBP.',
                
                'password.min' =>
                    'The password must contain at least 6 characters.',
                
                'password.required_with' =>
                    'Please enter the password when confirming a password.',
                
                'confirm_password.required_with' =>
                    'Please confirm the password.',
                
                'confirm_password.same' =>
                    'The password confirmation does not match.',
                    
            ]
        );
        
         if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        /*
        |--------------------------------------------------------------------------
        | USERS TABLE
        |--------------------------------------------------------------------------
        */
        $slug = $this->generateUniqueSlug($request->name);
        //$randomPassword = random_int(100000, 999999);
        $plainPassword = $request->filled('password')
                            ? $request->password
                            : (string) random_int(100000, 999999);
        $loginURL = route('frontend.userlogin');
        $setting = Setting::first();
        
        $otp = 'No Any OTP Required';
        $username = Str::slug($request->name);

        $userData = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->mobile,
            'username' => $username ?? '',
            'role' => 'company',
            'slug' => $slug,
            'status' => $request->boolean('switch_publish'),
            'password' => $plainPassword == ''
                        ? $user->password
                        : Hash::make($plainPassword),
        ];
        

        /*
        if (!empty($validated['password'])) {
            $userData['password'] = Hash::make($validated['password']);
        }
        */

        $user->update($userData);

        /*
        |--------------------------------------------------------------------------
        | USER DETAILS TABLE
        |--------------------------------------------------------------------------
        */
        $user_details = UserDetail::updateOrCreate(
            ['user_id' => $user->id],
            [
                'mobile'  => $request->mobile,
                'phone'   => $request->phone,
                'state'   => $request->district,
                'city'    => $request->district_cities,
                'address' => $request->address,
                'dob'     => $request->dob,
                'nic'     => $request->nic,
                'sex'     => '',
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | USER PROFESSIONAL DETAILS TABLE
        |--------------------------------------------------------------------------
        */
        $professional = UserProfessionalDetail::firstOrCreate(
            ['user_id' => $user->id]
        );

        
        if ($request->hasFile('profile_img')) {

            $fileName = time() . '_profile_img.' .
                $request->file('profile_img')->getClientOriginalExtension();

            $request->file('profile_img')->move(
                public_path('assets/frontend/companies'),
                $fileName
            );

            $user_details->profile_img = $fileName;
            $user_details->save(); // Save UserDetail model
        }
        

        // CV Upload
        if ($request->hasFile('cv_file')) {

            $cvFile = time() . '_cv.' .
                $request->file('cv_file')->getClientOriginalExtension();

            $request->file('cv_file')->move(
                public_path('assets/frontend/candidates/cv'),
                $cvFile
            );

            $professional->cv_file = $cvFile;
        }

        // NIC Front Upload
        if ($request->hasFile('nic_front')) {

            $nicFront = time() . '_front.' .
                $request->file('nic_front')->getClientOriginalExtension();

            $request->file('nic_front')->move(
                public_path('assets/frontend/candidates/nic'),
                $nicFront
            );

            $professional->nic_front = $nicFront;
        }

        // NIC Back Upload
        if ($request->hasFile('nic_back')) {

            $nicBack = time() . '_back.' .
                $request->file('nic_back')->getClientOriginalExtension();

            $request->file('nic_back')->move(
                public_path('assets/frontend/candidates/nic'),
                $nicBack
            );

            $professional->nic_back = $nicBack;
        }

        $professional->save();

        return redirect()
            ->route('admin.companies')
            ->with('success', 'Company updated successfully.');
    }

    /**
     * Delete the user from the database.
     */
    public function delete($id)
    {
        $user = User::where('id',$id)->where('status',1)->where('role','company')->first();  // Find the user by ID
        if(!$user){
            return redirect()->route('admin.companies')->with('error', 'Company is not defined.');
        } // Find the user by ID
        $user->delete();  // Delete the user

        return redirect()->route('admin.companies')->with('success', 'Company deleted successfully.');
    }
}

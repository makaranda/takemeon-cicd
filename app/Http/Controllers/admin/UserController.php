<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\District;
use App\Models\EmpDesignation;
use App\Models\EmpIndustry;
use App\Models\EmpMainCategory;
use App\Models\EmpSubCategory;
use App\Models\SubscriptionPlan;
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
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
       /**
     * Display a listing of the users.
     */
    public function index()
    {
        //$users = User::all();  // Fetch all users
        $users = User::with('detail')->whereIn('status',[1,0])->whereIn('role', ['admin'])->get();  // Fetch all users
        $user_role = ['admin','operator'];
        return view('pages.dashboard.users.index', compact('users','user_role'));
    }

    public function changestatus(Request $request, $id)
    {
        if ($request->alertPageId != $id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Candidate ID mismatched'
            ], 400);
        }

        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => 'User not found'
            ], 404);
        }

        $user->status = $user->status ? 0 : 1;
        $user->save();

        return response()->json([
            'status' => 'success',
            'message' => 'User status updated successfully'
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

        $user_role = ['admin', 'operator'];
        return view('pages.dashboard.users.create',compact('user_role','districts','emp_designations','emp_industries','emp_main_categories'));  // Return the create user view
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
            'username' => $username ?? '',
            'role' => $request->role,
            'slug' => $slug,
            'active' => 1,
            'status' => $request->boolean('switch_publish'),
            'password' => $plainPassword == ''
                        ? $user->password
                        : Hash::make($plainPassword),
        ]);

        /*
        |--------------------------------------------------------------------------
        | USER DETAILS TABLE
        |--------------------------------------------------------------------------
        */

        UserDetail::create([
            'user_id' => $user->id,
            'mobile' => $request->mobile,
            'phone' => $request->phone,
            'state' => $request->district,
            'city' => $request->district_cities,
            'address' => $request->address,
            'dob' => $request->dob,
            'nic' => $request->nic,
            'sex' => $request->sex,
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

        return redirect()->route('admin.users')->with('success', 'User created successfully.');
    }

    /**
     * Show the form for editing a specific user.
     */
    public function edit($id)
    {
        $user_role = ['admin','operator'];

        $districts = District::where('status',1)->get();

        $user = User::with('professionalDetail')
            ->with('detail')
            ->where('id', $id)
            ->where('status', 1)
            ->whereIn('role', ['admin','operator'])
            ->first();

        if (!$user) {
            return redirect()
                ->route('admin.users')
                ->with('error', 'User is not defined.');
        }

        $professional = $user->professionalDetail;

        $emp_industries = EmpIndustry::where('status', 1)->get();
        $emp_main_categories = EmpMainCategory::where('status', 1)->get();
        $emp_designations = EmpDesignation::where('status', 1)->get();

        return view(
            'pages.dashboard.users.edit',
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
        // $user_role = ['admin', 'customer'];
        // $user = User::findOrFail($id);  // Find the user by ID
        // return view('pages.dashboard.users.edit', compact('user','user_role'));  // Return the edit user view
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
        UserDetail::updateOrCreate(
            ['user_id' => $user->id],
            [
                'mobile' => $request->mobile,
                'phone' => $request->phone,
                'state' => $request->district,
                'city' => $request->district_cities,
                'address' => $request->address,
                'dob' => $request->dob,
                'nic' => $request->nic,
                'sex' => $request->sex,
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

        return redirect()->route('admin.users')->with('success', 'User updated successfully.');
    }

    /**
     * Delete the user from the database.
     */
    public function delete($id)
    {
        // $user = User::findOrFail($id);  // Find the user by ID
        // $user->delete();  // Delete the user

        $user = User::where('id',$id)->where('status',1)->whereIn('role',['admin','operator'])->first();  // Find the user by ID
        if(!$user){
            return redirect()->route('admin.companies')->with('error', 'User is not defined.');
        } // Find the user by ID
        $user->delete();

        return redirect()->route('admin.users')->with('success', 'User deleted successfully.');
    }
}

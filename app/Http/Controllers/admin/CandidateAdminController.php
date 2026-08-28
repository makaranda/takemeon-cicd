<?php

namespace App\Http\Controllers\admin;

use App\Helpers\SmsHelper;
use App\Helpers\EmailHelper;
use App\Http\Controllers\Controller;
use App\Models\District;
use App\Models\EmpDesignation;
use App\Models\EmpIndustry;
use App\Models\EmpMainCategory;
use App\Models\EmpSubCategory;
use App\Models\SubscriptionPlan;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Setting;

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
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;

class CandidateAdminController extends Controller
{
    public function index()
    {
        $users = User::with('detail')->whereIn('status', [1, 0])->where('role','candidate')->orderByDesc('created_at')->get();  // Fetch all users
        $user_role = ['candidate'];
        return view('pages.dashboard.candidates.index', compact('users','user_role'));  // Return the users list view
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

        $user_role = ['candidate'];
        return view('pages.dashboard.candidates.create',compact('user_role','districts','emp_designations','emp_industries','emp_main_categories'));  // Return the create user view
    }

    /**
     * Store a newly created user in the database.
     */
    // public function save(Request $request)
    // {
    //     $validated = $request->validate(
    //         [
    //             'name' => 'required|string|max:255',
    //             'email' => 'required|email|max:255|unique:users,email',
    //             'phone' => 'nullable|string|max:20',
    //             'username' => 'required|string|max:255|unique:users,username',
    //             'password' => 'required|min:6|confirmed',
    //         ],
    //         [
    //             'name.required' => 'Candidate name is required.',
    //             'email.required' => 'Email address is required.',
    //             'email.email' => 'Please enter a valid email address.',
    //             'email.unique' => 'This email address already exists.',
    //             'username.required' => 'Username is required.',
    //             'username.unique' => 'This username already exists.',
    //             'password.required' => 'Password is required.',
    //             'password.min' => 'Password must be at least 6 characters.',
    //             'password.confirmed' => 'Password confirmation does not match.',
    //         ]
    //     );

    //     User::create([
    //         'name' => $validated['name'],
    //         'email' => $validated['email'],
    //         'phone' => $request->phone,
    //         'username' => $validated['username'],
    //         'password' => Hash::make($validated['password']),
    //         'role' => 'candidate',
    //         'status' => $request->boolean('switch_publish'),
    //     ]);

    //     return redirect()
    //         ->route('admin.candidate')
    //         ->with('success', 'Candidate created successfully.');

    // }

    public function save(Request $request)
    {
        /*$validated = $request->validate(
            [
                'name' => 'required|string|max:255',

                'email' => 'required|email|max:255|unique:users,email',

                'mobile' => 'required|string|max:20|unique:users,phone',

                'phone' => 'nullable|string|max:20',

                'dob' => 'required|date',
                'nic' => 'required|string|max:20',
                'sex' => 'required|string|max:20',
                'address' => 'required|string|max:500',

                'district' => 'required',
                'district_cities' => 'required',

                'cv_file' => 'nullable|file|mimes:pdf,doc,docx',
                'nic_front' => 'nullable|image|mimes:jpg,jpeg,png,webp',
                'nic_back' => 'nullable|image|mimes:jpg,jpeg,png,webp',
            ],
            [
                'name.required' => 'Candidate name is required.',

                'email.required' => 'Email address is required.',
                'email.email' => 'Please enter a valid email address.',
                'email.unique' => 'This email address already exists.',

                'mobile.required' => 'Mobile number is required.',
                'mobile.unique' => 'This mobile number already exists.',
                'mobile.max' => 'Mobile number may not be greater than 20 characters.',

                'phone.max' => 'Home phone number may not be greater than 20 characters.',

                'dob.required' => 'Date of birth is required.',
                'dob.date' => 'Please enter a valid date of birth.',

                'nic.required' => 'NIC number is required.',
                'nic.max' => 'NIC number may not be greater than 20 characters.',

                'sex.required' => 'Gender is required.',

                'address.required' => 'Address is required.',

                'district.required' => 'District is required.',
                'district_cities.required' => 'City is required.',

                'cv_file.mimes' => 'CV must be a PDF, DOC or DOCX file.',

                'nic_front.image' => 'NIC Front must be an image.',
                'nic_front.mimes' => 'NIC Front must be JPG, JPEG, PNG or WEBP.',

                'nic_back.image' => 'NIC Back must be an image.',
                'nic_back.mimes' => 'NIC Back must be JPG, JPEG, PNG or WEBP.',
            ]
        );
        */
        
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
    
                'cv_file' => [
                    'nullable',
                    'file',
                    'mimes:pdf,doc,docx',
                    'max:5120',
                ],
    
                'nic_front' => [
                    'nullable',
                    'image',
                    'mimes:jpg,jpeg,png,webp',
                    'max:5120',
                ],
    
                'nic_back' => [
                    'nullable',
                    'image',
                    'mimes:jpg,jpeg,png,webp',
                    'max:5120',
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
    
                'cv_file.mimes' => 'CV must be a PDF, DOC or DOCX file.',
                'cv_file.max' => 'CV size must not exceed 5 MB.',
    
                'nic_front.image' => 'NIC Front must be an image.',
                'nic_front.mimes' => 'NIC Front must be JPG, JPEG, PNG or WEBP.',
                'nic_front.max' => 'NIC Front size must not exceed 5 MB.',
    
                'nic_back.image' => 'NIC Back must be an image.',
                'nic_back.mimes' => 'NIC Back must be JPG, JPEG, PNG or WEBP.',
                'nic_back.max' => 'NIC Back size must not exceed 5 MB.',
                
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
            'slug' => $slug,
            'role' => 'candidate',
            'status' => $request->boolean('switch_publish'),
            'active' => 0,
            'password' => Hash::make($plainPassword),
        ]);
        
        // Send SMS
        if($request->mobile){
            SmsHelper::send($request->mobile, "Hi {$request->name},\nYou have successfully registered here,\nEmail: {$request->email}\nPassword: {$plainPassword}\nLogin URL: {$loginURL}\n\nPlease login to your account.\n\nIf you have any questions, feel free to contact us.\n\nThanks,\nTakemeon Team");
        }
        // Send Email to User
        if($request->email){
            $userEmailSent = EmailHelper::sendMail(
                $request->email_address,
                'Welcome to ' . env('APP_NAME'),
                'templates.email.user_registration_message',
                [
                    'user' => $user,
                    'password' => $plainPassword,
                    'otp' => $otp,
                    'loginURL' => $loginURL,
                    'setting' => $setting
                ]
            );
        }    

        $adminEmailSent = EmailHelper::sendMail(
            $setting->email_address,
            'New User Registration - ' . env('APP_NAME'),
            'templates.email.user_registration_message_admin',
            [
                'user' => $user,
                'password' => $plainPassword,
                'otp' => $otp,
                'loginURL' => $loginURL,
                'setting' => $setting
            ]
        );

        // if (!$userEmailSent) {
        //     return response()->json([
        //         'status' => 'error',
        //         'message' => 'if you have not received the email, please check your spam folder or sms, if not contact website admin.'
        //     ], 500);
        // }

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

        return redirect()
            ->route('admin.candidates')
            ->with('success', 'Candidate created successfully.');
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
        $user_role = ['candidate'];

        $districts = District::where('status',1)->get();

        $user = User::with('professionalDetail')
            ->with('detail')
            ->where('id', $id)
            ->where('status', 1)
            ->where('role', 'candidate')
            ->first();

        if (!$user) {
            return redirect()
                ->route('admin.candidates')
                ->with('error', 'Candidate is not defined.');
        }

        $professional = $user->professionalDetail;

        $emp_industries = EmpIndustry::where('status', 1)->get();
        $emp_main_categories = EmpMainCategory::where('status', 1)->get();
        $emp_designations = EmpDesignation::where('status', 1)->get();

        return view(
            'pages.dashboard.candidates.edit',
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
    }

    /**
     * Update the user in the database.
     */
  

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
/*
        $validated = $request->validate(
        [
            'name' => 'required|string|max:255',

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],

            'mobile' => [
                'required',
                'string',
                'max:20',
                Rule::unique('users', 'phone')->ignore($user->id),
            ],

            'phone' => 'nullable|string|max:20',

            'dob' => 'required|date',
            'nic' => 'required|string|max:20',
            'sex' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'district' => 'required|string|max:255',
            'district_cities' => 'required|string|max:255',

            'cv_file' => 'nullable|file|mimes:pdf,doc,docx',
            'nic_front' => 'nullable|image|mimes:jpg,jpeg,png,webp',
            'nic_back' => 'nullable|image|mimes:jpg,jpeg,png,webp',
        ],
        [
            // Name
            'name.required' => 'Candidate name is required.',

            // Email
            'email.required' => 'Email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email address already exists.',

            // Mobile
            'mobile.required' => 'Mobile number is required.',
            'mobile.unique' => 'This mobile number already exists.',
            'mobile.max' => 'Mobile number may not be greater than 20 characters.',

            // Home Phone
            'phone.max' => 'Home phone number may not be greater than 20 characters.',

            // DOB
            'dob.required' => 'Date of birth is required.',
            'dob.date' => 'Please enter a valid date of birth.',

            // NIC
            'nic.required' => 'NIC number is required.',
            'nic.max' => 'NIC number may not be greater than 20 characters.',

            // Gender
            'sex.required' => 'Gender is required.',

            // Address
            'address.required' => 'Address is required.',

            // District
            'district.required' => 'District is required.',

            // City
            'district_cities.required' => 'City is required.',

            // CV
            'cv_file.mimes' => 'CV must be a PDF, DOC or DOCX file.',

            // NIC Front
            'nic_front.image' => 'NIC Front must be an image.',
            'nic_front.mimes' => 'NIC Front must be JPG, JPEG, PNG or WEBP.',

            // NIC Back
            'nic_back.image' => 'NIC Back must be an image.',
            'nic_back.mimes' => 'NIC Back must be JPG, JPEG, PNG or WEBP.',
        ]
    );
    */
    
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
    
                'cv_file' => [
                    'nullable',
                    'file',
                    'mimes:pdf,doc,docx',
                    'max:5120',
                ],
    
                'nic_front' => [
                    'nullable',
                    'image',
                    'mimes:jpg,jpeg,png,webp',
                    'max:5120',
                ],
    
                'nic_back' => [
                    'nullable',
                    'image',
                    'mimes:jpg,jpeg,png,webp',
                    'max:5120',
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
    
                'cv_file.mimes' => 'CV must be a PDF, DOC or DOCX file.',
                'cv_file.max' => 'CV size must not exceed 5 MB.',
    
                'nic_front.image' => 'NIC Front must be an image.',
                'nic_front.mimes' => 'NIC Front must be JPG, JPEG, PNG or WEBP.',
                'nic_front.max' => 'NIC Front size must not exceed 5 MB.',
    
                'nic_back.image' => 'NIC Back must be an image.',
                'nic_back.mimes' => 'NIC Back must be JPG, JPEG, PNG or WEBP.',
                'nic_back.max' => 'NIC Back size must not exceed 5 MB.',
                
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
        //$slug = $this->generateUniqueSlug($request->name);
        //$randomPassword = random_int(100000, 999999);
        //$plainPassword = $request->filled('password')
                            //? $request->password
                            //: (string) random_int(100000, 999999);
        //$loginURL = route('frontend.userlogin');
        //$setting = Setting::first();
        
        //$otp = 'No Any OTP Required';
        //$username = Str::slug($request->name);
        /*
        $userData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $request->mobile,
            'role' => 'candidate',
            'status' => $request->boolean('switch_publish'),
        ];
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
            'password' => Hash::make($plainPassword),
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

        return redirect()
            ->route('admin.candidates')
            ->with('success', 'Candidate updated successfully.');
    }

    /**
     * Delete the user from the database.
     */
    // public function delete($id)
    // {
    //     $user = User::where('id',$id)->where('status',1)->where('role','candidate')->first();  // Find the user by ID
    //     if(!$user){
    //         return redirect()->route('admin.candidates')->with('error', 'Candidate is not defined.');
    //     } // Find the user by ID
    //     $user->delete();  // Delete the user
    //     return redirect()->route('admin.candidates')->with('success', 'Candidate deleted successfully.');
    // }

    public function delete($id)
    {
        $user = User::where('id',$id)
            ->where('status',1)
            ->where('role','candidate')
            ->first();

        if(!$user){
            return response()->json([
                'status' => 'error',
                'message' => 'Candidate is not defined.'
            ], 404);
        }

        $user->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Candidate deleted successfully.',
            'redirect' => route('admin.candidates')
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

    public function changestatus(Request $request, $id)
    {
        if ($request->alertPageId != $id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Candidate ID mismatched'
            ], 400);
        }

        $candidate = User::find($id);

        if (!$candidate) {
            return response()->json([
                'status' => 'error',
                'message' => 'Candidate not found'
            ], 404);
        }

        $candidate->status = $candidate->status ? 0 : 1;
        $candidate->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Candidate status updated successfully'
        ]);
    }

    public function fetchEducation(Request $request,$user_id){
        if ($user_id != $request->user_id) {
            return response()->json([
                'status' => 'error',
                'message' => 'User not is missed matched'
            ], 404);
        }

        $userEducation = UserEducation::where('user_id', $user_id)->get();

        if (!$userEducation) { 
            return response()->json([
                'status' => 'error',
                'message' => 'User Education Datas are Not Found'
            ], 404);
        }else{
            return response()->json([
                'status' => 'success',
                'message' => 'Found the User Educations Data',
                'data' => $userEducation
            ], 200);
        }               
    }


    public function educationForm(Request $request, $user_id)
    {
        $education = null;

        if ($request->education_id) {
            $education = UserEducation::find($request->education_id);
        }

        $html = view(
            'pages.dashboard.candidates.forms.education_form',
            compact('education','user_id')
        )->render();

        return response()->json([
            'status' => true,
            'html' => $html
        ]);
    }

    public function saveEducation(Request $request, $user_id)
    {
        $request->validate([
            'highest_education_level' => 'required',
            'educational_specialization' => 'required',
            'institute_university' => 'required',
            'start_date' => 'required',
        ]);

        UserEducation::create([
            'user_id' => $user_id,
            'highest_education_level' => $request->highest_education_level,
            'educational_specialization' => $request->educational_specialization,
            'institute_university' => $request->institute_university,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
        ]);

        return response()->json([
            'status' => 'success',
            'title' => 'Added the Education',
            'form' => 'education',
            'message' => 'Education added successfully'
        ]);
    }

    public function updateEducation(Request $request, $education_id)
    {
        $request->validate([
            'highest_education_level' => 'required',
            'educational_specialization' => 'required',
            'institute_university' => 'required',
            'start_date' => 'required',
        ]);

        $education = UserEducation::findOrFail($education_id);

        $education->update([
            'highest_education_level' => $request->highest_education_level,
            'educational_specialization' => $request->educational_specialization,
            'institute_university' => $request->institute_university,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
        ]);

        return response()->json([
            'status' => 'success',
            'title' => 'Updated the Education',
            'message' => 'Education updated successfully'
        ]);
    }

    public function deleteEducation($education_id)
    {
        $education = UserEducation::findOrFail($education_id);

        $education->delete();

        return response()->json([
            'status' => true,
            'message' => 'Education deleted successfully'
        ]);
    }

    
    public function fetchPastEmployements(Request $request, $user_id)
    {
        if ($user_id != $request->user_id) {
            return response()->json([
                'status' => 'error',
                'message' => 'User ID mismatch'
            ], 404);
        }

        $userPastEmp = UserPastEmployment::with([
            'designation',
            'industry',
            'category'
        ])
        ->where('user_id', $user_id)
        ->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Found User Past Employments',
            'data' => $userPastEmp
        ]);
    }

    public function getSchools(Request $request, $user_id){
        $schools = null;

        if ($request->user_id == $user_id) {
            $schools = UserSchoolLevel::where('user_id',$user_id)->first();
        }

        return response()->json([
            'status' => true,
            'html' => view(
                'pages.dashboard.candidates.forms.school_level_form',
                compact(
                    'schools',
                    'user_id'
                )
            )->render()
        ]);

    }
    public function saveSchool(Request $request, $user_id)
    {
        $request->validate([
            'specialization' => 'nullable|string|max:255',
            'ol_school'      => 'nullable|string|max:255',
            'ol_year'        => 'nullable|digits:4',
            'al_school'      => 'nullable|string|max:255',
            'al_year'        => 'nullable|digits:4',
        ]);

        UserSchoolLevel::updateOrCreate(
            [
                'user_id' => $user_id
            ],
            [
                'specialization' => $request->specialization,
                'ol_school'      => $request->ol_school,
                'ol_year'        => $request->ol_year,
                'al_school'      => $request->al_school,
                'al_year'        => $request->al_year,
            ]
        );

        return response()->json([
            'status'  => 'success',
            'title'   => 'School Level',
            'form'    => 'schoollevel',
            'message' => 'School Level updated successfully'
        ]);
    }

    
    public function getExpecting(Request $request, $user_id)
    {
        $expecting = UserExpectingArea::where('user_id', $user_id)->first();

        $emp_designations   = EmpDesignation::where('status', 1)->get();
        $emp_industries     = EmpIndustry::where('status', 1)->get();
        $emp_main_categories= EmpMainCategory::where('status', 1)->get();
        $emp_sub_categories = EmpSubCategory::where('status', 1)->get();

        return response()->json([
            'status' => true,
            'html' => view(
                'pages.dashboard.candidates.forms.expecting_form',
                compact(
                    'expecting',
                    'emp_designations',
                    'emp_industries',
                    'emp_main_categories',
                    'emp_sub_categories',
                    'user_id'
                )
            )->render()
        ]);
    }

    public function saveExpecting(Request $request, $user_id)
    {
        $request->validate([
            'job_industry'     => 'nullable|string|max:255',
            'job_type'         => 'nullable|string|max:255',
            'job_role'         => 'nullable|string|max:255',
            'expected_salary'  => 'nullable|string|max:255',
        ]);

        UserExpectingArea::updateOrCreate(
            [
                'user_id' => $user_id
            ],
            [
                'job_industry'    => $request->job_industry,
                'job_type'        => $request->job_type,
                'job_role'        => $request->job_role,
                'designation'     => $request->designation ?? '',
                'expected_salary' => $request->expected_salary,
            ]
        );

        return response()->json([
            'status'  => 'success',
            'title'   => 'Expecting Area',
            'form'    => 'expecting',
            'message' => 'Expected job preferences updated successfully.'
        ]);
    }

    public function getProfessional(Request $request, $user_id)
    {
        $professional = UserProfessionalDetail::where('user_id', $user_id)->first();
        $tagify = [];
        if ($professional && !empty($professional->skills_summary)) {
            $tagify = collect(explode(',', $professional->skills_summary))
                        ->map(function ($item) {
                            return ['value' => trim($item)];
                        })
                        ->values()
                        ->toArray();
        }
        $emp_designations = EmpDesignation::where('status', 1)->get();
        $emp_industries = EmpIndustry::where('status', 1)->get();
        $emp_main_categories = EmpMainCategory::where('status', 1)->get();
    
        return response()->json([
            'status' => true,
            'tagify' => $tagify,
            'html' => view(
                'pages.dashboard.candidates.forms.professional_form',
                compact(
                    'professional',
                    'emp_designations',
                    'emp_industries',
                    'emp_main_categories',
                    'user_id'
                )
            )->render()
        ]);
    }

    public function saveProfessional(Request $request, $user_id)
    {
        $request->validate([
            'total_years_experience' => 'nullable|numeric|min:0|max:50',
            'skills_summary' => 'nullable|string',
            'about_yourself' => 'nullable|string',
            'current_employer' => 'nullable|string|max:255',
            'current_industry' => 'nullable|string|max:255',
            'current_business_function' => 'nullable|string|max:255',
            'designation' => 'nullable|string|max:255',
            'started_in' => 'nullable|date',
            'notice_period_days' => 'nullable|integer',
            'about_current_role' => 'nullable|string',
            'current_salary' => 'nullable|numeric|min:0',
        ]);

        $skills = '';
        if ($request->skills_summary) {

            $tags = json_decode($request->skills_summary, true);

            if (is_array($tags)) {
                $skills = collect($tags)
                    ->pluck('value')
                    ->implode(',');
            }
        }

        UserProfessionalDetail::updateOrCreate(
            [
                'user_id' => $user_id
            ],
            [
                'total_years_experience' => $request->total_years_experience,
                'skills_summary' => $skills,
                'about_yourself' => $request->about_yourself,
                'current_employer' => $request->current_employer,
                'current_industry' => $request->current_industry,
                'current_business_function' => $request->current_business_function,
                'designation' => $request->designation,
                'started_in' => $request->started_in,
                'notice_period_days' => $request->notice_period_days,
                'about_current_role' => $request->about_current_role,
                'current_salary' => $request->current_salary,
            ]
        );

        return response()->json([
            'status' => 'success',
            'title' => 'Professional details',
            'form' => 'professional',
            'message' => 'Professional details updated successfully.'
        ]);
    }

    public function getSubscriptions(Request $request, $user_id)
    {
        $subscription_plans = SubscriptionPlan::where('status',1)->get();

        $subscription = UserSubscription::where('user_id',$user_id)->first();

        return response()->json([
            'status' => true,
            'html' => view(
                'pages.dashboard.candidates.forms.subscriptionpackages_form',
                compact(
                    'subscription_plans',
                    'subscription',
                    'user_id'
                )
            )->render()
        ]);
    }

    public function saveSubscriptionPlan(Request $request, $user_id)
    {
        $request->validate([
            'subscription_plan_id' => 'required',
            'plan_duration' => 'required'
        ]);

        $plan = SubscriptionPlan::findOrFail($request->subscription_plan_id);

        if($request->plan_duration == 'monthly'){
            $amount = $plan->monthly_price;
            $months = 1;
        }
        elseif($request->plan_duration == 'quarterly'){
            $amount = $plan->quarterly_price;
            $months = 3;
        }
        else{
            $amount = $plan->yearly_price;
            $months = 12;
        }

        UserSubscription::updateOrCreate(
            [
                'user_id' => $user_id
            ],
            [
                'subscription_plan_id' => $plan->id,
                'plan_duration' => $request->plan_duration,
                'amount' => $amount,
                'order_id' => 'PROFILE_' . time() . '_' . $user_id,
                'start_date' => now(),
                'end_date' => now()->addMonths($months),
                'status' => 1
            ]
        );
        
        $user = User::findOrFail($user_id);
        if ($user) {
            $user->active = 1;
            $user->save();
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Subscription updated successfully'
        ]);
    }

    public function getSocialLinks(Request $request, $user_id){
        $social_links = null;

        if ($request->user_id == $user_id) {
            $social_links = UserSocialLink::where('user_id',$user_id)->first();
        }

        return response()->json([
            'status' => true,
            'html' => view(
                'pages.dashboard.candidates.forms.social_form',
                compact(
                    'social_links',
                    'user_id'
                )
            )->render()
        ]);

    }

    public function saveSocialLinks(Request $request, $user_id)
    {
        $request->validate([
            'facebook_link'   => 'nullable|url|max:255',
            'linkedin_link'   => 'nullable|url|max:255',
            'github_link'     => 'nullable|url|max:255',
            'instagrame_link' => 'nullable|url|max:255',
            'twitter_link'    => 'nullable|url|max:255',
        ]);

        UserSocialLink::updateOrCreate(
            [
                'user_id' => $user_id
            ],
            [
                'facebook_link'   => $request->facebook_link,
                'linkedin_link'   => $request->linkedin_link,
                'github_link'     => $request->github_link,
                'instagrame_link' => $request->instagrame_link,
                'twitter_link'    => $request->twitter_link,
            ]
        );

        return response()->json([
            'status'  => 'success',
            'title'   => 'Social Links Updated',
            'form'    => 'sociallinks',
            'message' => 'Social links updated successfully'
        ]);
    }

    public function pastemploymentForm(Request $request, $user_id)
    {
        $employment = null;

        if ($request->employment_id) {
            $employment = UserPastEmployment::find($request->employment_id);
        }

        $empDesignations = EmpDesignation::where('status', 1)
            ->orderBy('order')
            ->get();

        $empIndustries = EmpIndustry::where('status', 1)
            ->orderBy('order')
            ->get();

        $empMainCategory = EmpMainCategory::where('status', 1)
            ->orderBy('order')
            ->get();

        return response()->json([
            'status' => true,
            'html' => view(
                'pages.dashboard.candidates.forms.pastemployement_form',
                compact(
                    'employment',
                    'user_id',
                    'empDesignations',
                    'empIndustries',
                    'empMainCategory'
                )
            )->render()
        ]);
    }

    public function savePastEmployment(Request $request, $user_id)
    {
        $request->validate([
            'company_name'      => 'required|string|max:255',
            'designation_id'    => 'required',
            'category_id'       => 'required',
            'start_date'        => 'required',
            'end_date'          => 'required',
        ]);

        UserPastEmployment::create([
            'user_id'            => $user_id,
            'company_name'       => $request->company_name,
            'role'               => $request->designation_id,
            'employee_category'  => $request->category_id,
            'industry'           => $request->industry_id,
            'start_date'         => $request->start_date,
            'end_date'           => $request->end_date,
            'about_role'         => $request->about_role,
        ]);

        return response()->json([
            'status'  => 'success',
            'title'   => 'Past Employment Added',
            'form'    => 'pastemp',
            'message' => 'Past employment added successfully'
        ]);
    }


    public function updatePastEmployment(Request $request, $employment_id)
    {
        $request->validate([
            'company_name'   => 'required|string|max:255',
            'designation_id' => 'required',
            'category_id'    => 'required',
            'start_date'     => 'required',
            'end_date'       => 'required',
        ]);

        $employment = UserPastEmployment::findOrFail($employment_id);

        $employment->update([
            'company_name'      => $request->company_name,
            'role'              => $request->designation_id,
            'employee_category' => $request->category_id,
            'industry'          => $request->industry_id,
            'start_date'        => $request->start_date,
            'end_date'          => $request->end_date,
            'about_role'        => $request->about_role,
        ]);

        return response()->json([
            'status'  => 'success',
            'title'   => 'Past Employment Updated',
            'form'    => 'pastemp',
            'message' => 'Past employment updated successfully'
        ]);
    }

    public function deletePastEmployment($employement_id)
    {
        $employement = UserPastEmployment::findOrFail($employement_id);

        $employement->delete();

        return response()->json([
            'status' => true,
            'message' => 'Past Employement deleted successfully'
        ]);
    }
}

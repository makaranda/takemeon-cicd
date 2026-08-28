<?php

namespace App\Http\Controllers\admin;

use App\Helpers\SmsHelper;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class CustomersController extends Controller
{
       /**
     * Display a listing of the customers.
     */
    public function index()
    {
        $users = User::whereIn('status',[1,0])->where('role','customer')->get();  // Fetch all users
        $user_role = ['customer'];
        return view('pages.dashboard.customers.index', compact('users','user_role'));  // Return the users list view
    }

    /**
     * Show the form for creating a new user.
     */
    public function add()
    {

        $user_role = ['admin', 'customer'];
        return view('pages.dashboard.customers.create',compact('user_role'));  // Return the create user view
    }

    /**
     * Store a newly created user in the database.
     */
    public function save(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'username' => 'required|string|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed'
            //'role' => ['required', Rule::in(['admin', 'customer'])],
        ]);

        $slug = $this->generateUniqueSlug($request->name);
        $randomPassword = random_int(100000, 999999);
        $loginURL = route('frontend.userlogin');

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'username' => $request->username,
            'slug' => $slug,
            'password' => Hash::make($request->password),
            'role' => 'customer',
            'status' => $request->has('switch_publish') && $request->switch_publish == 'on' ? 1 : 0,
        ]);

        return redirect()->route('admin.customers')->with('success', 'Customer created successfully.');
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
        $user_role = ['admin', 'customer'];
        $user = User::where('id',$id)->where('status',1)->where('role','customer')->first();  // Find the user by ID
        if(!$user){
            return redirect()->route('admin.customers')->with('error', 'Customer is not defined.');
        }
        return view('pages.dashboard.customers.edit', compact('user','user_role'));  // Return the edit user view
    }

    /**
     * Update the user in the database.
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);  // Find the user by ID

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id, // Exclude current email from validation
            'username' => 'required|string|max:255|unique:users,username,' . $user->id, // Exclude current username from validation
            //'role' => ['required', Rule::in(['admin', 'customer'])],
            'password' => 'nullable|string|min:8', // Make password nullable, so it's not required if not provided
        ]);

        // Update user details
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'username' => $request->username,
            'role' => 'customer',
            'password' => $request->password ? Hash::make($request->password) : $user->password,
            'status' => $request->has('switch_publish') && $request->switch_publish == 'on' ? 1 : 0,
        ]);

        return redirect()->route('admin.customers')->with('success', 'Customer updated successfully.');
    }

    public function changestatus(Request $request, $id)
    {
        if ($request->alertPageId != $id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Customer ID mismatched'
            ], 400);
        }

        $customer = User::find($id);

        if (!$customer) {
            return response()->json([
                'status' => 'error',
                'message' => 'Customer not found'
            ], 404);
        }

        $customer->status = $customer->status ? 0 : 1;
        $customer->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Customer status updated successfully'
        ]);
    }

    /**
     * Delete the user from the database.
     */
    public function delete($id)
    {
        $user = User::where('id',$id)->where('status',1)->where('role','customer')->first();  // Find the user by ID
        if(!$user){
            return redirect()->route('admin.customers')->with('error', 'Customer is not defined.');
        } // Find the user by ID
        $user->delete();  // Delete the user

        return redirect()->route('admin.customers')->with('success', 'Customer deleted successfully.');
    }
}

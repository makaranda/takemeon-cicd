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

class SubscriptionsController extends Controller
{
    public function index()
    {
        $subscriptionplans = SubscriptionPlan::whereIn('status',[1,0])->get();  // Fetch all users
        return view('pages.dashboard.subscriptions.index', compact('subscriptionplans'));  // Return the users list view
    }

    public function create()
    {

        $subscriptionplans = SubscriptionPlan::where('status',1)->get();

        return view('pages.dashboard.subscriptions.create',compact('subscriptionplans'));  // Return the create user view
    }

    public function store(Request $request)
    {
        $validated = $request->validate(
            [
                'name' => 'required|string|max:255',
                'type' => 'required|string|max:255',
                'monthly_price' => 'required|max:255',
                'quarterly_price' => 'required|max:255',
                'yearly_price' => 'required|max:255',
            ],
            [
                'name.required' => 'Subscription name is required.',

                'type.required' => 'Type address is required.',
                'monthly_price.required' => 'Monthly price is required.',
                'quarterly_price.required' => 'Quarterly price is required.',
                'yearly_price.required' => 'Yearly price is required.',

            ]
        );
		

        /*
        |--------------------------------------------------------------------------
        | Subscription TABLE
        |--------------------------------------------------------------------------
        */

        $user = SubscriptionPlan::create([
            'name' => $request->name,
            'type' => $request->type,
            'monthly_price' => $request->monthly_price,
            'quarterly_price' => $request->quarterly_price,
            'yearly_price' =>  $request->yearly_price,
            'description' =>  $request->description,
            'status' => $request->boolean('switch_publish'),
        ]);

       

        return redirect()
            ->route('admin.subscriptions')
            ->with('success', 'Subscription Plan is created successfully.');

    }

    public function edit($id)
    {

        $subscriptions = SubscriptionPlan::where('id', $id)
            ->where('status', 1)
            ->first();

        if (!$subscriptions) {
            return redirect()
                ->route('admin.subscriptions')
                ->with('error', 'Subscription is not defined.');
        }


        return view(
            'pages.dashboard.subscriptions.edit',
            compact(
                'subscriptions'
            )
        );

    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate(
            [
                'name' => 'required|string|max:255',
                'type' => 'required|string|max:255',
                'monthly_price' => 'required|max:255',
                'quarterly_price' => 'required|max:255',
                'yearly_price' => 'required|max:255',
            ],
            [
                'name.required' => 'Subscription name is required.',
                'type.required' => 'Type is required.',
                'monthly_price.required' => 'Monthly price is required.',
                'quarterly_price.required' => 'Quarterly price is required.',
                'yearly_price.required' => 'Yearly price is required.',
            ]
        );

        $subscription = SubscriptionPlan::find($id);

        if (!$subscription) {
            return redirect()
                ->route('admin.subscriptions')
                ->with('error', 'Subscription Plan not found.');
        }

        $subscription->update([
            'name'              => $request->name,
            'type'              => $request->type,
            'monthly_price'     => $request->monthly_price,
            'quarterly_price'   => $request->quarterly_price,
            'yearly_price'      => $request->yearly_price,
            'description'       => $request->description,
            'status'            => $request->boolean('switch_publish'),
        ]);

        return redirect()
            ->route('admin.subscriptions')
            ->with('success', 'Subscription Plan updated successfully.');
    }

    public function changestatus(Request $request, $id)
    {
        $subscription = SubscriptionPlan::find($id);
        if (!$subscription) {
            return response()->json(['error' => 'Subscription not found.'], 404);
        }

        $subscription->status = !$subscription->status; // Toggle the status
        $subscription->save();
        return redirect()->route('admin.subscriptions')->with('success', 'Subscription status updated successfully.');
        // return response()->json(['success' => 'Subscription status updated successfully.', 'status' => $subscription->status]);
    }

    public function delete($id)
    {
        $subscription = SubscriptionPlan::where('id',$id)->where('status',1)->first();  // Find the user by ID
        if(!$subscription){
            return redirect()->route('admin.subscriptions')->with('error', 'Subscription is not defined.');
        } // Find the user by ID
        $subscription->delete();  // Delete the user

        return redirect()->route('admin.subscriptions')->with('success', 'Subscription deleted successfully.');
    }
}

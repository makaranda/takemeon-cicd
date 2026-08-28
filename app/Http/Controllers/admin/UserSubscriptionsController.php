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
use App\Helpers\SmsHelper;
use App\Helpers\EmailHelper;

class UserSubscriptionsController extends Controller
{
    public function index()
    {
        $usersubscription = UserSubscription::with(['user', 'plan'])
        ->whereIn('status', [1,0])
        ->latest()
        ->get();
        $subscriptionplans = SubscriptionPlan::where('status')->get();  // Fetch all users
        return view('pages.dashboard.usersubscriptions.index', compact('subscriptionplans','usersubscription'));  // Return the users list view
    }

    public function deactivate($id)
    {
        $subscription = UserSubscription::find($id);

        if (!$subscription) {
            return redirect()
                ->route('admin.usersubscriptions')
                ->with('error', 'Subscription not found.');
        }

        // Toggle subscription status
        $newStatus = $subscription->status == 1 ? 0 : 1;

        $subscription->update([
            'status' => $newStatus,
        ]);

        $statusMessage = $newStatus == 1 ? 'Activated' : 'Deactivated';

        // Send SMS
        $smsMessage = "Hi {$subscription->user->name},

    Your subscription has been {$statusMessage} successfully.

    Plan: {$subscription->plan->name}
    Status: {$statusMessage}

    If you have any questions, feel free to contact us.

    Thanks,
    Takemeon Team";

        SmsHelper::send(
            $subscription->user->phone,
            $smsMessage
        );

        // Send Email
        EmailHelper::sendMail(
            $subscription->user->email,
            'Takemeon - Subscription Status ' . $statusMessage,
            'templates.email.admin_feedback_subscription_message',
            [
                'user' => $subscription->user,
                'subscription' => $subscription,
                'statusMessage' => $statusMessage,
                'subject' => 'Takemeon - Subscription Status ' . $statusMessage
            ]
        );

        return redirect()
            ->route('admin.usersubscriptions')
            ->with('success', 'User subscription status updated successfully.');
    }
}

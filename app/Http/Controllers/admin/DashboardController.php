<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\UserSubscription;
use App\Models\VisitorsCount;
use App\Models\Order;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        //echo 'Admin';
        $admin = Auth::user();
        $visitor_counts = VisitorsCount::count() ?? 0;
        $candidate_counts = User::where('role','candidate')->count() ?? 0;
        $company_counts = User::where('role','company')->count() ?? 0;
        $order_counts = Order::where('status','!=','cancel')->count() ?? 0;
        $cancel_order_counts = Order::where('status','==','cancel')->count() ?? 0;
        $subscription_amount = UserSubscription::where('status', 1)
                                        ->whereDate('end_date', '>=', today())
                                        ->sum('amount');

        $subscriptionRevenue = UserSubscription::select(
                DB::raw('MONTH(start_date) as month'),
                DB::raw('SUM(amount) as total')
            )
            ->where('status', 1)
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $months = [];
        $amounts = [];

        for ($i = 1; $i <= 12; $i++) {

            $months[] = date('M', mktime(0,0,0,$i,1));

            $amounts[] = $subscriptionRevenue
                ->where('month', $i)
                ->first()->total ?? 0;
        }

        // $months = $subscriptionRevenue->pluck('month');
        // $amounts = $subscriptionRevenue->pluck('total');                                        

        //$admin = Auth::guard('admin')->user();
        // dd($admin);
       // Redirect to login if user is not an admin
        if (empty($admin) || $admin->role !== 'admin') {
            return redirect()->route('admin.login');
        }

        // Load the admin dashboard view
        return view('pages.dashboard.home.index', compact('visitor_counts','candidate_counts','subscription_amount','company_counts','months','amounts'));
    }
}

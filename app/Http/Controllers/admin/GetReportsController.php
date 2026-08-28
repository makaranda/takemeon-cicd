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
use App\Exports\SubscriptionExport;
use App\Exports\UsersReportExport;
use App\Exports\CandidateReportExport;
use App\Exports\CompanyReportExport;
use Maatwebsite\Excel\Facades\Excel;

class GetReportsController extends Controller
{
    public function subscriptions(Request $request, $search = null)
    {
        if ($search == 'all') {
            $search = null;
        }

        return Excel::download(
            new SubscriptionExport($search),
            'subscriptions_report_' . date('YmdHis') . '.xlsx'
        );
    }
    public function users(Request $request, $search = null)
    {
        if ($search == 'all') {
            $search = null;
        }

        return Excel::download(
            new UsersReportExport($search,'admin'),
            'users_report_' . date('YmdHis') . '.xlsx'
        );
    }
    public function operators(Request $request, $search = null)
    {
        if ($search == 'all') {
            $search = null;
        }

        return Excel::download(
            new UsersReportExport($search,'operator'),
            'operator_report_' . date('YmdHis') . '.xlsx'
        );
    }
    public function candidates(Request $request, $search = null)
    {
        if ($search == 'all') {
            $search = null;
        }

        return Excel::download(
            new CandidateReportExport($search),
            'candidates_report_' . date('YmdHis') . '.xlsx'
        );
    }
    public function companies(Request $request, $search = null)
    {
        if ($search == 'all') {
            $search = null;
        }

        return Excel::download(
            new CompanyReportExport($search),
            'companies_reports_' . date('YmdHis') . '.xlsx'
        );
    }
}

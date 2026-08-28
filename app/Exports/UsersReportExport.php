<?php

namespace App\Exports;

use App\Models\User;
use App\Models\UserDetail;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class UsersReportExport implements FromCollection, WithHeadings
{
    protected $search;
    protected $role;

    public function __construct($search = null, $role = null)
    {
        $this->search = $search;
        $this->role = $role;
    }

    public function collection()
    {
        $query = User::with([
            'detail',
            'professionalDetail'
        ]);
        // $query->whereIn('role',['admin','operator']);
        $query->where('role', $this->role);

        if (!empty($this->search)) {

            $search = $this->search;

            $query->where(function ($q) use ($search) {

                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%")
                    ->orWhere('username', 'LIKE', "%{$search}%")
                    //->orWhere('role', 'LIKE', "%{$search}%")
                    //->whereIn('role',['admin','operator'])

                    ->orWhereHas('detail', function ($detail) use ($search) {
                        $detail->where('mobile', 'LIKE', "%{$search}%")
                               ->orWhere('phone', 'LIKE', "%{$search}%")
                               ->orWhere('state', 'LIKE', "%{$search}%")
                               ->orWhere('city', 'LIKE', "%{$search}%");
                    });
            });
        }

        return $query->get()->map(function ($user) {

            return [
                'Name'            => $user->name,
                'Email'           => $user->email,
                'Username'        => $user->username,
                'Role'            => ucfirst($user->role),

                'Mobile'          => $user->detail->mobile ?? '',
                'Phone'           => $user->detail->phone ?? '',
                'DOB'             => $user->detail->dob ?? '',
                'District'        => $user->detail->district?->name ?? '',
                'City'            => $user->detail->city?->name  ?? '',

                'Current Employer' => $user->professionalDetail->current_employer ?? '',
                'Designation'      => $user->professionalDetail->designation ?? '',
                'Experience'       => $user->professionalDetail->total_years_experience ?? '',

                'Status'          => $user->status ? 'Active' : 'Inactive',

                'Created Date'    => $user->created_at
                    ? $user->created_at->format('Y-m-d H:i:s')
                    : '',
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Name',
            'Email',
            'Username',
            'Role',
            'Mobile',
            'Phone',
            'DOB',
            'District',
            'City',
            'Current Employer',
            'Designation',
            'Experience',
            'Status',
            'Created Date'
        ];
    }
}

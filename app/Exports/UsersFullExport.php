<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Cell\Hyperlink;
use PhpOffice\PhpSpreadsheet\Cell\DataType;

class UsersFullExport implements FromCollection, WithHeadings, WithMapping
{
    /**
    * @return \Illuminate\Support\Collection
    */
    protected $filters;
    public function __construct($filters = [])
    {
        $this->filters = $filters;
    }
    public function collection()
    {
        $query = User::with([
            'detail',
            'userEducation',
            'expectingArea',
            'professionalDetail',
            'schoolLevel',
            'socialLinks',
            'latestPastEmployment'
        ])
        ->where('active', 1)
        ->where('role', 'candidate');

        // SEX FILTER
        if (!empty($this->filters['sex'])) {
            $query->whereHas('detail', function ($q) {
                $q->whereIn('sex', $this->filters['sex']);
            });
        }

        // CATEGORY FILTER (if you have relation)
        if (!empty($this->filters['category_id'])) {
            $query->whereHas('expectingArea', function ($q) {
                $q->whereIn('job_type', $this->filters['category_id']);
            });
        }

        // DISTRICT FILTER
        if (!empty($this->filters['district'])) {
            $query->whereHas('detail', function ($q) {
                $q->where('state', $this->filters['district']);
            });
        }

        // CITY FILTER
        if (!empty($this->filters['district_cities'])) {
            $query->whereHas('detail', function ($q) {
                $q->where('city', $this->filters['district_cities']);
            });
        }

        // JOB ROLE
        if (!empty($this->filters['job_role'])) {
            $query->whereHas('expectingArea', function ($q) {
                $q->where('job_role', $this->filters['job_role']);
            });
        }

        if (!empty($this->filters['salary_range'])) {
            $query->whereHas('expectingArea', function ($q) {
                $q->where('expected_salary', $this->filters['salary_range']);
            });
        }

        // INDUSTRY
        if (!empty($this->filters['job_industry'])) {
            $query->whereHas('expectingArea', function ($q) {
                $q->where('job_industry', $this->filters['job_industry']);
            });
        }

        // SALARY RANGE
        if (!empty($this->filters['amount_from']) && !empty($this->filters['amount_to'])) {
            $query->whereHas('professionalDetail', function ($q) {
                $q->whereBetween('current_salary', [
                    $this->filters['amount_from'],
                    $this->filters['amount_to']
                ]);
            });
        }

        return $query->get();
    }
    public function map($user): array
    {
        return [
            $user->id,
            $user->name,
            $user->email,
            $user->phone,
            //$user->username,
            // $user->role,
            // $user->status,

            $user->detail->mobile ?? '',
            $user->detail->state ?? '',
            $user->detail->city ?? '',
            $user->detail->address ?? '',
            $user->detail->dob ?? '',
            $user->detail->nic ?? '',
            $user->detail->sex ?? '',

            $user->userEducation->highest_education_level ?? '',
            $user->userEducation->institute_university ?? '',

            $user->expectingArea->job_industry ?? '',
            $user->expectingArea->job_role ?? '',
            $user->expectingArea->expected_salary ?? '',

            $user->professionalDetail->total_years_experience ?? '',
            $user->professionalDetail->skills_summary ?? '',
            $user->professionalDetail->current_salary ?? '',

            $user->schoolLevel->ol_school ?? '',
            $user->schoolLevel->al_school ?? '',

            $user->socialLinks->facebook_link ?? '',
            $user->socialLinks->linkedin_link ?? '',

            // 🔥 CLICKABLE DOWNLOAD LINKS
            $this->hyperlink($user->professionalDetail->cv_file ?? null, 'cv', 'Download CV'),
            $this->hyperlink($user->professionalDetail->nic_front ?? null, 'nic', 'Download NIC'),
            $this->hyperlink($user->professionalDetail->nic_back ?? null, 'nic', 'Download NIC'),

            $user->created_at,
        ];
    }


    // public function collection()
    // {
    //     return User::with([
    //         'detail',
    //         'userEducation',
    //         'expectingArea',
    //         'professionalDetail',
    //         'schoolLevel',
    //         'socialLinks',
    //         'latestPastEmployment'
    //     ])->get()->map(function ($user) {

    //         return [
    //             // USER
    //             'ID' => $user->id,
    //             'Name' => $user->name,
    //             'Email' => $user->email,
    //             'Phone' => $user->phone,
    //             'Username' => $user->username,
    //             'Role' => $user->role,
    //             'Status' => $user->status,

    //             // DETAILS
    //             'Mobile' => $user->detail->mobile ?? '',
    //             'State' => $user->detail->state ?? '',
    //             'City' => $user->detail->city ?? '',
    //             'Address' => $user->detail->address ?? '',
    //             'DOB' => $user->detail->dob ?? '',
    //             'NIC' => $user->detail->nic ?? '',
    //             'Sex' => $user->detail->sex ?? '',

    //             // EDUCATION
    //             'Education Level' => $user->userEducation->highest_education_level ?? '',
    //             'Institute' => $user->userEducation->institute_university ?? '',

    //             // EXPECTING AREA
    //             'Job Industry' => $user->expectingArea->job_industry ?? '',
    //             'Job Role' => $user->expectingArea->job_role ?? '',
    //             'Expected Salary' => $user->expectingArea->expected_salary ?? '',

    //             // PROFESSIONAL
    //             'Experience Years' => $user->professionalDetail->total_years_experience ?? '',
    //             'Skills' => $user->professionalDetail->skills_summary ?? '',
    //             'Current Salary' => $user->professionalDetail->current_salary ?? '',

    //             // SCHOOL
    //             'OL School' => $user->schoolLevel->ol_school ?? '',
    //             'AL School' => $user->schoolLevel->al_school ?? '',

    //             // SOCIAL
    //             'Facebook' => $user->socialLinks->facebook_link ?? '',
    //             'LinkedIn' => $user->socialLinks->linkedin_link ?? '',

    //             // FILES (IMPORTANT)
    //             // 'CV File' => $this->fileUrl($user->professionalDetail->cv_file ?? null),
    //             // 'NIC Front' => $this->fileUrl($user->professionalDetail->nic_front ?? null),
    //             // 'NIC Back' => $this->fileUrl($user->professionalDetail->nic_back ?? null),

    //             // 'CV File' => $this->cvUrl($user->professionalDetail->cv_file ?? null),
    //             // 'NIC Front' => $this->nicFrontUrl($user->professionalDetail->nic_front ?? null),
    //             // 'NIC Back' => $this->nicBackUrl($user->professionalDetail->nic_back ?? null),

    //             // 'CV File' => $this->fileLink($user->professionalDetail->cv_file ?? null, 'cv'),
    //             // 'NIC Front' => $this->fileLink($user->professionalDetail->nic_front ?? null, 'nic'),
    //             // 'NIC Back' => $this->fileLink($user->professionalDetail->nic_back ?? null, 'nic'),


    //             'CV File' => '=HYPERLINK("' . $this->fileLink($user->professionalDetail->cv_file ?? null, 'cv') . '","Download CV")',
    //             'NIC Front' => '=HYPERLINK("' . $this->fileLink($user->professionalDetail->nic_front ?? null, 'nic') . '","Download NIC")',
    //             'NIC Back' => '=HYPERLINK("' . $this->fileLink($user->professionalDetail->nic_back ?? null, 'nic') . '","Download NIC")',

    //             // META
    //             'Created At' => $user->created_at,
    //         ];
    //     });
    // }

    private function hyperlink($file, $type, $label)
    {
        if (!$file) return '';

        $url = route('export.file.download', [
            'file' => $file,
            'type' => $type
        ]);

        return '=HYPERLINK("' . $url . '","' . $label . '")';
    }

    // private function fileLink($file, $type)
    // {
    //     if (!$file) return '';

    //     return route('export.file.download', [
    //         'file' => $file,
    //         'type' => $type
    //     ]);
    // }

    public function headings(): array
    {
        return [
            'ID','Name','Email','Phone',
            'Mobile','State','City','Address','DOB','NIC','Sex',
            'Education Level','Institute',
            'Job Industry','Job Role','Expected Salary',
            'Experience Years','Skills','Current Salary',
            'OL School','AL School',
            'Facebook','LinkedIn',
            'CV File','NIC Front','NIC Back',
            'Created At'
        ];
    }

    // private function fileUrl($file)
    // {
    //     if (!$file) return '';

    //     return asset('storage/' . $file);
    // }

    // private function cvUrl($file)
    // {
    //     if (!$file) return '';

    //     return asset('public/assets/frontend/candidates/cv/' . $file);
    // }

    // private function nicFrontUrl($file)
    // {
    //     if (!$file) return '';

    //     return asset('public/assets/frontend/candidates/nic/' . $file);
    // }

    // private function nicBackUrl($file)
    // {
    //     if (!$file) return '';

    //     return asset('public/assets/frontend/candidates/nic/' . $file);
    // }
}

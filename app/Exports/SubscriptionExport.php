<?php

namespace App\Exports;

use App\Models\UserSubscription;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class SubscriptionExport implements FromCollection, WithHeadings
{
    protected $search;

    public function __construct($search = null)
    {
        $this->search = $search;
    }

    public function collection()
    {
        $query = UserSubscription::with(['user', 'plan']);

        if (!empty($this->search) && $this->search != 'all') {

            $query->where(function ($q) {

                $q->whereHas('user', function ($sub) {
                    $sub->where('name', 'like', '%' . $this->search . '%');
                })

                ->orWhereHas('plan', function ($sub) {
                    $sub->where('name', 'like', '%' . $this->search . '%');
                })

                ->orWhere('amount', 'like', '%' . $this->search . '%');
            });
        }

        return $query->get()->map(function ($subscription) {

            return [
                'User Name'         => $subscription->user->name ?? '',
                'Subscription Plan' => $subscription->plan->name ?? '',
                'Amount'            => $subscription->amount,
                'Start Date'        => $subscription->start_date,
                'End Date'          => $subscription->end_date,
                'Status'            => $subscription->status ? 'Active' : 'Inactive',
            ];
        });
    }

    public function headings(): array
    {
        return [
            'User Name',
            'Subscription Plan',
            'Amount',
            'Start Date',
            'End Date',
            'Status',
            'Created Date'
        ];
    }
}

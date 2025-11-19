<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\PlanPrice;
use App\Models\Subscription;
use Illuminate\Support\Carbon;

class PaymentService
{

    public function __construct() {}



    public function index(array $filterData = [], ?int $perPage = null)
    {
        // Implementation for listing payments with filters
        $query = Payment::with('user:id,email,first_name,last_name', 'plan:id,slug,name');

        if (!empty($filterData['status'])) {
            $query->where('status', $filterData['status']);
        }

        if (!empty($filterData['start_date']) && !empty($filterData['end_date'])) {
            $query->whereBetween('created_at', [
                Carbon::parse($filterData['start_date'])->startOfDay(),
                Carbon::parse($filterData['end_date'])->endOfDay()
            ]);
        }

        if (!empty($filterData['plan'])) {
            $planSlug = $filterData['plan'];
            $$query->whereHas('plan', function ($q) use ($planSlug) {
                $q->where('slug', $planSlug);
            });
        }

        if (isset($filterData['search'])) {
            $search = $filterData['search'];
            // user email, first name, last name
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('email', 'like', "%$search%")
                    ->orWhere('first_name', 'like', "%$search%")
                    ->orWhere('last_name', 'like', "%$search%");
            });
        }

        return $perPage ? $query->paginate($perPage) : $query->get();
    }
}

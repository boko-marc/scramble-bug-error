<?php

namespace App\Http\Controllers;

use App\Http\Requests\PaymentIndexRequest;
use App\Services\PaymentService;
use App\Traits\JsonResponseTrait;

class PaymentController extends Controller
{
    use JsonResponseTrait;

    public function index(PaymentIndexRequest $request, PaymentService $paymentService)
    {
        $payments = $paymentService->index($request->validated());

        return $this->success('Payments retrieved successfully', $payments);
    }
}

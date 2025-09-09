<?php

namespace App\Http\Controllers\Api\Order;

use App\Http\Controllers\Controller;
use App\Http\Requests\Order\StoreRequest;
use App\Services\OrderService;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    protected $orderService;

    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    public function __invoke(StoreRequest $request)
    {
        $data = $request->validated();

        return $this->orderService->store($data);
    }
}

<?php

namespace App\Http\Controllers\Api\Order;

use App\Http\Controllers\Controller;
use App\Http\Requests\Order\UpdateRequest;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;

class UpdateController extends Controller
{
    protected $orderService;

    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    public function __invoke($id,UpdateRequest $request)
    {
        $data = $request->validated();

        return $this->orderService->update($id,$data);

    }
}

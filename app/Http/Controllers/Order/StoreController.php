<?php

namespace App\Http\Controllers\Order;

use App\Http\Controllers\Controller;
use App\Http\Requests\Order\StoreRequest;
use App\Services\OrderService;
use App\Services\TagService;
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

        $this->orderService->store($data);

        return redirect()->route('order.index');
    }
}

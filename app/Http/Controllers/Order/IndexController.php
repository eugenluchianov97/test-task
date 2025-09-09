<?php

namespace App\Http\Controllers\Order;

use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Http\Resources\TagResource;
use App\Models\Order;
use App\Models\Tag;
use App\Services\OrderService;
use Illuminate\Http\Request;

class IndexController extends Controller
{
    protected $orderService;

    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    public function __invoke(Request $request)
    {
        $orders = $this->orderService->index($request);

        $tags = TagResource::collection(Tag::all());


        return view('order.index', ['orders' => $orders, 'tags' => $tags]);
    }
}

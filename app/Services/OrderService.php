<?php


namespace App\Services;


use App\Events\OrderUpdate;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Log;


class OrderService
{
    public function index($request){


        $collection = Order::query()->orderBy('created_at','DESC');

        if($request->has('status') && $request->get('status') !== null ){
            $collection =  $collection->where('status',$request->get('status'));
        }

        if($request->has('tags_ids') && $request->get('tags_ids') !== null ){
            $collection =  $collection->whereHas('tags',function($q) use ($request){
                $q->where('tag_id', $request->get('tags_ids'));
            });
        }


        return $collection->paginate(Order::PAGINATE);
    }

    public function store($data){

        $order = Order::create([
            'order_number' => $data['order_number'],
            'status' => 'pending',
            'total_amount' => $data['total_amount']
        ]);

        if(isset($data['tags_ids'])){
            $order->tags()->attach($data['tags_ids']);
        }

       return new OrderResource($order);
    }

    public function update($id , $data){

        $order = Order::findOrFail($id);

        if(isset($data['status'])){
            $order['status'] = $data['status'];
        }

        if(isset($data['tags_ids'])){
            $order->tags()->sync($data['tags_ids']);
        }

        $order->save();

        event(new OrderUpdate($order));

        return new OrderResource($order);
    }

    public function delete(Order $order){
        return $order->delete();
    }

    public function show($order_number){
        $order = Order::where('order_number',$order_number)->firstOrFail();

        return new OrderResource($order);
    }
}

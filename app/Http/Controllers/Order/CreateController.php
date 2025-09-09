<?php

namespace App\Http\Controllers\Order;

use App\Http\Controllers\Controller;
use App\Http\Resources\TagResource;
use App\Models\Tag;
use Illuminate\Http\Request;

class CreateController extends Controller
{

    public function __invoke(Request $request)
    {
        $tags = TagResource::collection(Tag::orderBy('created_at','DESC')->get());

        return view('order.create',['tags' => $tags]);
    }
}

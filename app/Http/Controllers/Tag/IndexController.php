<?php

namespace App\Http\Controllers\Tag;

use App\Http\Controllers\Controller;
use App\Http\Resources\TagResource;
use App\Models\Tag;
use Illuminate\Http\Request;

class IndexController extends Controller
{
    public function __invoke(Request $request)
    {
        $collection = Tag::orderBy('created_at','DESC')->paginate(Tag::PAGINATE);

        $tags = TagResource::collection($collection);

        return view('tag.index', ['tags' => $tags]);
    }
}

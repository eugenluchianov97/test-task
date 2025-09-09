<?php

namespace App\Http\Controllers\Tag;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tag\StoreRequest;
use App\Services\Tag\CreateService;
use App\Services\TagService;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    protected $tagService;

    public function __construct(TagService $tagService)
    {
        $this->tagService = $tagService;
    }


    public function __invoke(StoreRequest $request)
    {
        $data = $request->validated();

        $this->tagService->store($data);

        return redirect()->route('tag.index');
    }
}

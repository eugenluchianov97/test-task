<?php


namespace App\Services;


use App\Models\Tag;

class TagService
{

    public function store($data){
       return Tag::create([
           'name' => $data['name'],
           'slug' => $data['name']
       ]);
    }

    public function delete(Tag $tag){
        return $tag->delete();
    }

}

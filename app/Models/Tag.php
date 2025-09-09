<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Tag extends Model
{
    use HasFactory;

    protected $guarded = false;

    const PAGINATE = 10;
    const API_PAGINATE = 10;

    public function setSlugAttribute($name){
        $slug = Str::slug($name);
        $counter = 1;

        while (self::where('slug', $slug)->exists()) {
            $slug = $slug . '-' . $counter++;
        }

        $this->attributes['slug'] = $slug;
    }

    public function orders()
    {
        return $this->belongsToMany(Order::class,'order_tags');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class Order extends Model
{
    use HasFactory , SoftDeletes;

    const PAGINATE = 10;
    const API_PAGINATE = 10;

    protected $guarded = false;



    public function tags()
    {
        return $this->belongsToMany(Tag::class,'order_tags');
    }


}

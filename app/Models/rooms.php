<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class rooms extends Model
{
    //
     protected $fillable = [
        "type_room",
        "count_bed",
        "price_room",
        "status",
    ] ;

     public function booking(){
    return $this->hasMany(booking::class);
   }
}

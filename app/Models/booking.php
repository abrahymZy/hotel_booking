<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class booking extends Model
{
     protected $fillable =['id_clint','id_room','date_booking'];


     public function clints (){
    return $this->belongsTo(clints::class,'id_clint');
   }
     public function rooms(){
    return $this->belongsTo(rooms::class,'id_room');
   }
}

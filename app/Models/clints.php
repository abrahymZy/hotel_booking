<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class clints extends Model
{
     protected $fillable =[
      'name_clint',
      'phone_clint',
      'count_clint',
      'type_pay',
   ];
     public function booking(){
    return $this->hasMany(booking::class);
   }
}

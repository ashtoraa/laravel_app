<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Property extends Model
{

  use HasFactory;
     protected $fillable = [
        'type', 'location', 'price', 'badroom', 'bathroom', 'area', 'status', 'user_id'
    ];


       public function user() {
    return $this->belongsTo(User::class);
}
public function images  () {
    return $this->hasMany(Image::class,'Property_id');
}
public function messages  () {
  return $this->hasMany(Messages::class, 'Property_id');
}
public function detailed_locations()
{
    return $this->hasOne(DetailedLocation::class,'property_id');
}

}

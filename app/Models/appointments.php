<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;




class appointments extends Model
{
    use HasFactory;

   protected $fillable = ['name', 'phone', 'service', 'date', 'time'];


    public function user()
    {
        return $this->hasOne(user::class);
    }

    public function staff()
    {
        return $this->hasOne(staff::class, 'id');
    }
    public function services()
    {
        return $this->hasMany(services::class);
    }
}

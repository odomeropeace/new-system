<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
     public $timestamps = false;


     protected $fillable = [
    'user_id',
    'description',
    'type',
    'ip_address',
    'user_agent',
    // Add other fields you want to allow mass assignment
];
}



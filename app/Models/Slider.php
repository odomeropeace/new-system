<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    protected $table = 'sliders';
    protected $primaryKey = 'id';
    public $timestamps = true;
    
    protected $fillable = [
        'title',
        'description',
        'image',
        'link',
        'status'
    ];
}

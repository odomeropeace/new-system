<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $table = 'pages';
    protected $primaryKey = 'id';
    public $timestamps = true;
    
    protected $fillable = [
        'id',
        'title',
        'slug',
        'content',
        'image',
        'status'
    ];
}

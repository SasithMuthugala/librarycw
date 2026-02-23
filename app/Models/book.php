<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'isbn',
        'copies_total',
        'copies_available',
    ];

    protected $casts = [
        'copies_total' => 'integer',
        'copies_available' => 'integer',
    ];

 
}

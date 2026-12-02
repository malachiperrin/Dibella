<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $fillable = [
        'path',
        'original_name',
        'size_bytes',
        'mime',
        'width',
        'height',
        'dpi',
    ];
}

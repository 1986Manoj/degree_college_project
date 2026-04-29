<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomBackground extends Model
{
    protected $table = 'custom_backgrounds';

    protected $fillable = [
        'file_path',
        'uploaded_by',
    ];
}

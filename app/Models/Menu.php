<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    // Define the table name (optional if it matches the model name)
    protected $table = 'menu';

    // Allow mass assignment for these fields
    protected $fillable = [
        'main_menu',
        'sub_menu',
        'slug',
        'status',
        'plateform',
        'status'
    ];
}

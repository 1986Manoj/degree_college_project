<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserPermission extends Model
{
    use HasFactory;

    // Define the table name (optional if it matches the model name)
    protected $table = 'user_permissions';

    // Allow mass assignment for these fields
    protected $fillable = [
        'post',
        'main_menu',
        'sub_menu',
        'slug',
        'plateform',
        'status'
    ];

    // Cast status to boolean
    protected $casts = [
        'status' => 'boolean',
    ];
}

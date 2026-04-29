<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StaffConfiguration extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'slug', 'department', 'active_status'];
}

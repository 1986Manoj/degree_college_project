<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FeeType extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
    'fees_name', 
    'fees_slug', 
    'fees_type', 
    'status',
    'for_months',
    'for_student',
    'for_classes',
    'session'];
    protected $guarded = [];
    protected $dates = ['deleted_at'];
}


<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FeeConfiguration extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['fees_name', 'fees_slug', 'fees_type', 'status'];
    protected $guarded = [];
    protected $dates = ['deleted_at'];
}

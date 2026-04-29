<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Notification extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'notifications';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'notification_for',
        'title',
        'message',
        'image',
        'date_of_active',
        'created_by',
        'for_class',
        'for_section',
        'created_at',
        'deleted_at',
        'recp_ids',
    ];

    protected $casts = [
        'recp_ids' => 'array', // Automatically cast to and from array
    ];
}

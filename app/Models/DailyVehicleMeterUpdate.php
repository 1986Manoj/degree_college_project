<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyVehicleMeterUpdate extends Model
{
    use HasFactory;

    protected $table = 'daily_vehicle_meter_update';

    protected $fillable = [
        'vehicle_no',
        'opening_km_reading',
        'opening_fuel_reading',
        'closing_km_reading',
        'closing_fuel_reading',
        'is_fuel_fielled_today',
        'fuel_filled',
        'fuel_fill_mtr_reading_pic',
        'fuel_filled_recpt_pic',
        'opening_meter_pic',
        'closing_meter_pic',
        'average',
        'today_fuel_consumption',
        'fuel_filled_quantity',
        'fuel_rate_per_ltr',
        'datetime',
        'created_by',
        'km_reading_at_fill'
    ];

    protected $casts = [
        'datetime' => 'datetime',
        'curr_km_reading' => 'decimal:2',
        'curr_fuel_reading' => 'decimal:2',
        'average' => 'decimal:2',
        'km_reading_at_fill' => 'decimal:2',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}

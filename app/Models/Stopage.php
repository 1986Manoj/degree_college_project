<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Vehicle;
class Stopage extends Model
{
    use HasFactory;

    protected $fillable = ['route', 'stopage_name', 'distance', 'charges', 'slug','time','session'];
   // Define a method to fetch unique routes
   public static function uniqueRoutes()
   {
       return Stopage::distinct()->pluck('route');
   }
}

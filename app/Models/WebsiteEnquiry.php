<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebsiteEnquiry extends Model
{
    use HasFactory;

    protected $table = 'website_enquiry';

    protected $fillable = [
        'gurdian_name',
        'contact_no',
        'child_name',
        'child_class',
        'message',
    ];
}

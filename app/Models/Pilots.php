<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pilots extends Model
{
    
    protected $fillable = ['first_name', 'last_name', 'date_of_birth', 'address'];
    /** @use HasFactory<\Database\Factories\PilotsFactory> */
    use HasFactory;


}

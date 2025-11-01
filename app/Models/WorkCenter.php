<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkCenter extends Model
{
    use HasFactory;

    protected $table = 'work_centers';
    protected $fillable = [
        'work_center',
        // Add any other fillable fields here
    ];
}

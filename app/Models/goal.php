<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class goal extends Model
{
    // use HasFactory;
    public $timestamps = true;
    protected $table = 'goals';

    // khai bao cac cot nao can insert hoac update vao 
    protected $fillable = [
        'title',
        'description',
        'total_work_days',
        'total_money',
        'target_work_days'
    ];
    
    
}

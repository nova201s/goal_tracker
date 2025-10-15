<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GoalDone extends Model
{
 
    protected $table = 'goal_dones';

    protected $fillable = [
        'title',
        'description',
        'total_work_days',
        'total_money',
        'target_work_days',
    ];   //
}

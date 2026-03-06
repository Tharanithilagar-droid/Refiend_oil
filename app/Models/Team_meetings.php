<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Team_meetings extends Model
{
    use HasFactory;
    protected $fillable = ['emp_id', 'user_type', 'time', 'date', 'platform', 'meeting_link', 'msg', 'status'];
}

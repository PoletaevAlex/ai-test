<?php

namespace App\Models\Objects\Expertise;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExpertAppointment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'expert_id',
        'object_id',
        'user_id',
        'appointment_date'
    ];
}

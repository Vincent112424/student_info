<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentInfo extends Model
{
    protected $fillable = [
        'name',
        'two_by_two_id',
        'birthdate',
        'email_address',
        'image',
    ];

    protected $casts = [
        'birthdate' => 'date',
    ];
}

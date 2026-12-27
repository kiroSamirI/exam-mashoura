<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Exam extends Model
{
    use HasFactory  , LogsActivity ;

    protected $fillable = [
        "name",
        "minutes",
        "active"
    ];

    public function questions()
    {
        return $this->hasMany(Question::class);
    }

    public function userExam()
    {
        return $this->belongsToMany(User::class , "exam_users");
    }

    public function getActivitylogOptions() : LogOptions
    {
        return LogOptions::defaults()
            ->logAll();
    }
}

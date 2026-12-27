<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Question extends Model
{
    use HasFactory , LogsActivity;
    protected $fillable = [
        "question",
        "question_type",
        "exam_id",
    ];

    public function answers(){
        return $this->hasMany(Answer::class);
    }
    public function getActivitylogOptions() : LogOptions
    {
        return LogOptions::defaults()
            ->logAll();
    }
}

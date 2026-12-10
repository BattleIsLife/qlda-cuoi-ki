<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Report extends Model
{
    protected $table = "report";

    protected $fillable = [
        'chapter_id',
        'user_id',
        'description',
        'is_solved'
    ];

    public function userReported()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function chapterReported()
    {
        return $this->belongsTo(Chapter::class, 'chapter_id');
    }
}

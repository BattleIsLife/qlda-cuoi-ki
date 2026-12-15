<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeriesReport extends Model
{
    protected $table = "series_report";

    protected $fillable = [
        'series_id',
        'user_id',
        'description',
        'is_solved'
    ];

    public function userReported()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function seriesReported()
    {
        return $this->belongsTo(Series::class, 'series_id');
    }
}

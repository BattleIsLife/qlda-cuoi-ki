<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FictionReport extends Model
{
    protected $table = "fiction_report";

    protected $fillable = [
        'fiction_id',
        'user_id',
        'description',
        'is_solved'
    ];

    public function userReported()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function fictionReported()
    {
        return $this->belongsTo(Fiction::class, 'fiction_id');
    }
}

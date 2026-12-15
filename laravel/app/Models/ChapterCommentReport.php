<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChapterCommentReport extends Model
{
    protected $table = "chapter_comment_report";

    protected $fillable = [
        'comment_id',
        'user_id',
        'description',
        'is_solved'
    ];

    public function userReported()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function commentReported()
    {
        return $this->belongsTo(ChapterComment::class, 'comment_id');
    }
}

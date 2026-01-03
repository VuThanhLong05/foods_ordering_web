<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $fillable = [
        'review_id',
        'comment',
        'up_votes',
        'down_votes'
    ];
    public function review()
    {
        return $this->belongsTo(Review::class);
    }
}

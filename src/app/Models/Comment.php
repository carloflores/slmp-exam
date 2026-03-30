<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

#[Fillable(['post_id', 'name', 'email', 'body'])]
class Comment extends Model
{

    protected $fillable = [
        'post_id',
        'name',
        'email',
        'body'
    ];

    public function post()
    {
        return $this->belongsTo(Post::class);
    }
}

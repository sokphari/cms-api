<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;
     protected $fillable = ['post_id', 'user_id', 'name', 'email', 'content', 'status'];

    // Relationship: Comment belongs to Post
    public function post()
    {
        return $this->belongsTo(Post::class);
    }

    // Relationship: Comment belongs to User (optional)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

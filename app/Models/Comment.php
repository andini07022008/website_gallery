<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $fillable = [
        'gallery_id',
        'name',
        'email',
        'comment',
        'is_approved'
    ];

    protected $casts = [
        'is_approved' => 'boolean',
    ];

    public function gallery()
    {
        return $this->belongsTo(Gallery::class);
    }

    public function replies()
    {
        return $this->hasMany(Reply::class);
    }

    public function approvedReplies()
    {
        return $this->hasMany(Reply::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    protected $fillable = [
        'title',
        'filename',
        'filepath'
    ];

    public const UPLOAD_PATH = 'uploads/videos';
}

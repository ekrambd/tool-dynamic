<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'meta_title',
        'meta_description',
        'primary_keyword',
        'excerpt',
        'content',
        'related_tool_slug',
        'is_published',
    ];

    protected $casts = [
        'is_published' => 'boolean',
    ];
}

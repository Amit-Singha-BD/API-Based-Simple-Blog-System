<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Post extends Model {
    use HasFactory;

    protected $fillable = [
        "title",
        "author",
        "status",
        "category_id",
        "image",
        "description"
    ];

    public function category(){
        return $this->belongsTo(Category::class, 'category_id');
    }
}
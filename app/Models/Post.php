<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Post extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'description', 'image', 'notification', 'user_fk', 'category_fk', 'views'];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_fk', 'id');
    }

    public function favoritedBy()
    {
        return $this->belongsToMany(User::class, 'favorite_posts', 'post_fk', 'user_fk');
    }

}

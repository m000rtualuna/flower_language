<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'description', 'is_read', 'user_id', 'post_id'];

    protected static function booted(): void
    {
        static::created(function (Notification $notification) {
            $keepIds = static::where('user_id', $notification->user_id)
                ->orderByDesc('created_at')
                ->limit(3)
                ->pluck('id');

            static::where('user_id', $notification->user_id)
                ->whereNotIn('id', $keepIds)
                ->delete();
        });
    }
}

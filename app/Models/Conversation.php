<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Conversation extends Model
{
    protected $guarded = [];

    public function users()
    {
        return $this->belongsToMany(User::class);
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public static function between($user1, $user2)
    {
        return self::whereHas('users', function ($q) use ($user1) {
            $q->where('user_id', $user1);
        })
            ->whereHas('users', function ($q) use ($user2) {
                $q->where('user_id', $user2);
            })
            ->first();
    }
}

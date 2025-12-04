<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserNotification extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'title',
        'message',
        'read_at',
        'is_read',
        'type',
        'data'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'read_at' => 'datetime',
        'data' => 'array',
        'is_read' => 'boolean'
    ];

    /**
     * Get the user that owns the notification.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

public function userNotifications()
{
    return $this->hasMany(UserNotification::class, 'user_id'); 
}

public function notifications()
{
    return $this->hasMany(UserNotification::class, 'user_id');
}

public function reporterNotifications()
{
    return $this->hasMany(UserNotification::class, 'user_id')
                ->where('role', 'reporter');
}

public function officerNotifications()
{
    return $this->hasMany(UserNotification::class, 'user_id')
                ->where('role', 'officer');
}

public function adminNotifications()
{
    return $this->hasMany(UserNotification::class, 'user_id')
                ->where('role', 'admin');
}

public function unreadNotifications()
{
    return $this->userNotifications()->where('is_read', false);
}

}


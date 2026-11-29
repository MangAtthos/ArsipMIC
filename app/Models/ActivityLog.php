<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class ActivityLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'username',
        'role',
        'action',
        'ip_address',
        'user_agent',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Record a login or logout event.
     */
    public static function record(?User $user, string $action, Request $request): self
    {
        return self::create([
            'user_id' => $user?->id,
            'name' => $user?->name ?? 'Pengguna',
            'username' => $user?->username ?? '-',
            'role' => $user?->role ?? 'tamu',
            'action' => $action,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);
    }
}

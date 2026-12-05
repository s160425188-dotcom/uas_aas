<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    public $timestamps = false;
    protected $fillable = ['user_id', 'event', 'ip_address', 'user_agent', 'context'];
    protected $casts = ['context' => 'array'];

    /** [OWASP A09] Catat event keamanan penting. Jangan pernah menyimpan password/token di $context. */
    public static function record(string $event, ?int $userId = null, array $context = []): void
    {
        static::create([
            'user_id'    => $userId,
            'event'      => $event,
            'ip_address' => request()->ip(),
            'user_agent' => substr((string) request()->userAgent(), 0, 255),
            'context'    => $context,
        ]);
    }
}
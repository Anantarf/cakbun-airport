<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * @mixin Builder
 */
class ContactMessage extends Model
{
    public const STATUS_LABELS = [
        'new' => 'Baru Diterima',
        'read' => 'Sedang Ditinjau',
        'replied' => 'Ditindaklanjuti',
    ];

    protected $fillable = [
        'ticket_code',
        'name',
        'email',
        'phone',
        'subject',
        'message',
        'status',
        'submitted_at',
    ];

    protected function casts(): array
    {
        return [
            'submitted_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (ContactMessage $message): void {
            if (blank($message->ticket_code)) {
                $message->ticket_code = static::generateTicketCode();
            }
        });
    }

    public static function generateTicketCode(): string
    {
        $year = now()->format('Y');

        do {
            $code = sprintf('CBN-%s-%04d', $year, random_int(1000, 9999));
        } while (static::where('ticket_code', $code)->exists());

        return $code;
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? 'Baru Diterima';
    }
}

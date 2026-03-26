<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $chat_id
 * @property string $role
 * @property string $content
 * @property-read Carbon|null $created_at
 * @property-read Carbon|null $updated_at
 * @property-read Chat|null $chat
 */
class Message extends Model
{
    protected $fillable = ['chat_id', 'role', 'content'];

    protected static function booted(): void
    {
        static::created(function (Message $message) {
            $message->chat?->touch();
        });
    }

    /** @return BelongsTo<Chat, $this> */
    public function chat(): BelongsTo
    {
        return $this->belongsTo(Chat::class);
    }
}

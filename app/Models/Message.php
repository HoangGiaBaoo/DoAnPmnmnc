<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Message extends Model
{
    protected $fillable = ['customer_id', 'sender_id', 'body', 'read_at'];

    protected function casts(): array
    {
        return ['read_at' => 'datetime'];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function isFromCustomer(): bool
    {
        return $this->sender_id === $this->customer_id;
    }

    public function scopeFromCustomer(Builder $query): void
    {
        $query->whereColumn('sender_id', 'customer_id');
    }

    public function scopeFromAdmin(Builder $query): void
    {
        $query->whereColumn('sender_id', '!=', 'customer_id');
    }
}

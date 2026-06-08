<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Received extends Model
{
    use HasFactory;

    protected $table = 'received';

    protected $fillable = [
        'procurement_id',
        'user_id',
        'timestamp',
    ];

    protected $casts = [
        'timestamp' => 'datetime',
    ];

    /**
     * Get the procurement that was received
     */
    public function procurement(): BelongsTo
    {
        return $this->belongsTo(Procurement::class);
    }

    /**
     * Get the employee user who marked it as received
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

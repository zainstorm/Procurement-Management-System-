<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Completed extends Model
{
    use HasFactory;

    protected $table = 'completed';

    protected $fillable = [
        'procurement_id',
        'user_id',
        'timestamp',
    ];

    protected $casts = [
        'timestamp' => 'datetime',
    ];

    /**
     * Get the procurement that was completed
     */
    public function procurement(): BelongsTo
    {
        return $this->belongsTo(Procurement::class);
    }

    /**
     * Get the admin user who marked it as completed
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

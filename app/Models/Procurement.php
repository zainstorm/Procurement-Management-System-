<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Procurement extends Model
{
    use HasFactory;

    protected $table = 'procurement';

    protected $fillable = [
        'type',
        'department_id',
        'user_id',
        'description',
    ];

    /**
     * Get the user who created this procurement
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the department for this procurement
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Get the completed record for this procurement
     */
    public function completed(): HasOne
    {
        return $this->hasOne(Completed::class);
    }

    /**
     * Get the received record for this procurement
     */
    public function received(): HasOne
    {
        return $this->hasOne(Received::class);
    }

    /**
     * Check if procurement is completed
     */
    public function isCompleted(): bool
    {
        // If relationship is already loaded, use it
        if ($this->relationLoaded('completed')) {
            return $this->completed !== null;
        }
        // Otherwise, check database directly
        return $this->completed()->exists();
    }

    /**
     * Check if procurement is received
     */
    public function isReceived(): bool
    {
        // If relationship is already loaded, use it
        if ($this->relationLoaded('received')) {
            return $this->received !== null;
        }
        // Otherwise, check database directly
        return $this->received()->exists();
    }
}

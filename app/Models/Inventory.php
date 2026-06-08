<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Inventory extends Model
{
    use HasFactory;

    protected $table = 'inventory';

    protected $fillable = [
        'product_name',
        'description',
        'type',
        'stock',
    ];

    /**
     * Get the department for this inventory item
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }
}

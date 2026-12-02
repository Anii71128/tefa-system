<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Production extends Model
{
    protected $fillable = [
        'order_item_id',
        'product_id',
        'guru_id',
        'quantity',
        'production_date',
        'status',
        'progress',
        'notes',
        'final_result_file',
    ];

    protected $casts = [
        'production_date' => 'date',
    ];

    public function orderItem(): BelongsTo
    {
        return $this->belongsTo(OrderItem::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function guru(): BelongsTo
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    /**
     * Semua penugasan siswa dalam satu produksi.
     */
    public function productionStudents(): HasMany
    {
        return $this->hasMany(ProductionStudent::class);
    }
}

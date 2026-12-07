<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FarmerApplication extends Model
{
    public const STATUS_PENDING  = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    protected $table = 'farmer_applications';
    protected $primaryKey = 'id_application';
    public $timestamps = true;

    protected $fillable = [
        'id_user',
        'status',
        'whatsapp_number',
        'address',
        'farm_name',
        'farm_location',
        'farm_description',
        'farm_photo',
        'rejection_reason',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
    ];

    /** Customer yang mengajukan. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    /** Admin yang memverifikasi (null selama masih pending). */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'reviewed_by', 'id_admin');
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }
}

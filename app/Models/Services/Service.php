<?php

namespace App\Models\Services;

use App\Models\Catalogs\ServiceType;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model
{
    use SoftDeletes;

    protected $table = "services";
    protected $fillable = [
        'id',
        'service_type_id',
        'title',
        'expires_at',
        'adder',
        'editor',
    ];

    protected $hidden = [
        'adder',
        'editor',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    protected $dates = ['expires_at'];

    public function serviceTypeInfo(): BelongsTo
    {
        return $this->belongsTo(ServiceType::class, 'service_type_id');
    }

    public function serviceFieldValues()
    {
        return $this->hasMany(ServiceFieldValue::class);
    }

    public function allInvoices()
    {
        return $this->hasMany(Invoice::class, 'service_id')->orderByDesc('payment_date');
    }

    public function getUsedIns()
    {
        return $this->hasMany(UsedIn::class, 'service_id')->orderBy('name');
    }

    public function getSumInvoicesAmountAttribute()
    {
        return $this->allInvoices()->sum("amount");
    }

    public function adderInfo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'adder');
    }

    public function editorInfo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'editor');
    }
}

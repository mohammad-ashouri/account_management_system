<?php

namespace App\Models;

use App\Models\Catalogs\Bank;
use App\Models\Services\Invoice;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class BankAccount extends Model
{
    use SoftDeletes;

    protected $table = "bank_accounts";
    protected $fillable = [
        'id',
        'bank_id',
        'card_number',
        'account_number',
        'shaba',
        'cvv2',
        'expiration_date',
        'password',
        'amount',
        'delivered_to',
        'status',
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

    public function getDeliveredToInfoAttribute(): string
    {
        return $this->deliverInfo->name;
    }

    public function deliverInfo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'delivered_to');
    }

    public function allInvoices()
    {
        return $this->hasMany(Invoice::class, 'bank_account_id');
    }

    public function getSumInvoicesAmountAttribute()
    {
        return $this->allInvoices()->sum("amount");
    }

    public function getRemainingAmountAttribute()
    {
        return $this->amount - $this->allInvoices()->sum("amount");
    }

    public function adderInfo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'adder');
    }

    public function editorInfo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'editor');
    }

    public function bankInfo(): BelongsTo
    {
        return $this->belongsTo(Bank::class, 'bank_id');
    }
}

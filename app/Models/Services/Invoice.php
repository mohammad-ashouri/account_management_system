<?php

namespace App\Models\Services;

use App\Models\BankAccount;
use App\Models\Catalogs\Bank;
use App\Models\File;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Invoice extends Model
{
    use SoftDeletes;
    protected $table = "invoices";
    protected $fillable = [
        'id',
        'service_id',
        'bank_account_id',
        'amount',
        'payment_date',
        'description',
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

    public function serviceInfo(): BelongsTo
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    public function bankAccountInfo(): BelongsTo
    {
        return $this->belongsTo(BankAccount::class, 'bank_account_id');
    }

    public function attachmentFile(): BelongsTo
    {
        return $this->belongsTo(File::class, 'id', 'model_id')
            ->where('type', 'invoice_attachment')
            ->where('model', Invoice::class)
            ->orderByDesc('id');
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

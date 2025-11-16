<?php

namespace App\Livewire\BankAccounts;

use App\Models\BankAccount;
use Illuminate\View\View;
use Livewire\Component;

class Invoices extends Component
{
    public BankAccount $bank_account;

    public $page_title = '';

    /**
     * Mount the component
     * @param $bank_account_id
     * @return void
     */
    public function mount($bank_account_id): void
    {
        $this->bank_account = BankAccount::findOrFail($bank_account_id);
        $this->page_title = "فاکتورهای حساب بانک {$this->bank_account->bankInfo->name} با شماره کارت {$this->bank_account->card_number}";
    }

    /**
     * Render the component
     * @return View
     */
    public function render(): View
    {
        return view('livewire.bank-accounts.invoices')
            ->title($this->page_title);
    }
}

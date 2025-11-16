<?php

namespace App\Livewire\BankAccounts;

use App\Models\BankAccount;
use App\Models\Catalogs\Bank;
use App\Models\Catalogs\Cycle;
use App\Models\User;
use Illuminate\Foundation\Application;
use Illuminate\View\View;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Maatwebsite\Excel\Excel;
use Morilog\Jalali\Jalalian;
use Spatie\Permission\Models\Role;

#[Title('مدیریت حساب های بانکی | صفحه اصلی')]
class Index extends Component
{
    public BankAccount $bank_account;

    public $bank_account_id;

    #[Validate('required|exists:banks,id')]
    public $bank;

    #[Validate('required|integer|digits:16')]
    public $card_number;

    #[Validate('nullable|integer|digits:16')]
    public $account_number;

    #[Validate('nullable|integer|digits:24')]
    public $shaba;

    #[Validate('nullable|string|max_digits:12')]
    public $password;

    #[Validate('required|integer|min_digits:3|max_digits:4')]
    public $cvv2;

    #[Validate('required|string|max:7|date_format:Y/m')]
    public $expiration_date;

    #[Validate('required|numeric|min:1000')]
    public $amount;

    public $words;

    #[Validate('required|exists:users,id')]
    public $delivered_to;

    #[Validate('nullable|string|max:255')]
    public $description;

    #[Validate('nullable|boolean')]
    public $status;

    /**
     * Convert amount to string after updated value
     * @param $value
     * @return void
     */
    public function updatedAmount($value): void
    {
        $this->words = convertNumbersToPersianWords($value);
    }

    /**
     * Store the bank account
     * @return void
     */
    public function store(): void
    {
        $this->validate();

        $bank_account = new BankAccount();
        $bank_account->bank_id = $this->bank;
        $bank_account->card_number = $this->card_number;
        $bank_account->account_number = $this->account_number;
        $bank_account->shaba = $this->shaba;
        $bank_account->password = $this->password;
        $bank_account->cvv2 = $this->cvv2;
        $bank_account->expiration_date = $this->expiration_date;
        $bank_account->amount = $this->amount;
        $bank_account->delivered_to = $this->delivered_to;
        $bank_account->description = $this->description;
        $bank_account->adder = auth()->user()->id;
        $bank_account->save();

        $this->reset();
        $this->dispatch('close-modal', 'create');
        $this->dispatch('show-notification', 'success-notification');
        $this->dispatch('refreshTable');
    }

    /**
     * Get data before opened edit modal
     * @param $id
     * @return void
     */
    #[On('get_data')]
    public function get_data($id): void
    {
        if (!auth()->user()->can('مدیریت حساب های بانکی | ویرایش حساب')) {
            abort(403, 'دسترسی غیرمجاز');
        }

        $bank_account = BankAccount::findOrFail($id);
        $this->bank_account_id = $bank_account->id;
        $this->bank = $bank_account->bank_id;
        $this->card_number = $bank_account->card_number;
        $this->account_number = $bank_account->account_number;
        $this->shaba = $bank_account->shaba;
        $this->password = $bank_account->password;
        $this->cvv2 = $bank_account->cvv2;
        $this->expiration_date = $bank_account->expiration_date;
        $this->amount = $bank_account->amount;
        $this->delivered_to = $bank_account->delivered_to;
        $this->description = $bank_account->description;
        $this->status = $bank_account->status;
        $this->words = convertNumbersToPersianWords($this->amount);
    }

    /**
     * Edit bank account
     * @return void
     */
    public function edit(): void
    {
        $this->validate();
        $this->validate([
            'bank_account_id' => 'required|exists:bank_accounts,id'
        ]);
        $bank_account = BankAccount::findOrFail($this->bank_account_id);
        $bank_account->bank_id = $this->bank;
        $bank_account->card_number = $this->card_number;
        $bank_account->account_number = $this->account_number;
        $bank_account->shaba = $this->shaba;
        $bank_account->password = $this->password;
        $bank_account->cvv2 = $this->cvv2;
        $bank_account->expiration_date = $this->expiration_date;
        $bank_account->amount = $this->amount;
        $bank_account->delivered_to = $this->delivered_to;
        $bank_account->description = $this->description;
        $bank_account->status = $this->status;
        $bank_account->editor = auth()->user()->id;
        $bank_account->save();

        $this->reset();
        $this->dispatch('close-modal', 'edit');
        $this->dispatch('show-notification', 'success-notification');
        $this->dispatch('refreshTable');
    }

    /**
     * Change status of bank account
     * @param $id
     * @return void
     */
    #[On('change-status')]
    public function changeStatus($id): void
    {
        $bank_account = BankAccount::findOrFail($id);
        $bank_account->status = !$bank_account->status;
        $bank_account->save();

        $this->dispatch('refreshTable');
    }

    /**
     * Render the component
     * @return View
     */
    public function render(): View
    {
        if (!auth()->user()->can('مدیریت حساب های بانکی | صفحه اصلی')) {
            abort(403, 'دسترسی غیرمجاز');
        }

        return view('livewire.bank-accounts.index',[
            'banks' => Bank::where('status', 1)->orderBy('name')->pluck('name', 'id')->toArray(),
            'users' => User::orderBy('name')->pluck('name', 'id')->toArray(),
        ]);
    }
}

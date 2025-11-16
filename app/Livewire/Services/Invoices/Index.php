<?php

namespace App\Livewire\Services\Invoices;

use App\Models\BankAccount;
use App\Models\File;
use App\Models\Services\Invoice;
use App\Models\Services\Service;
use Carbon\Carbon;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\On;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Spatie\LivewireFilepond\WithFilePond;

class Index extends Component
{
    use WithFilePond;

    public Service $service;

    public Invoice $invoice;

    #[Validate('required|date')]
    public $payment_date;

    #[Validate('nullable|date')]
    public $expire_at;

    #[Validate('required|integer|min:1000')]
    public $amount;

    public $bank_accounts;

    #[Validate('required|exists:bank_accounts,id')]
    public $bank_account = null;

    #[Validate('nullable|string|max:255')]
    public $description;

    #[Validate('nullable|file|mimes:pdf,doc,docx|max:15360')]
    public $attachment_file;

    public $invoices = [];

    public $words;

    /**
     * Make factor for service
     * @return void
     */
    public function makeInvoice(): void
    {
        $this->validate();

        $bank_account = BankAccount::findOrFail($this->bank_account);

        if ($bank_account->amount < $this->service->sum_invoices_amount + $this->amount) {
            $this->addError('amount', 'مبلغ فاکتور از مبلغ موجودی حساب بیشتر است');
            return;
        }

        $invoice = Invoice::create([
            'service_id' => $this->service->id,
            'bank_account_id' => $this->bank_account,
            'payment_date' => $this->payment_date,
            'amount' => $this->amount,
            'description' => $this->description,
            'adder' => auth()->user()->id
        ]);

        if ($this->attachment_file) {
            $extension = $this->attachment_file->getClientOriginalExtension();
            $fileName = uniqid() . Carbon::now()->format('s-i-H-d-m-Y') . '.' . $extension;
            $main_image = $this->attachment_file->storeAs(
                "factors/{$this->service->id}",
                $fileName,
                'public'
            );
            $main_image_url = Storage::url($main_image);

            File::create([
                'type' => 'invoice_attachment',
                'model' => Invoice::class,
                'model_id' => $invoice->id,
                'src' => $main_image_url,
                'adder' => auth()->user()->id
            ]);
        }

        $this->service->update([
            'expires_at' => $this->expire_at,
            'editor' => auth()->user()->id
        ]);

        $this->resetExcept('service');
        $this->dispatch('close-modal', 'create-invoice');
        $this->dispatch('show-notification', 'success-notification');
        $this->dispatch('refreshTable');
    }

    /**
     * Set invoice before opened delete modal
     * @param $id
     * @return void
     */
    #[On('set-selected-id')]
    public function setInvoice($id): void
    {
        if (!auth()->user()->can('مدیریت سرویس ها | فاکتورهای سرویس | حذف فاکتور')) {
            abort(403, 'دسترسی غیرمجاز');
        }

        $this->invoice = Invoice::findOrFail($id);
        $this->dispatch('open-modal', 'delete');
    }

    /**
     * Delete invoice
     * @return void
     */
    public function delete(): void
    {
        $this->invoice->delete();

        $this->resetExcept('service');
        $this->dispatch('close-modal', 'confirm-delete');
        $this->dispatch('show-notification', 'success-notification');
        $this->dispatch('refreshTable');
    }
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
     * Get and set active bank accounts list
     * @return void
     */
    private function setBankAccounts(): void
    {
        $this->bank_accounts = BankAccount::where('status', 1)
            ->get()
            ->map(function ($query) {
                return [
                    'id' => $query->id,
                    'name' => $query->bankInfo->name . " - $query->card_number",
                ];
            })
            ->pluck('name', 'id')
            ->toArray();
    }

    /**
     * Mount the component
     * @param Service $service_id
     * @return void
     */
    public function mount(Service $service_id): void
    {
        $this->service = $service_id;
    }

    /**
     * Render the component
     * @return View|Application|Factory|\Illuminate\View\View
     */
    public function render(): View|Application|Factory|\Illuminate\View\View
    {
        if (!auth()->user()->can('مدیریت سرویس ها | فاکتورهای سرویس')) {
            abort(403, 'دسترسی غیرمجاز');
        }

        $this->setBankAccounts();

        return view('livewire.services.invoices.index')
            ->title('مدیریت سرویس ها | فاکتورهای ' . $this->service->serviceTypeInfo->name);
    }
}

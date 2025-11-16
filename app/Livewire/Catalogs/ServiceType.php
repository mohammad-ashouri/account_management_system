<?php

namespace App\Livewire\Catalogs;

use App\Models\User;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Morilog\Jalali\Jalalian;

#[Title('مقادیر اولیه - مدیریت انواع سرویس')]
class ServiceType extends Component
{
    public \App\Models\Catalogs\ServiceType $service_type;

    /**
     * Service type id
     * @var
     */
    public $id;
    /**
     * Service type name
     * @var
     */
    #[Validate('required|string|max:255|unique:service_types,name')]
    public $name;

    /**
     * Store the bank account
     * @return void
     */
    public function store(): void
    {
        $this->validate();

        $service_type = new \App\Models\Catalogs\ServiceType();
        $service_type->name = $this->name;
        $service_type->adder = auth()->user()->id;
        $service_type->save();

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
        $this->service_type = \App\Models\Catalogs\ServiceType::findOrFail($id);
        $this->id = $this->service_type->id;
        $this->name = $this->service_type->name;
    }

    /**
     * Edit bank account
     * @return void
     */
    public function edit(): void
    {
        $this->validate([
            'id' => 'required|exists:service_types,id',
        ]);
        $this->service_type->name = $this->name;
        $this->service_type->editor = auth()->user()->id;
        $this->service_type->save();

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
        $service_type = \App\Models\Catalogs\ServiceType::findOrFail($id);
        $service_type->status = !$service_type->status;
        $service_type->editor = auth()->user()->id;
        $service_type->save();

        $this->dispatch('refreshTable');
    }

    /**
     * Render the component
     * @return Factory|View|\Illuminate\View\View
     */
    public function render(): Factory|View|\Illuminate\View\View
    {
        if (!auth()->user()->can('مدیریت حساب های بانکی | صفحه اصلی')) {
            abort(403, 'دسترسی غیرمجاز');
        }

        return view('livewire.catalogs.service-type');
    }
}

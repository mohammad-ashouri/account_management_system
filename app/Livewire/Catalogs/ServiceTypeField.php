<?php

namespace App\Livewire\Catalogs;

use App\Models\Catalogs\Field;
use App\Models\Catalogs\FieldType;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Livewire\Attributes\On;
use Livewire\Attributes\Validate;
use Livewire\Component;

class ServiceTypeField extends Component
{
    /**
     * Service type field
     * @var int
     */
    public int $id;

    /**
     * Service type field
     * @var \App\Models\Catalogs\ServiceType
     */
    public \App\Models\Catalogs\ServiceType $service_type;

    /**
     * Service type field
     * @var \App\Models\Catalogs\ServiceTypeField
     */
    public \App\Models\Catalogs\ServiceTypeField $service_type_field;

    public $field_type;

    /**
     * Field variable
     * @var null
     */
    #[Validate('required|exists:fields,id')]
    public $field = null;

    /**
     * Is required field or not
     * @var null
     */
    #[Validate('required|boolean')]
    public $is_required = null;

    /**
     * Minimum characters or numbers
     * @var int|null
     */
    #[Validate('nullable|integer|min:0|before_or_equal:max')]
    public ?int $min = null;

    /**
     * Maximum characters or numbers
     * @var int|null
     */
    #[Validate('nullable|integer|after_or_equal:min')]
    public ?int $max = null;

    /**
     * Default value (for text and number)
     * @var
     */
    public $default_value = null;

    /**
     * Priority of showing field in service form
     * @var int
     */
    #[Validate('required|integer|max:100')]
    public int $priority;

    /**
     * Listeners
     * @var string[]
     */
    protected $listeners = [
        'set-selected-id' => 'setSelectedId',
        'resetForm' => 'resetForm',
    ];

    /**
     * Set selected id to service type field
     * @param $id
     * @return void
     */
    public function setSelectedId($id): void
    {
        $this->service_type_field = \App\Models\Catalogs\ServiceTypeField::findOrFail($id);
        $this->dispatch('open-modal', 'delete');
    }

    /**
     * Mount the component
     * @param $service_type_id
     * @return void
     */
    public function mount($service_type_id): void
    {
        $this->service_type = \App\Models\Catalogs\ServiceType::findOrFail($service_type_id);
    }

    /**
     * Check field for showing other fields
     * @param $field_id
     * @return void
     */
    public function checkShowingFields($field_id = null): void
    {
        if (!empty($field_id)) {
            $this->field = $field_id;
        }

        if (!empty($this->field)) {
            $this->field_type = Field::findOrFail($this->field)->fieldTypeInfo->type;
        }
    }

    /**
     * Reset search form
     * @return void
     */
    public function resetForm(): void
    {
        $this->resetExcept('service_type');
        $this->resetErrorBag();
    }

    /**
     * Store service type field
     * @return void
     */
    public function store(): void
    {
        $this->validate();
        if ($this->field == 'text') {
            $this->validate([
                'default_value' => 'required|string|max:100',
            ]);
        }
        if ($this->field == 'number') {
            $this->validate([
                'default_value' => 'required|integer|max:100',
            ]);
        }

        $service_type_field = new \App\Models\Catalogs\ServiceTypeField();
        $service_type_field->service_type_id = $this->service_type->id;
        $service_type_field->field_id = $this->field;
        $service_type_field->is_required = $this->is_required;
        $service_type_field->min = $this->min;
        $service_type_field->max = $this->max;
        $service_type_field->default_value = $this->default_value;
        $service_type_field->priority = $this->priority;
        $service_type_field->adder = auth()->user()->id;
        $service_type_field->save();

        $this->resetExcept(['service_type']);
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
        $this->service_type_field = \App\Models\Catalogs\ServiceTypeField::findOrFail($id);
        $this->id = $this->service_type_field->id;
        $this->field = $this->service_type_field->field_id;
        $this->is_required = (int)$this->service_type_field->is_required;
        $this->priority = (int)$this->service_type_field->priority;
        $this->min = $this->service_type_field->min;
        $this->max = $this->service_type_field->max;
        $this->default_value = $this->service_type_field->default_value;
        $this->checkShowingFields($this->service_type_field->field_id);
    }

    /**
     * Edit bank account
     * @return void
     */
    public function edit(): void
    {
        $this->validate();
        if ($this->field == 'text') {
            $this->validate([
                'default_value' => 'required|string|max:100',
            ]);
        }
        if ($this->field == 'number') {
            $this->validate([
                'default_value' => 'required|integer|max:100',
            ]);
        }

        $this->service_type_field->service_type_id = $this->service_type->id;
        $this->service_type_field->field_id = $this->field;
        $this->service_type_field->is_required = $this->is_required;
        $this->service_type_field->min = $this->min;
        $this->service_type_field->max = $this->max;
        $this->service_type_field->default_value = $this->default_value;
        $this->service_type_field->priority = $this->priority;
        $this->service_type_field->editor = auth()->user()->id;
        $this->service_type_field->save();

        $this->resetForm();
        $this->dispatch('close-modal', 'edit');
        $this->dispatch('show-notification', 'success-notification');
        $this->dispatch('refreshTable');
    }

    /**
     * Delete selected post
     * @return void
     */
    public function delete(): void
    {
        $this->service_type_field->delete();
        $this->dispatch('close-modal', 'confirm-delete');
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
        $service_type_field = \App\Models\Catalogs\ServiceTypeField::findOrFail($id);
        $service_type_field->is_active = !$service_type_field->is_active;
        $service_type_field->editor = auth()->user()->id;
        $service_type_field->save();

        $this->dispatch('refreshTable');
    }

    /**
     * Render the component
     * @return Factory|Application|View|\Illuminate\View\View
     */
    public function render(): Factory|Application|View|\Illuminate\View\View
    {
        if (!auth()->user()->can('مقادیر اولیه | مدیریت انواع سرویس | مدیریت فیلدها')) {
            abort(403, 'دسترسی غیرمجاز');
        }

        return view('livewire.catalogs.service-type-field', [
            'fields' => Field::orderBy('name')
                ->get()
                ->mapWithKeys(function ($field) {
                    return [$field->id => $field->name . ' (' . $field->fieldTypeInfo->name . ')'];
                }),
            'service_type_fields' => $this->service_type->fields
        ])
            ->title('مقادیر اولیه - مدیریت انواع سرویس - فیلدهای' . $this->service_type->name);
    }
}

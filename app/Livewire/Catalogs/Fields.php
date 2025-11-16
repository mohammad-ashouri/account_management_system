<?php

namespace App\Livewire\Catalogs;

use App\Models\Catalogs\Field;
use App\Models\Catalogs\FieldType;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('مقادیر اولیه - مدیریت فیلد ها')]
class Fields extends Component
{
    use WithPagination;

    public ?int $id;

    #[Validate('string|required|max:255|unique:fields,name')]
    public string $name;

    #[Validate('string|required|max:30|unique:fields,model_name|regex:/^[a-zA-Z]+(_[a-zA-Z0-9]+)*$/')]
    public string $model_name;

    #[Validate('required|exists:field_types,id')]
    public $field_type;

    public ?string $value1;

    public ?string $value2;

    public $values = [];

    /**
     * Listeners
     * @var string[]
     */
    protected $listeners = ['resetForm'];

    /**
     * Reset form
     * @return void
     */
    public function resetForm(): void
    {
        $this->reset();
    }

    /**
     * Store Field
     * @return void
     */
    public function store(): void
    {
        if (!auth()->user()->can('مقادیر اولیه | مدیریت فیلد ها')) {
            abort(403, 'دسترسی غیرمجاز');
        }

        $this->validate();

        $field = new Field();
        $field->name = $this->name;
        $field->model_name = $this->model_name;
        $field->field_type_id = $this->field_type;

        if (in_array($this->field_type, [3, 4, 5, 6])) {
            $this->validate([
                'values' => 'required|array',
                'values.*' => 'required|string|max:30',
            ]);
            $field->options = json_encode($this->values);
        } elseif (in_array($this->field_type, [9])) {
            $this->validate([
                'value1' => 'required|string|max:20',
                'value2' => 'required|string|max:20',
            ]);
            $field->options = json_encode([$this->value1, $this->value2]);
        } else {
            $field->options = null;
        }

        $field->adder = auth()->user()->id;
        $field->save();

        $this->reset();
        $this->dispatch('close-modal', 'create');
        $this->dispatch('show-notification', 'success-notification');
        $this->dispatch('refreshTable');
    }

    /**
     * Update Field
     * @return void
     */
    public function edit(): void
    {
        if (!auth()->user()->can('مقادیر اولیه | مدیریت فیلد ها')) {
            abort(403, 'دسترسی غیرمجاز');
        }

        $this->validate([
            'model_name' => 'string|required|max:30|regex:/^[a-zA-Z]+(_[a-zA-Z0-9]+)*$/|unique:fields,model_name,' . $this->id,
            'name' => 'string|required|max:255|unique:fields,name,' . $this->id
        ]);

        $field = Field::find($this->id);
        $field->name = $this->name;
        $field->model_name = $this->model_name;
        $field->field_type_id = $this->field_type;

        if (in_array($this->field_type, [3, 4, 5, 6])) {
            $this->validate([
                'values' => 'required|array',
                'values.*' => 'required|string|max:30',
            ]);
            $field->options = json_encode($this->values);
        } elseif (in_array($this->field_type, [9])) {
            $this->validate([
                'value1' => 'required|string|max:20',
                'value2' => 'required|string|max:20',
            ]);
            $field->options = json_encode([$this->value1, $this->value2]);
        } else {
            $field->options = null;
        }
        $field->editor = auth()->user()->id;
        $field->save();

        $this->reset();
        $this->dispatch('close-modal', 'edit');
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
        if (!auth()->user()->can('مقادیر اولیه | مدیریت فیلد ها')) {
            abort(403, 'دسترسی غیرمجاز');
        }

        $field = Field::findOrFail($id);
        $this->id = $field->id;
        $this->name = $field->name;
        $this->model_name = $field->model_name;
        $this->field_type = $field->field_type_id;
        $this->values = json_decode($field->options,true);
        $this->value1 = json_decode($field->options,true)[0] ?? null;
        $this->value2 = json_decode($field->options,true)[1] ?? null;
    }

    /**
     * Render the component
     * @return Factory|View|\Illuminate\View\View
     */
    public function render(): Factory|View|\Illuminate\View\View
    {
        if (!auth()->user()->can('مقادیر اولیه | مدیریت فیلد ها')) {
            abort(403, 'دسترسی غیرمجاز');
        }

        $fields = Field::orderByDesc('created_at')->paginate(50);
        $field_types = FieldType::orderBy('name')->get()->pluck('name', 'id')->toArray();

        return view('livewire.catalogs.fields', [
            'fields' => $fields ?? collect(),
            'field_types' => $field_types,
        ]);
    }
}

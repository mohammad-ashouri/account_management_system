<?php

namespace App\Livewire\Services;

use App\Models\Catalogs\Field;
use App\Models\Catalogs\ServiceType;
use App\Models\Services\Service;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Illuminate\Http\RedirectResponse;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;

#[Title('مدیریت سرویس ها | ایجاد سرویس')]
class Create extends Component
{
    #[Validate('required|exists:service_types,id')]
    public $service_type;

    #[Validate('required|string|max:255')]
    public $title;

    public $fields = [];

    public $entered_field = [];

    protected $rules = [];

    /**
     * Get service type fields
     * @return void
     */
    public function getFields(): void
    {
        $this->reset(['fields', 'entered_field']);
        $this->resetErrorBag();

        if ($this->service_type) {
            $service_type = ServiceType::findOrFail($this->service_type);
            foreach ($service_type->fields as $service_type_field) {
                $options = [];
                if (!empty($service_type_field->fieldInfo->options)) {
                    $options = json_decode($service_type_field->fieldInfo->options, true);
                    sort($options);
                }

                $this->fields[$service_type_field->fieldInfo->model_name] = [
                    'field_type' => $service_type_field->fieldInfo->fieldTypeInfo->type,
                    'name' => $service_type_field->fieldInfo->name,
                    'options' => $options,
                    'required' => $service_type_field->is_required,
                    'min' => $service_type_field->min,
                    'max' => $service_type_field->max,
                    'default_value' => $service_type_field->default_value,
                ];

                $required = $service_type_field->is_required ? 'required|' : '';
                $validation_type = $service_type_field->fieldInfo->fieldTypeInfo->validation_type . "|";
                $min = !empty($service_type_field->min) ? "min:$service_type_field->min|" : '';
                $max = !empty($service_type_field->max) ? "max:$service_type_field->max|" : '';
                $rules = $required . $validation_type . $min . $max;

                $this->setRules($service_type_field->fieldInfo->model_name, $rules);
            }
            session(['dynamic_rules' => $this->rules]);
        }
    }

    /**
     * Set rules for validation fields
     * @param $field
     * @param $rules
     * @return void
     */
    protected function setRules($field, $rules): void
    {
        $this->rules['entered_field.' . $field] = $rules;
    }

    /**
     * Store the component
     */
    public function store()
    {
        $rules = session('dynamic_rules', []);
        $this->validate($rules);

        $service_type = ServiceType::findOrFail($this->service_type);

        $service = Service::create([
            'service_type_id' => $service_type->id,
            'title' => $this->title,
            'adder' => auth()->user()->id,
        ]);

        foreach ($this->entered_field as $key => $value) {
            $checkField = Field::where('model_name', $key);
            if ($checkField->exists()) {
                $service->serviceFieldValues()->create([
                    'service_id' => $service->id,
                    'field_type_id' => $checkField->first()->fieldTypeInfo->id,
                    'field_name' => $checkField->first()->name,
                    'value' => json_encode($value),
                ]);
            }
        }

        session()->flash('success', 'سرویس اضافه شد');
        return redirect()->to(route('services.index'));
    }

    /**
     * Render the component
     * @return Factory|Application|View|\Illuminate\View\View
     */
    public function render(): Factory|Application|View|\Illuminate\View\View
    {
        if (!auth()->user()->can('مدیریت سرویس ها | سرویس جدید')) {
            abort(403, 'دسترسی غیرمجاز');
        }

        return view('livewire.services.create', [
            'service_types' => ServiceType::orderBy('name')->pluck('name', 'id')->toArray(),
        ]);
    }
}

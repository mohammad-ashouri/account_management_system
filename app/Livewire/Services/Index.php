<?php

namespace App\Livewire\Services;

use App\Models\Catalogs\ServiceType;
use App\Models\Services\Service;
use App\Models\Services\UsedIn;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('مدیریت سرویس ها | صفحه اصلی')]
class Index extends Component
{
    use WithPagination;

    /**
     * Selected id
     * @var int|null
     */
    #[Validate('exists:services,id')]
    public ?int $id;

    /**
     * Service type id
     * @var
     */
    #[Validate('required|exists:service_types,id')]
    #[Url]
    public $service_type_id;

    /**
     * Status of service
     * @var string
     */
    #[Validate('nullable|string|in:1,0')]
    #[Url]
    public $status = '';

    public $used_in;

    public $name = '';

    public $info = '';

    /**
     * Used ins
     */
    public $used_ins;

    /**
     * Listeners
     * @var string[]
     */
    protected $listeners = [
        'set-selected-id' => 'setSelectedId',
    ];

    /**
     * Set selected id to service field
     * @param $id
     * @return void
     */
    public function setSelectedId($id): void
    {
        $service = Service::findOrFail($id);

        $this->id = $service->id;

        //Get used ins
        $this->used_ins = $service->getUsedIns;
    }

    /**
     * Change service status
     * @param Service $service
     * @return void
     */
    public function changeStatus(Service $service): void
    {
        $service->status = !$service->status;
        $service->save();
    }

    /**
     * Filter index items by service type id
     * @return void
     */
    public function filter(): void
    {
        $this->validate();
    }

    /**
     * Store used in item
     * @return void
     */
    public function storeUsedIn(): void
    {
        $this->validate([
            'name' => 'required|string|max:50',
            'info' => 'required|string|max:100',
        ]);

        UsedIn::create([
            'service_id' => $this->id,
            'name' => $this->name,
            'info' => $this->info,
            'adder' => auth()->user()->id
        ]);

        $this->setSelectedId($this->id);
        $this->reset('name', 'info');
        $this->dispatch('close-modal', 'create-used-in-modal');
    }

    public function deleteUsedIn($usedInId)
    {
        UsedIn::findOrFail($usedInId)->delete();
        $this->setSelectedId($this->id);
    }
    /**
     * Render the component
     * @return View|Application|Factory|\Illuminate\View\View
     */
    public function render(): View|Application|Factory|\Illuminate\View\View
    {
        if (!auth()->user()->can('مدیریت سرویس ها | صفحه اصلی')) {
            abort(403, 'دسترسی غیرمجاز');
        }

        $services = Service::query();
        $services->when(!empty($this->service_type_id), function ($query) {
            $query->where('service_type_id', $this->service_type_id);
        }, function ($query) {
            $query->whereRaw('1 = 0');
        });

        $services->when($this->status, function ($query) {
            $query->where('status', '1');
        });
        $services->when(isset($this->status) and $this->status == '0', function ($query) {
            $query->where('status', '0');
        });

        return view('livewire.services.index', [
            'service_types' => ServiceType::orderBy('name')->pluck('name', 'id')->toArray(),
            'services' => $services->orderByDesc('status')->orderBy('expires_at')->orderByDesc('created_at')->get(),
        ]);
    }
}

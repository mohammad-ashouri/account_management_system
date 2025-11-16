@php use App\Models\Catalogs\Cycle;use App\Models\User; @endphp
<div>
    <script>
        jalaliDatepicker.startWatch({
            minDate: "attr",
            maxDate: "attr",
            hideAfterChange: true
        });
    </script>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            سرویس ها | ایجاد سرویس
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="px-6 py-3 text-gray-900 dark:text-gray-100">
                    <button href="{{ route('services.index') }}"
                            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
                            wire:navigate
                            title="بازگشت به سرویس ها">بازگشت به سرویس ها
                    </button>
                </div>
                <form wire:submit="store" class="p-6 text-gray-900 dark:text-gray-100 space-y-4">
                    <div class="grid grid-cols-2 gap-1 gap-y-2">
                        <div class="flex items-center gap-2">
                            <div class="w-full items-center space-y-2">
                                <x-input-label value="نوع سرویس*"/>
                                <x-select-input
                                        wire:change="getFields"
                                        placeholder="انتخاب کنید"
                                        :options="$service_types"
                                        wire:model="service_type"
                                        title="لطفا نوع سرویس را انتخاب کنید"
                                ></x-select-input>
                                <x-input-error class="mt-2" :messages="$errors->get('service_type')"/>
                            </div>
                            <x-spinners.ring-resize/>
                        </div>
                    </div>
                    @if(!empty($fields))
                        <div class="mb-2 space-y-1">
                            <x-input-label value="عنوان"/>
                            <x-text-input
                                    wire:model="title"
                                    class="w-full"
                                    type="text"
                                    placeholder="عنوان را وارد کنید"/>
                            <x-input-error class="mt-2" :messages="$errors->get('title')"/>
                        </div>
                        <div class="grid grid-cols-2 gap-1 gap-y-2">
                            @foreach($fields as $model_name=>$field)
                                <div class="space-y-1 w-full">
                                    <x-input-label value="{{ $field['name'] }}{{ $field['required'] ? '*' : null }}"/>
                                    @switch($field['field_type'])
                                        @case('select_single')
                                        @case('boolean')
                                            <x-select-input
                                                    :key-equal-to-value="true"
                                                    placeholder="انتخاب کنید"
                                                    :options="$field['options']"
                                                    wire:model="entered_field.{{ $model_name }}"
                                            ></x-select-input>
                                            @break
                                        @case('select_multiple')
                                            <x-tag-input
                                                    :ignore="false"
                                                    :required="$field['required']"
                                                    :tags="$field['options']"
                                                    variable="entered_field.{{ $model_name }}"/>
                                            @break
                                        @case('textbox')
                                            <x-textbox
                                                    class="w-full"
                                                    placeholder="{{ $field['name'] }} را وارد کنید"
                                                    wire:model="entered_field.{{ $model_name }}"
                                            />
                                            @break
                                        @case('text')
                                        @case('number')
                                        @case('email')
                                            <x-text-input
                                                    wire:model="entered_field.{{ $model_name }}"
                                                    class="w-full"
                                                    type="{{ $field['field_type'] }}"
                                                    placeholder="{{ $field['name'] }} را وارد کنید"/>
                                            @break
                                        @case('checkbox')
                                            <div class="flex gap-2">
                                                @foreach($field['options'] as $option)
                                                    <div class="flex gap-2">
                                                        <x-text-input
                                                                class="!bg-blue-500"
                                                                id="{{ $option }}"
                                                                wire:model="entered_field.{{ $model_name }}.{{ $option }}"
                                                                name="{{ $model_name }}"
                                                                value="{{ $option }}"
                                                                type="{{ $field['field_type'] }}"
                                                        />
                                                        <x-input-label value="{{ $option }}" for="{{ $option }}"/>
                                                    </div>
                                                @endforeach
                                            </div>
                                            @break
                                        @case('radio')
                                            <div class="flex gap-2">
                                                @foreach($field['options'] as $option)
                                                    <div class="flex gap-2">
                                                        <x-text-input
                                                                class="!bg-blue-500"
                                                                id="{{ $option }}"
                                                                wire:model="entered_field.{{ $model_name }}"
                                                                name="{{ $model_name }}"
                                                                value="{{ $option }}"
                                                                type="{{ $field['field_type'] }}"
                                                        />
                                                        <x-input-label value="{{ $option }}" for="{{ $option }}"/>
                                                    </div>
                                                @endforeach
                                            </div>
                                            @break
                                        @case('date')
                                            <x-text-input
                                                    wire:model="entered_field.{{ $model_name }}"
                                                    class="w-full"
                                                    data-jdp
                                                    data-jdp-max-date="today"
                                                    placeholder="{{ $field['name'] }} را وارد کنید"/>
                                            @break
                                        @case('cycle')
                                            <x-select-input
                                                    :key-equal-to-value="true"
                                                    placeholder="انتخاب کنید"
                                                    :options="Cycle::where('status',1)->orderBy('name')->pluck('name','id')->toArray()"
                                                    wire:model="entered_field.{{ $model_name }}"
                                            ></x-select-input>
                                            @break
                                        @case('users')
                                            <x-select-input
                                                    placeholder="انتخاب کنید"
                                                    :options="User::where('status',1)->orderBy('name')->pluck('name','id')->toArray()"
                                                    wire:model="entered_field.{{ $model_name }}"
                                            ></x-select-input>
                                            @break
                                    @endswitch
                                    <x-input-error class="mt-2" :model_name="$model_name"
                                                   :messages='$errors->get("entered_field.$model_name")'/>
                                </div>
                            @endforeach
                        </div>
                        <div class="space-y-1 w-full">
                            <x-input-label value="فایل پیوست"/>
                            <x-filepond::upload required="false" wire:model="attachment_file"
                                                :accept="'.pdf,.doc,.docx,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/pdf'"
                                                :allowMultiple="false"
                                                :instantUpload="true"
                                                server-headers='@json(["X-CSRF-TOKEN" => csrf_token()])'
                                                :chunkSize="2000000"
                            />

                            <x-input-error class="mt-2" :messages="$errors->get('attachment_file')"/>
                            <x-input-info
                                    :messages="[
                                'فرمت‌های مجاز: pdf,doc,docx',
                                'حداکثر حجم فایل: 15MB',
                            ]"
                                    type="info"
                                    class="mb-4"/>
                        </div>
                        <div class="px-6 py-3 text-left text-gray-900 dark:text-gray-100">
                            <x-send-button wire:loading.remove wire:target="store" type="submit" id="send-report-btn">
                                ایجاد
                                سرویس
                            </x-send-button>
                            <span wire:loading wire:target="store" class="text-gray-500">در حال پردازش...</span>
                        </div>
                    @endif

                </form>
            </div>
        </div>
    </div>
</div>

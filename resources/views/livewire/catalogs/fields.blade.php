<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            مقادیر اولیه - فیلد ها
        </h2>
    </x-slot>

    <div
            class="py-12">
        <div class=" mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div>
                        @can('مقادیر اولیه | مدیریت فیلد ها')
                            <button class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded"
                                    x-on:click="$dispatch('resetForm'); $dispatch('open-modal', 'create');"
                                    title="فیلد جدید">فیلد جدید
                            </button>
                        @endcan

                    </div>

                    <x-modal name="create">
                        <form wire:submit="store">
                            <div class="p-4 ">
                                <div class="flex items-center justify-between">
                                    <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200 leading-tight"
                                    >فیلد جدید
                                    </h2>
                                    <button x-on:click="$dispatch('close-modal', 'create')"
                                            class="text-gray-500 dark:text-gray-400 hover:text-gray-700">
                                        <x-icons.x class="h-6 w-6"/>
                                    </button>
                                </div>
                                <div class="mt-4 space-y-1">
                                    <x-input-label value="عنوان*"/>
                                    <x-text-input wire:model="name" class="w-full"
                                                  placeholder="عنوان را وارد کنید"/>
                                    <x-input-error class="mt-2" :messages="$errors->get('name')"/>
                                </div>
                                <div class="mt-4 space-y-1">
                                    <x-input-label value="نام انگلیسی*"/>
                                    <x-text-input wire:model="model_name" class="w-full"
                                                  placeholder="نام انگلیسی را وارد کنید"/>
                                    <x-input-error class="mt-2" :messages="$errors->get('model_name')"/>
                                </div>
                                <div class="mt-4 space-y-1">
                                    <x-input-label value="نوع فیلد*"/>
                                    <x-select-input
                                            :placeholder="'لطفا مقدار را انتخاب کنید'"
                                            :options="$field_types"
                                            wire:change="$refresh()"
                                            wire:model="field_type"
                                            title="لطفا انتخاب کنید"
                                    />
                                    <x-input-error class="mt-2" :messages="$errors->get('field_type')"/>
                                </div>

                                @if(in_array($this->field_type, [3,4,5,6]))
                                    <div class="mt-4 space-y-1">
                                        <x-input-label value="مقادیر*"/>
                                        <x-tag-input variable="values"/>
                                        <x-input-error class="mt-2" :messages="$errors->get('values')"/>
                                    </div>
                                @endif

                                @if(in_array($this->field_type, [9]))
                                    <div class="mt-4 space-y-1">
                                        <div class="flex gap-1">
                                            <div class="w-full">
                                                <x-input-label value="مقدار اول*"/>
                                                <x-text-input wire:model="value1" class="w-full"
                                                              placeholder="مقدار اول را وارد کنید"/>
                                            </div>
                                            <div class="w-full">
                                                <x-input-label value="مقدار دوم*"/>
                                                <x-text-input wire:model="value2" class="w-full"
                                                              placeholder="مقدار دوم را وارد کنید"/>
                                            </div>
                                        </div>
                                        <x-input-error class="mt-2" :messages="$errors->get('value1')"/>
                                        <x-input-error class="mt-2" :messages="$errors->get('value2')"/>
                                    </div>
                                @endif
                            </div>
                            <div class="flex items-center justify-end gap-4 p-4">
                                <x-primary-button wire:loading.remove type="submit">ایجاد</x-primary-button>
                                <span wire:loading class="text-gray-500">در حال پردازش...</span>
                            </div>
                        </form>
                    </x-modal>

                    <x-modal name="edit">
                        <form wire:submit="edit">
                            <div class="p-4 ">
                                <div class="flex items-center justify-between">
                                    <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200 leading-tight">
                                        ویرایش فیلد
                                    </h2>
                                </div>
                                <div class="mt-4 space-y-1">
                                    <x-input-label value="عنوان*"/>
                                    <x-text-input wire:model="name" class="w-full"
                                                  placeholder="عنوان را وارد کنید"/>
                                    <x-input-error class="mt-2" :messages="$errors->get('name')"/>
                                </div>
                                <div class="mt-4 space-y-1">
                                    <x-input-label value="نام انگلیسی*"/>
                                    <x-text-input wire:model="model_name" class="w-full"
                                                  placeholder="نام انگلیسی را وارد کنید"/>
                                    <x-input-error class="mt-2" :messages="$errors->get('model_name')"/>
                                </div>
                                <div class="mt-4 space-y-1">
                                    <x-input-label value="نوع فیلد*"/>
                                    <x-select-input
                                            :placeholder="'لطفا مقدار را انتخاب کنید'"
                                            :options="$field_types"
                                            wire:change="$refresh()"
                                            wire:model="field_type"
                                            title="لطفا انتخاب کنید"
                                    />
                                    <x-input-error class="mt-2" :messages="$errors->get('field_type')"/>
                                </div>

                                @if(in_array($this->field_type, [3,4,5,6]))
                                    <div class="mt-4 space-y-1">
                                        <x-input-label value="مقادیر*"/>
                                        <x-tag-input
                                                :ignore="false"
                                                :load-default-tags="true"
                                                :tags="$this->values"
                                                variable="values"/>
                                        <x-input-error class="mt-2" :messages="$errors->get('values')"/>
                                    </div>
                                @endif

                                @if(in_array($this->field_type, [9]))
                                    <div class="mt-4 space-y-1">
                                        <div class="flex gap-1">
                                            <div class="w-full">
                                                <x-input-label value="مقدار اول*"/>
                                                <x-text-input wire:model="value1" class="w-full"
                                                              placeholder="مقدار اول را وارد کنید"/>
                                            </div>
                                            <div class="w-full">
                                                <x-input-label value="مقدار دوم*"/>
                                                <x-text-input wire:model="value2" class="w-full"
                                                              placeholder="مقدار دوم را وارد کنید"/>
                                            </div>
                                        </div>
                                        <x-input-error class="mt-2" :messages="$errors->get('value1')"/>
                                        <x-input-error class="mt-2" :messages="$errors->get('value2')"/>
                                    </div>
                                @endif

                            </div>

                            <div class="flex items-center justify-end gap-4 p-4">
                                <x-primary-button wire:loading.remove type="submit">ویرایش</x-primary-button>
                                <span wire:loading class="text-gray-500">در حال پردازش...</span>
                            </div>
                        </form>
                    </x-modal>

                    <hr class="mt-2 border-gray-500 mb-2"/>

                    @livewire('tables.catalogs.fields-table')
                </div>
            </div>
        </div>
    </div>
</div>

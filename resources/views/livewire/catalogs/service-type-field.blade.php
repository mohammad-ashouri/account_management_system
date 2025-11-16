<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            مقادیر اولیه - انواع سرویس - فیلدهای {{ $service_type->name }}
        </h2>
    </x-slot>
    <div class="py-12">
        <div class=" mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <a wire:navigate
                       href="{{ route('service_types') }}">
                        <button class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded"
                                title="صفحه قبل">صفحه قبل
                        </button>
                    </a>
                    @can('مقادیر اولیه | مدیریت انواع سرویس')
                        <button class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded"
                                x-on:click="$dispatch('resetForm'); $dispatch('open-modal', 'create');"
                                title="فیلد جدید">فیلد جدید
                        </button>
                    @endcan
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
                                    <x-input-label value="نوع فیلد*"/>
                                    <x-select-input
                                            :placeholder="'لطفا مقدار را انتخاب کنید'"
                                            :options="$fields"
                                            wire:change="checkShowingFields()"
                                            wire:model="field"
                                            title="لطفا انتخاب کنید"
                                    />
                                    <x-input-error class="mt-2" :messages="$errors->get('field')"/>
                                </div>
                                <div class="mt-4 space-y-1">
                                    <x-input-label value="فیلد اجباری*"/>
                                    <x-select-input
                                            :placeholder="'لطفا مقدار را انتخاب کنید'"
                                            :options="
                                                [
                                                1=>'بله',
                                                0=>'خیر',
                                                ]"
                                            wire:model="is_required"
                                            title="لطفا انتخاب کنید"
                                    />
                                    <x-input-error class="mt-2" :messages="$errors->get('is_required')"/>
                                </div>
                                <div class="mt-4 space-y-1">
                                    <x-input-label value="اولویت نمایش*"/>
                                    <x-text-input wire:model="priority" type="number" class="w-full"
                                                  placeholder="اولویت نمایش را وارد کنید"/>
                                    <x-input-error class="mt-2" :messages="$errors->get('priority')"/>
                                </div>

                                @switch ($field_type)
                                    @case('text')
                                        <div class="mt-4 space-y-1">
                                            <x-input-label value="مقدار پیش فرض"/>
                                            <x-text-input wire:model="default_value" type="text" class="w-full"
                                                          placeholder="مقدار پیش فرض را وارد کنید"/>
                                            <x-input-error class="mt-2" :messages="$errors->get('default_value')"/>
                                        </div>
                                        <div class="mt-4 space-y-1">
                                            <x-input-label value="حداقل مقدار"/>
                                            <x-text-input wire:model="min" type="number" class="w-full"
                                                          placeholder="حداقل مقدار را وارد کنید"/>
                                            <x-input-error class="mt-2" :messages="$errors->get('min')"/>
                                        </div>
                                        <div class="mt-4 space-y-1">
                                            <x-input-label value="حداکثر مقدار"/>
                                            <x-text-input wire:model="max" type="number" class="w-full"
                                                          placeholder="حداکثر مقدار را وارد کنید"/>
                                            <x-input-error class="mt-2" :messages="$errors->get('max')"/>
                                        </div>
                                        @break
                                    @case('number')
                                        <div class="mt-4 space-y-1">
                                            <x-input-label value="مقدار پیش فرض"/>
                                            <x-text-input wire:model="default_value" type="number" class="w-full"
                                                          placeholder="مقدار پیش فرض را وارد کنید"/>
                                            <x-input-error class="mt-2" :messages="$errors->get('default_value')"/>
                                        </div>
                                        <div class="mt-4 space-y-1">
                                            <x-input-label value="حداقل مقدار"/>
                                            <x-text-input wire:model="min" type="number" class="w-full"
                                                          placeholder="حداقل مقدار را وارد کنید"/>
                                            <x-input-error class="mt-2" :messages="$errors->get('min')"/>
                                        </div>
                                        <div class="mt-4 space-y-1">
                                            <x-input-label value="حداکثر مقدار"/>
                                            <x-text-input wire:model="max" type="number" class="w-full"
                                                          placeholder="حداکثر مقدار را وارد کنید"/>
                                            <x-input-error class="mt-2" :messages="$errors->get('max')"/>
                                        </div>
                                        @break
                                @endswitch
                            </div>
                            <div class="flex items-center justify-end gap-4 p-4">
                                <x-primary-button wire:loading.remove type="submit">ایجاد</x-primary-button>
                                <span wire:loading class="text-gray-500">در حال پردازش...</span>
                            </div>
                        </form>
                    </x-modal>

                    <x-modal name="edit">
                        <x-flash-messages/>
                        <form wire:submit="edit">
                            <div class="p-4 ">
                                <div class="flex items-center justify-between">
                                    <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200 leading-tight"
                                    >ویرایش فیلد
                                    </h2>
                                </div>
                                <div class="mt-4 space-y-1">
                                    <x-input-label value="نوع فیلد*"/>
                                    <x-select-input
                                            :placeholder="'لطفا مقدار را انتخاب کنید'"
                                            :options="$fields"
                                            wire:change="checkShowingFields()"
                                            wire:model="field"
                                            title="لطفا انتخاب کنید"
                                    />
                                    <x-input-error class="mt-2" :messages="$errors->get('field')"/>
                                </div>
                                <div class="mt-4 space-y-1">
                                    <x-input-label value="فیلد اجباری*"/>
                                    <x-select-input
                                            :placeholder="'لطفا مقدار را انتخاب کنید'"
                                            :options="
                                                [
                                                1=>'بله',
                                                0=>'خیر',
                                                ]"
                                            wire:model="is_required"
                                            title="لطفا انتخاب کنید"
                                    />
                                    <x-input-error class="mt-2" :messages="$errors->get('is_required')"/>
                                </div>
                                <div class="mt-4 space-y-1">
                                    <x-input-label value="اولویت نمایش*"/>
                                    <x-text-input wire:model="priority" type="number" class="w-full"
                                                  placeholder="اولویت نمایش را وارد کنید"/>
                                    <x-input-error class="mt-2" :messages="$errors->get('priority')"/>
                                </div>
                                @switch ($field_type)
                                    @case('text')
                                        <div class="mt-4 space-y-1">
                                            <x-input-label value="مقدار پیش فرض"/>
                                            <x-text-input wire:model="default_value" type="text" class="w-full"
                                                          placeholder="مقدار پیش فرض را وارد کنید"/>
                                            <x-input-error class="mt-2" :messages="$errors->get('default_value')"/>
                                        </div>
                                        <div class="mt-4 space-y-1">
                                            <x-input-label value="حداقل مقدار"/>
                                            <x-text-input wire:model="min" type="number" class="w-full"
                                                          placeholder="حداقل مقدار را وارد کنید"/>
                                            <x-input-error class="mt-2" :messages="$errors->get('min')"/>
                                        </div>
                                        <div class="mt-4 space-y-1">
                                            <x-input-label value="حداکثر مقدار"/>
                                            <x-text-input wire:model="max" type="number" class="w-full"
                                                          placeholder="حداکثر مقدار را وارد کنید"/>
                                            <x-input-error class="mt-2" :messages="$errors->get('max')"/>
                                        </div>
                                        @break
                                    @case('number')
                                        <div class="mt-4 space-y-1">
                                            <x-input-label value="مقدار پیش فرض"/>
                                            <x-text-input wire:model="default_value" type="number" class="w-full"
                                                          placeholder="مقدار پیش فرض را وارد کنید"/>
                                            <x-input-error class="mt-2" :messages="$errors->get('default_value')"/>
                                        </div>
                                        <div class="mt-4 space-y-1">
                                            <x-input-label value="حداقل مقدار"/>
                                            <x-text-input wire:model="min" type="number" class="w-full"
                                                          placeholder="حداقل مقدار را وارد کنید"/>
                                            <x-input-error class="mt-2" :messages="$errors->get('min')"/>
                                        </div>
                                        <div class="mt-4 space-y-1">
                                            <x-input-label value="حداکثر مقدار"/>
                                            <x-text-input wire:model="max" type="number" class="w-full"
                                                          placeholder="حداکثر مقدار را وارد کنید"/>
                                            <x-input-error class="mt-2" :messages="$errors->get('max')"/>
                                        </div>
                                        @break
                                @endswitch
                            </div>
                            <div class="flex items-center justify-end gap-4 p-4">
                                <x-primary-button wire:loading.remove type="submit">ویرایش</x-primary-button>
                                <span wire:loading class="text-gray-500">در حال پردازش...</span>
                            </div>
                        </form>
                    </x-modal>

                    <x-modal name="confirm-delete" :show="$errors->isNotEmpty()" focusable>
                        <form wire:submit="delete()" class="p-6">
                            <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                آیا مایل به حذف این مورد هستید؟
                            </h2>
                            <h3 class="text-sm mt-3 font-medium text-gray-900 dark:text-gray-100">
                                عنوان: {{ $service_type_field?->fieldInfo->name }}
                            </h3>

                            <div class="mt-6 flex justify-end">
                                <x-secondary-button
                                        x-on:click="$dispatch('close')">
                                    لغو
                                </x-secondary-button>
                                <span wire:loading
                                      wire:target="delete"
                                      class="text-gray-500">در حال پردازش...</span>
                                <x-danger-button
                                        wire:target="delete"
                                        wire:loading.remove
                                        class="ms-3">
                                    تایید
                                </x-danger-button>
                            </div>
                        </form>
                    </x-modal>

                    <hr class="mt-2 border-gray-500 mb-2"/>

                    <livewire:tables.catalogs.service-type-fields-table :service_type="$this->service_type->id"/>
                </div>
            </div>
        </div>
    </div>
</div>

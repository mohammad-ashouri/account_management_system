@php use Morilog\Jalali\Jalalian; @endphp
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
            سرویس ها
        </h2>
    </x-slot>
    <x-modal name="used-in-modal">
        <div class="p-4 ">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200 leading-tight"
                >مورد استفاده در:
                </h2>
                <button x-on:click="$dispatch('close-modal', 'used-in-modal')"
                        class="text-gray-500 dark:text-gray-400 hover:text-gray-700">
                    <x-icons.x class="h-6 w-6"/>
                </button>
            </div>
            <div class="flex mt-4 overflow-x-auto" wire:loading.remove>
                @if(!empty($used_ins) and $used_ins->isNotEmpty())
                    <table class="min-w-full bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg shadow-sm">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th class="px-6 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                ID
                            </th>
                            <th class="px-6 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                عنوان
                            </th>
                            <th class="px-6 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                اطلاعات
                            </th>
                            <th class="px-6 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                کاربر
                            </th>
                            <th class="px-6 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                تاریخ ایجاد
                            </th>
                            <th class="px-6 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                عملیات
                            </th>
                        </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach($used_ins as $item)
                            <tr wire:key="{{ $item->id }} - {{ $loop->iteration }}"
                                class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                <td class="px-6 py-4 text-center text-gray-500 dark:text-gray-300 text-sm">{{ $item->id }}</td>
                                <td class="px-6 py-4 text-center text-gray-500 dark:text-gray-300 text-sm">{{ $item->name }}</td>
                                <td class="px-6 py-4 text-center text-gray-500 dark:text-gray-300 text-sm">{{ $item->info }}</td>
                                <td class="px-6 py-4 text-center text-gray-500 dark:text-gray-300 text-sm text-nowrap">
                                    {{ Morilog\Jalali\Jalalian::fromDateTime($item->created_at)->format('H:i:s Y/m/d') }}
                                </td>
                                <td class="px-6 py-4 text-center text-gray-500 dark:text-gray-300 text-sm">{{ $item->adderInfo->name }}</td>
                                <td class="flex gap-2 px-6 py-4 text-center text-sm">
                                    <x-danger-button
                                            wire:click="deleteUsedIn({{ $item->id }})"
                                            wire:target="deleteUsedIn({{ $item->id }})"
                                            wire:loading.remove
                                            title="حذف"
                                    >حذف
                                    </x-danger-button>
                                    <x-spinners.ring-resize wire:target="deleteUsedIn({{ $item->id }})"/>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="text-gray-500 dark:text-gray-300">
                        اطلاعاتی یافت نشد!
                    </p>
                @endif
            </div>
            <div class="mt-2 items-center">
                <x-spinners.ring-resize/>
                <span wire:loading class="text-gray-500">در حال پردازش...</span>
            </div>
        </div>
        <div class="flex items-center justify-end gap-1 p-4">
            <x-success-button x-on:click="$dispatch('open-modal', 'create-used-in-modal')">جدید</x-success-button>
        </div>
    </x-modal>
    <x-modal name="create-used-in-modal">
        <form wire:submit="storeUsedIn">
            <div class="p-4">
                <div class="flex items-center justify-between">
                    <button x-on:click="$dispatch('close-modal', 'create-used-in-modal')"
                            class="text-gray-500 dark:text-gray-400 hover:text-gray-700">
                        <x-icons.x class="h-6 w-6"/>
                    </button>
                </div>
                <div class="flex mt-4">
                    <div class="w-full">
                        <x-input-label value="عنوان*"/>
                        <x-text-input wire:model="name" class="w-full" placeholder="عنوان را وارد کنید"/>
                        <x-input-error class="mt-2" :messages="$errors->get('name')"/>
                    </div>
                    <div class="w-full">
                        <x-input-label value="اطلاعات*"/>
                        <x-text-input wire:model="info" class="w-full" placeholder="اطلاعات را وارد کنید"/>
                        <x-input-error class="mt-2" :messages="$errors->get('info')"/>
                    </div>
                </div>
            </div>
            <div class="flex items-center justify-end gap-4 p-4">
                <x-primary-button wire:loading.remove wire:target="storeUsedIn" type="submit">ایجاد</x-primary-button>
                <x-spinners.ring-resize :target="'storeUsedIn'"/>
            </div>
        </form>
    </x-modal>

    <div class="py-12">
        <div class=" mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                @can('مقادیر اولیه | مدیریت انواع سرویس')
                    <a wire:navigate href="{{ route('services.create') }}">
                        <x-success-button>سرویس جدید</x-success-button>
                    </a>
                @endcan
                <div class="p-3 text-gray-900 dark:text-gray-100">
                    <form wire:submit="filter" class="flex gap-2">
                        <div class="mt-1 space-y-1">
                            <x-input-label value="سرویس"/>
                            <x-select-input
                                    :placeholder="'لطفا سرویس را انتخاب کنید'"
                                    :options="$service_types"
                                    wire:model="service_type_id"
                                    title="لطفا انتخاب کنید"
                            />
                            <x-input-error class="mt-2" :messages="$errors->get('service_type_id')"/>
                        </div>
                        <div class="mt-1 space-y-1">
                            <x-input-label value="وضعیت"/>
                            <x-select-input
                                    :options="[
                                        '' => 'همه',
                                        '1' => 'فعال',
                                        '0' => 'غیرفعال',
                                    ]"
                                    wire:model="status"
                                    title="لطفا انتخاب کنید"
                            />
                            <x-input-error class="mt-2" :messages="$errors->get('status')"/>
                        </div>
                        <div class="mt-7 space-y-1">
                            <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
                                    x-on:click="$dispatch('resetForm');"
                                    wire:target="filter"
                                    wire:loading.remove
                                    title="فیلتر کردن">فیلتر
                            </button>
                            <x-spinners.ring-resize :target="'filter'"/>
                        </div>
                    </form>
                </div>
                @if(!empty($services) and $services->isNotEmpty())
                    @php
                        $columns=getColumnsForServicesIndex($services);
                        $rows=getRowsForServicesIndex($services);
                    @endphp
                    <hr class="border-gray-300"/>
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <div class="mt-3 overflow-x-auto">
                            <hr class="mt-2 border-gray-500"/>
                            <table class="min-w-full bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg shadow-sm">
                                <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-6 py-3  text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        ID
                                    </th>
                                    <th class="px-6 py-3  text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        عنوان
                                    </th>
                                    <th class="px-6 py-3  text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        تاریخ انقضا
                                    </th>
                                    @foreach($columns as $column)
                                        <th class="px-6 py-3  text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                            {{ $column }}
                                        </th>
                                    @endforeach
                                    <th class="px-6 py-3  text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        وضعیت
                                    </th>
                                    <th class="px-6 py-3  text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        تاریخ ایجاد
                                    </th>
                                    <th class="px-6 py-3  text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        کاربر
                                    </th>
                                    <th class="px-6 py-3  text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        عملیات
                                    </th>
                                </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach($services as $rowIdx => $item)
                                    @php
                                        $rowData = $rows[$rowIdx] ?? [];

                                        $expired=false;
                                        if ($item->expires_at!=null and $item->status){
                                            $expired=checkExpiredService($item->expires_at);
                                        }

                                    @endphp
                                    <tr wire:key="{{ $item->id }} - {{ $loop->iteration }}"
                                        class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors @if($expired) bg-red-500 dark:hover:bg-red-700 @endif">
                                        <td class="px-6 py-4 text-center text-sm">{{ $item->id }}</td>
                                        <td class="px-6 py-4 text-center text-sm">{{ $item->title }}</td>
                                        <td class="px-6 py-4 text-center text-sm">
                                            {{ $item->expires_at }}
                                        </td>

                                        @foreach($columns as $col)
                                            <td class="px-6 py-4 text-center text-sm">
                                                {{ $rowData[$col] ?? '-' }}
                                            </td>
                                        @endforeach

                                        <td class="flex gap-1 px-6 py-4 text-center text-sm">
                                            @if($item->status)
                                                <x-success-button wire:target="changeStatus({{ $item->id }})"
                                                                  wire:loading.remove
                                                                  wire:click="changeStatus({{ $item->id }})">فعال
                                                </x-success-button>
                                            @else
                                                <x-danger-button wire:target="changeStatus({{ $item->id }})"
                                                                 wire:loading.remove
                                                                 wire:click="changeStatus({{ $item->id }})">غیرفعال
                                                </x-danger-button>
                                            @endif
                                            <x-spinners.ring-resize/>
                                        </td>
                                        <td class="px-6 py-4 text-center text-sm">
                                            {{ Morilog\Jalali\Jalalian::fromDateTime($item->created_at)->format('Y/m/d H:i:s') }}
                                        </td>
                                        <td class="px-6 py-4 text-center text-sm">{{ $item->adderInfo->name }}</td>
                                        <td class="flex gap-2 px-6 py-4 text-center text-sm">
                                            <a target="_blank" href="{{ route('services.invoices',$item->id) }}">
                                                <x-primary-button>فاکتورها</x-primary-button>
                                            </a>
                                            <x-secondary-button
                                                    class="text-nowrap"
                                                    x-on:click="$dispatch('open-modal', 'used-in-modal'); $dispatch('set-selected-id', [{{ $item->id }}]);"
                                            >مورد استفاده
                                            </x-secondary-button>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

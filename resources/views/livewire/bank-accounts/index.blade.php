<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            مدیریت حساب های بانکی
        </h2>
    </x-slot>

    <div class="py-12">
        <div class=" mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    @can('مدیریت حساب های بانکی | حساب جدید')
                        <button class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded"
                                x-on:click="$dispatch('resetForm'); $dispatch('open-modal', 'create');"
                                title="حساب جدید">حساب جدید
                        </button>
                    @endcan

                    <x-modal name="create">
                        <form wire:submit.prevent="store">
                            <div class="p-4 ">
                                <div class="flex items-center justify-between">
                                    <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200 leading-tight"
                                    >حساب جدید
                                    </h2>
                                    <button x-on:click="$dispatch('close-modal', 'create')"
                                            class="text-gray-500 dark:text-gray-400 hover:text-gray-700">
                                        <x-icons.x class="h-6 w-6"/>
                                    </button>
                                </div>
                                <div class="grid grid-cols-2 gap-2">
                                    <div class="mt-4 space-y-1">
                                        <x-input-label value="بانک*"/>
                                        <x-select-input
                                            :options="$banks"
                                            wire:model="bank"
                                            placeholder="لطفا بانک را انتخاب کنید"
                                        ></x-select-input>
                                        <x-input-error class="mt-2" :messages="$errors->get('bank')"/>
                                    </div>
                                    <div class="mt-4 space-y-1">
                                        <x-input-label value="شماره کارت*"/>
                                        <x-text-input wire:model="card_number" class="w-full"
                                                      placeholder="به صورت عددی و بدون هیچ کاراکتر"/>
                                        <x-input-error class="mt-2" :messages="$errors->get('card_number')"/>
                                    </div>
                                    <div class="mt-4 space-y-1">
                                        <x-input-label value="شماره حساب (اختیاری)"/>
                                        <x-text-input wire:model="account_number" class="w-full"
                                                      placeholder=" به صورت عددی و بدون هیچ کاراکتر"/>
                                        <x-input-error class="mt-2" :messages="$errors->get('account_number')"/>
                                    </div>
                                    <div class="mt-4 space-y-1">
                                        <x-input-label value="شماره شبا (اختیاری)"/>
                                        <x-text-input wire:model="shaba" class="w-full"
                                                      placeholder=" به صورت عددی و بدون هیچ کاراکتر"/>
                                        <x-input-error class="mt-2" :messages="$errors->get('shaba')"/>
                                    </div>
                                    <div class="mt-4 space-y-1">
                                        <x-input-label value="رمز (اختیاری)"/>
                                        <x-text-input wire:model="password" class="w-full"
                                                      placeholder=" به صورت عددی و بدون هیچ کاراکتر"/>
                                        <x-input-error class="mt-2" :messages="$errors->get('password')"/>
                                    </div>
                                    <div class="mt-4 space-y-1">
                                        <x-input-label value="cvv2*"/>
                                        <x-text-input wire:model="cvv2" class="w-full" placeholder="cvv2 "/>
                                        <x-input-error class="mt-2" :messages="$errors->get('cvv2')"/>
                                    </div>
                                    <div class="mt-4 space-y-1">
                                        <x-input-label value="تاریخ انقضا*"/>
                                        <x-text-input wire:model="expiration_date" class="w-full"
                                                      placeholder=" با این فرمت: 1404/05"/>
                                        <x-input-error class="mt-2" :messages="$errors->get('expiration_date')"/>
                                    </div>
                                    <div class="mt-4 space-y-1">
                                        <x-input-label value="مبلغ اولیه* (به ریال وارد شود)"/>
                                        <x-text-input
                                            wire:model.live="amount" class="w-full"
                                            placeholder="به صورت عددی"/>
                                        <x-input-error class="mt-2" :messages="$errors->get('amount')"/>
                                        @if($words)
                                            <div class="mt-2 text-sm">
                                                {{ $words }} {{ $words!='ورودی معتبر نیست' ? 'ریال' : '' }}
                                            </div>
                                        @endif
                                    </div>
                                    <div class="mt-4 space-y-1">
                                        <x-input-label value="تحویل گیرنده*"/>
                                        <x-select-input
                                            :options="$users"
                                            wire:model="delivered_to"
                                            placeholder="لطفا تحویل گیرنده را انتخاب کنید"
                                        ></x-select-input>
                                        <x-input-error class="mt-2" :messages="$errors->get('delivered_to')"/>
                                    </div>
                                    <div class="mt-4 space-y-1">
                                        <x-input-label value="توضیحات (اختیاری)"/>
                                        <x-textbox
                                            class="w-full"
                                            :wire-model="'description'"
                                            :placeholder="'توضیحات را وارد کنید'"
                                        ></x-textbox>
                                        <x-input-error class="mt-2" :messages="$errors->get('description')"/>
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center justify-end gap-4 p-4">
                                <x-primary-button wire:target="store" wire:loading.remove type="submit">ایجاد
                                </x-primary-button>
                                <span wire:loading wire:target="store" class="text-gray-500">در حال پردازش...</span>
                            </div>
                        </form>
                    </x-modal>

                    <x-modal name="edit">
                        <form wire:submit="edit">
                            <div class="p-4 ">
                                <div class="flex items-center justify-between">
                                    <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200 leading-tight"
                                    >ویرایش حساب
                                    </h2>
                                </div>
                                <div class="grid grid-cols-2 gap-2">
                                    <div class="mt-4 space-y-1">
                                        <x-input-label value="بانک*"/>
                                        <x-select-input
                                            :options="$banks"
                                            wire:model="bank"
                                            placeholder="لطفا بانک را انتخاب کنید"
                                        ></x-select-input>
                                        <x-input-error class="mt-2" :messages="$errors->get('bank')"/>
                                    </div>
                                    <div class="mt-4 space-y-1">
                                        <x-input-label value="شماره کارت*"/>
                                        <x-text-input wire:model="card_number" class="w-full"
                                                      placeholder="به صورت عددی و بدون هیچ کاراکتر"/>
                                        <x-input-error class="mt-2" :messages="$errors->get('card_number')"/>
                                    </div>
                                    <div class="mt-4 space-y-1">
                                        <x-input-label value="شماره حساب (اختیاری)"/>
                                        <x-text-input wire:model="account_number" class="w-full"
                                                      placeholder=" به صورت عددی و بدون هیچ کاراکتر"/>
                                        <x-input-error class="mt-2" :messages="$errors->get('account_number')"/>
                                    </div>
                                    <div class="mt-4 space-y-1">
                                        <x-input-label value="شماره شبا (اختیاری)"/>
                                        <x-text-input wire:model="shaba" class="w-full"
                                                      placeholder=" به صورت عددی و بدون هیچ کاراکتر"/>
                                        <x-input-error class="mt-2" :messages="$errors->get('shaba')"/>
                                    </div>
                                    <div class="mt-4 space-y-1">
                                        <x-input-label value="رمز (اختیاری)"/>
                                        <x-text-input wire:model="password" class="w-full"
                                                      placeholder=" به صورت عددی و بدون هیچ کاراکتر"/>
                                        <x-input-error class="mt-2" :messages="$errors->get('password')"/>
                                    </div>
                                    <div class="mt-4 space-y-1">
                                        <x-input-label value="cvv2*"/>
                                        <x-text-input wire:model="cvv2" class="w-full" placeholder="cvv2 "/>
                                        <x-input-error class="mt-2" :messages="$errors->get('cvv2')"/>
                                    </div>
                                    <div class="mt-4 space-y-1">
                                        <x-input-label value="تاریخ انقضا*"/>
                                        <x-text-input wire:model="expiration_date" class="w-full"
                                                      placeholder=" با این فرمت: 1404/05"/>
                                        <x-input-error class="mt-2" :messages="$errors->get('expiration_date')"/>
                                    </div>
                                    <div class="mt-4 space-y-1">
                                        <x-input-label value="مبلغ اولیه* (به ریال وارد شود)"/>
                                        <x-text-input wire:model.live="amount" class="w-full"
                                                      placeholder="به صورت عددی"/>
                                        <x-input-error class="mt-2" :messages="$errors->get('amount')"/>
                                        @if($words)
                                            <div class="mt-2 text-sm">
                                                {{ $words }} {{ $words!='ورودی معتبر نیست' ? 'ریال' : '' }}
                                            </div>
                                        @endif
                                    </div>
                                    <div class="mt-4 space-y-1">
                                        <x-input-label value="تحویل گیرنده*"/>
                                        <x-select-input
                                            :options="$users"
                                            wire:model="delivered_to"
                                            placeholder="لطفا تحویل گیرنده را انتخاب کنید"
                                        ></x-select-input>
                                        <x-input-error class="mt-2" :messages="$errors->get('delivered_to')"/>
                                    </div>
                                    <div class="mt-4 space-y-1">
                                        <x-input-label value="توضیحات (اختیاری)"/>
                                        <x-textbox
                                            class="w-full"
                                            :wire-model="'description'"
                                            :placeholder="'توضیحات را وارد کنید'"
                                        ></x-textbox>
                                        <x-input-error class="mt-2" :messages="$errors->get('description')"/>
                                    </div>
                                </div>
                                <div class="mt-4 space-y-1">
                                    <x-input-label value="وضعیت*"/>
                                    <x-select-input
                                        :options="[1=>'فعال',0=>'غیرفعال']"
                                        wire:model="status"
                                        title="لطفا وضعیت را انتخاب کنید"
                                    ></x-select-input>
                                    <x-input-error class="mt-2" :messages="$errors->get('status')"/>
                                </div>
                            </div>
                            <div class="flex items-center justify-end gap-4 p-4">
                                <x-primary-button wire:target="edit" wire:loading.remove type="submit">ویرایش
                                </x-primary-button>
                                <span wire:loading wire:target="edit" class="text-gray-500">در حال پردازش...</span>
                            </div>
                        </form>
                    </x-modal>

                    <hr class="mt-2 border-gray-500 mb-2"/>
                    @livewire('tables.bank-accounts.bank-accounts-index-table')
                </div>
            </div>
        </div>
    </div>
</div>

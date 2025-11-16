<div>
    <script>
        jalaliDatepicker.startWatch({
            minDate: "attr",
            maxDate: "attr",
            hideAfterChange: true,
            time:true
        });
    </script>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            سرویس ها - فاکتورهای سرویس با کد {{ $service->id }}
        </h2>
    </x-slot>

    <x-modal name="create-invoice">
        <form wire:submit="makeInvoice">
            <div class="p-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200 leading-tight"
                    >ایجاد فاکتور
                    </h2>
                    <button x-on:click="$dispatch('close-modal', 'create-invoice')"
                            class="text-gray-500 dark:text-gray-400 hover:text-gray-700">
                        <x-icons.x class="h-6 w-6"/>
                    </button>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div class="mt-4 space-y-1">
                        <x-input-label value="تاریخ فاکتور*"/>
                        <x-text-input wire:model="payment_date"
                                      data-jdp
                                      data-jdp-max-date="today"
                                      class="w-full" placeholder="تاریخ فاکتور را وارد کنید"/>
                        <x-input-error class="mt-2" :messages="$errors->get('payment_date')"/>
                    </div>
                    <div class="mt-4 space-y-1">
                        <x-input-label value="تاریخ تمدید (اختیاری)"/>
                        <x-text-input wire:model="expire_at"
                                      data-jdp
                                      data-jdp-min-date="today"
                                      class="w-full" placeholder="تاریخ تمدید را وارد کنید"/>
                        <x-input-error class="mt-2" :messages="$errors->get('expire_at')"/>
                        <x-input-info
                                :messages="[
                                'در صورت ثبت نشدن تاریخ تمدید، در صفحه اصلی نمایش داده نخواهد شد',
                            ]"
                                type="info"
                                class="mb-4"/>
                    </div>
                    <div class="mt-4 space-y-1">
                        <x-input-label value="حساب بانکی*"/>
                        <x-select-input
                                :placeholder="'لطفا مقدار را انتخاب کنید'"
                                :options="$bank_accounts"
                                wire:model="bank_account"
                                title="لطفا انتخاب کنید"
                        />
                        <x-input-error class="mt-2" :messages="$errors->get('bank_account')"/>
                    </div>
                    <div class="mt-4 space-y-1">
                        <x-input-label value="مبلغ*"/>
                        <x-text-input
                                type="number"
                                wire:model.live="amount"
                                class="w-full" placeholder="مبلغ را وارد کنید"/>
                        <x-input-error class="mt-2" :messages="$errors->get('amount')"/>
                        @if($words)
                            <div class="mt-2 text-sm text-white">
                                {{ $words }} {{ $words!='ورودی معتبر نیست' ? 'ریال' : '' }}
                            </div>
                        @endif
                    </div>
                </div>
                <div class="my-4 space-y-1">
                    <x-input-label value="توضیحات (اختیاری)"/>
                    <x-textbox
                            class="w-full"
                            placeholder="توضیحات را وارد کنید"
                            wire:model="description"
                    />
                    <x-input-error class="mt-2" :messages="$errors->get('description')"/>
                </div>
                <div>
                    <x-input-label class="mb-2" value="فایل پیوست (اختیاری)"/>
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
            </div>
            <div class="flex items-center justify-end gap-4 p-4">
                <x-primary-button wire:loading.remove type="submit">ایجاد</x-primary-button>
                <span wire:loading class="text-gray-500">در حال پردازش...</span>
            </div>
        </form>
    </x-modal>

    <x-modal name="confirm-delete" :show="$errors->isNotEmpty()" focusable>
        <form wire:submit="delete()" class="p-6">
            <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                آیا مایل به حذف این مورد هستید؟
            </h2>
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

    <div class="py-12">
        <div class=" mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <a href="{{ route('services.index') }}">
                    <x-primary-button>بازگشت</x-primary-button>
                </a>
                @can('مدیریت سرویس ها | فاکتورهای سرویس | ایجاد فاکتور')
                    <x-success-button
                            x-on:click="$dispatch('open-modal', 'create-invoice');">فاکتور جدید
                    </x-success-button>
                @endcan
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    @if($service->allInvoices->isNotEmpty())
                        <div class="mt-3">
                            <livewire:tables.services.invoices-table :service="$service"/>
                        </div>
                    @else
                        هیچ فاکتوری برای این سرویس یافت نشد!
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

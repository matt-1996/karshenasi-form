
@script
<script>
    console.log('loaded')
    document.addEventListener('livewire:init', () => {
        // flatpickr("#time", {
        //     enableTime: true,
        //     noCalendar: true,
        //     dateFormat: "H:i",
        //     time_24hr: true
        // });
        function initDatePicker() {

            let input = $('#delivery_date_picker');

            if (!input.length) return;

            // Prevent double init
            if (input.data('datepicker')) {
                input.data('datepicker').destroy();
            }

            input.persianDatepicker({
                format: 'YYYY/MM/DD',
                autoClose: true,
                initialValue: true,
                minDate: new persianDate().valueOf(),
                calendar: {
                    persian: { locale: 'fa', leapYearMode: 'astronomical'}
                },
                onSelect: function(unix) {
                    let date = new persianDate(unix).format('YYYY/MM/DD');

                    input.val(date);

                    // Trigger Livewire update
                    input[0].dispatchEvent(new Event('input'));
                    @this.set('delivery_date', date);
                }
            });
        }

        initDatePicker();

        Livewire.hook('morph.updated', () => {
            initDatePicker();
        });

    });
</script>
@endscript
<div class="apple-wrapper">


    @if (session()->has('success'))
        <div
            x-data="{ show: true }"
            x-init="setTimeout(() => show = false, 5000)"
            x-show="show"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-x-5"
            x-transition:enter-end="opacity-100 translate-x-0"
            x-transition:leave="transition ease-in duration-300"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0 translate-x-5"
            class="fixed top-5 right-5 z-[9999] flex items-center gap-3
               rounded-xl border border-green-200 bg-white
               px-5 py-4 shadow-xl"
            role="alert"
        >
            <div class="flex h-10 w-10 items-center justify-center
                    rounded-full bg-green-100 text-green-600">
                <svg class="h-6 w-6" fill="none"
                     stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M5 13l4 4L19 7"/>
                </svg>
            </div>

            <div>
                <p class="font-semibold text-gray-900">
                    موفقیت آمیز!
                </p>
                <p class="text-sm text-gray-600">
                    {{ session('success') }}
                </p>
            </div>

            <button
                type="button"
                @click="show = false"
                class="ml-3 text-gray-400 hover:text-gray-700"
            >
                ✕
            </button>
        </div>
    @endif


@if($step === 1)
    <div class="apple-card">

        <h2 class="apple-title">انتخاب دستگاه</h2>

        {{-- Brand --}}
        <div class="apple-field">
            <label>برند</label>
            <div class="select-wrapper ">
                <select wire:model.live="brand" class="apple-select">
                    <option value="1" >انتخاب برند</option>
                @foreach($brands as $brand)
                        <option value="{{ $brand['id'] }}">{{ $brand['name'] }}</option>
                    @endforeach

                </select>
                <div wire:loading wire:target="brand" class="spinner"></div>
            </div>
        </div>

        {{-- Model --}}
        @if($models)
            <div class="apple-field fade-in">
                <label>مدل</label>
                <div class="select-wrapper">
                    <select wire:model.live="model" class="apple-select">
                        <option value="1">انتخاب مدل</option>
                        @foreach($models as $model)
                            <option value="{{ $model['id'] }}">{{ $model['name'] }}</option>
                        @endforeach
                    </select>
                    <div wire:loading wire:target="model" class="spinner"></div>
                </div>
            </div>
        @endif

        @if($price)
            <div class="price-box fade-in">
                <span class="price-label">قیمت</span>
                <span class="price-value"
                      id="price"
                      data-price="{{ $price }}"> {{ number_format($price) }} </span>
                <span class="currency">&nbsp;   تومان </span>
            </div>

            <!-- Continue Button -->
            <button wire:click="goToUserForm" class="apple-button mt-4">
                ادامه
            </button>
        @endif
    </div>
    @endif



    @if($step === 2)

        <div class="apple-card fade-in">

            <div class="back-wrapper">
                <button wire:click="goBack" class="back-button">
                    ← بازگشت
                </button>
            </div>


            <h2 class="apple-title">اطلاعات شما</h2>

            <div class="apple-field">
                <label>نام و نام خانوادگی</label>
                <input type="text" wire:model="name" class="apple-input">
                @error('name')
                <span class="text-red-500 text-sm mt-1 block"> *{{ $message }}</span>
                @enderror
            </div>



            <div class="apple-field">
                <label>شماره موبایل</label>
                <input type="text" wire:model="phone" class="apple-input">
                @error('phone')
                <span class="text-red-500 text-sm mt-1 block"> *{{ $message }}</span>
                @enderror
            </div>

            <div class="relative" style="padding-bottom: 1.5rem" x-data>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    محله
                    <span class="text-red-500">*</span>
                </label>

                <div class="relative">

                    {{-- Search input --}}
                    <input
                        type="text"
                        wire:model.live.debounce.300ms="neighborhoodSearch"
                        wire:focus="$set('showNeighborhoods', true)"
                        placeholder="نام محله را جستجو کنید..."
                        autocomplete="off"
                        class="w-full rounded-2xl border border-gray-200
                   bg-white px-4 py-3.5 pr-11 text-gray-900
                   placeholder:text-gray-400
                   shadow-sm transition-all duration-200
                   focus:border-blue-500 focus:ring-4
                   focus:ring-blue-500/10 outline-none"
                    >

                    {{-- Search icon --}}
                    <div class="absolute right-4 top-1/2 -translate-y-1/2
                    text-gray-400 pointer-events-none">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="w-5 h-5"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor">
                            <circle cx="11" cy="11" r="7"
                                    stroke-width="2"/>
                            <path stroke-width="2"
                                  stroke-linecap="round"
                                  d="m20 20-4-4"/>
                        </svg>
                    </div>

                    {{-- Clear button --}}
                    @if($neighborhood)
                        <button
                            type="button"
                            wire:click="clearNeighborhood"
                            class="absolute left-4 top-1/2 -translate-y-1/2
                       text-gray-400 hover:text-red-500 transition"
                        >
                            ✕
                        </button>
                    @endif

                </div>

                {{-- Dropdown results --}}
                @if($showNeighborhoods)
                    <div
                        x-on:click.outside="$wire.set('showNeighborhoods', false)"
                        class="absolute z-50 mt-2 w-full overflow-hidden
                   rounded-2xl border border-gray-100
                   bg-white shadow-xl shadow-gray-200/50"
                    >

                        <div class="max-h-60 overflow-y-auto p-2">

                            @forelse($neighborhoods as $item)

                                <button
                                    type="button"
                                    wire:key="neighborhood-{{ $item->id }}"
                                    wire:click="selectNeighborhood({{ $item->id }})"
                                    class="flex w-full items-center justify-between
                               rounded-xl px-4 py-3 text-right
                               text-sm text-gray-700
                               hover:bg-gray-50
                               hover:text-blue-600
                               transition-all duration-150"
                                >
                                    <span>{{ $item->name }}</span>

                                    @if($neighborhood === $item->name)
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                             class="w-5 h-5 text-blue-500"
                                             fill="none"
                                             viewBox="0 0 24 24"
                                             stroke="currentColor">
                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  stroke-width="2"
                                                  d="m5 12 4 4L19 6"/>
                                        </svg>
                                    @endif
                                </button>

                            @empty

                                <div class="px-4 py-6 text-center">
                                    <p class="text-sm text-gray-400">
                                        محله‌ای پیدا نشد
                                    </p>
                                </div>

                            @endforelse

                        </div>

                    </div>
                @endif

                {{-- Validation --}}
                @error('neighborhood')
                <p class="mt-2 text-sm text-red-500">
                    {{ $message }}
                </p>
                @enderror
            </div>


            <div class="apple-field">
                <label>آدرس کامل</label>
                <textarea wire:model="address" class="apple-textarea"></textarea>
                @error('address')
                <span class="text-red-500 text-sm mt-1 block"> *{{ $message }}</span>
                @enderror
            </div>

            <div class="apple-field " wire:ignore>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label>تاریخ</label>
                        <input
                            type="text"
                            id="delivery_date_picker"
                            class="apple-input"
                            wire:model="delivery_date"
                        >
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">ساعت</label>

                        {{-- Custom Time Picker --}}
                        <div>
                            <livewire:time-picker
                                wire:model="time"
                                :key="'time-picker'"
                            />

                            @error('time')
                            <span class="mt-2 block text-sm text-red-500">
                {{ $message }}
            </span>
                            @enderror
                        </div>
                    </div>
                </div>


            </div>
            <div class="apple-field " wire:ignore>
                <label>توضیحات</label>
                <input type="text" wire:model="description" class="apple-input">
            </div>


            <button
                type="button"
                wire:click="submitOrder"
                wire:loading.attr="disabled"
                wire:target="submitOrder"
                class="apple-button"
            >
    <span wire:loading.remove wire:target="submitOrder">
        ثبت سفارش
    </span>

                <span
                    wire:loading
                    wire:target="submitOrder"
                    class="inline-flex items-center gap-2"
                >
        <svg
            class="w-5 h-5 animate-spin"
            xmlns="http://www.w3.org/2000/svg"
            fill="none"
            viewBox="0 0 24 24"
        >
            <circle
                class="opacity-25"
                cx="12"
                cy="12"
                r="10"
                stroke="currentColor"
                stroke-width="4"
            />

            <path
                class="opacity-75"
                fill="currentColor"
                d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"
            />
        </svg>

        در حال ثبت سفارش...
    </span>
            </button>


        </div>

    @endif




</div>

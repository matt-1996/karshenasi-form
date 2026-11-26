
<div
    x-data="{ open: false }"
    @keydown.escape.window="open = false"
    @click.outside="open = false"
    class="relative w-full"
>
    {{-- Input --}}
    <button
        type="button"
        @click="open = !open"
        class="w-full flex items-center justify-between rounded-xl
               border border-gray-200 bg-white px-4 py-3
               text-gray-900 hover:border-gray-300"
    >
        <span class="{{ $value ? 'text-gray-900' : 'text-gray-400' }}">
            {{ $value
                ? \Carbon\Carbon::createFromFormat('H:i', $value)->format('h:i A')
                : 'انتخاب ساعت'
            }}
        </span>

        <span class="text-gray-400">◷</span>
    </button>

    {{-- Picker --}}
    <div
        x-cloak
        x-show="open"
        x-transition.opacity
        class="absolute z-50 mt-2 w-full min-w-0 rounded-2xl
       border border-gray-100 bg-white shadow-lg p-3 sm:p-5"
    >
        <div class="grid grid-cols-[1fr_auto_1fr_auto] items-center justify-items-center gap-2 sm:gap-4 w-full">

            {{-- Hour --}}
            <div class="flex flex-col items-center gap-2">
                <button type="button"
                        wire:click="incrementHour"
                        class="text-gray-400 hover:text-blue-500 text-xl">
                    ⌃
                </button>

                <input
                    type="text"
                    inputmode="numeric"
                    maxlength="2"
                    wire:model.live.debounce.300ms="hour"
                    class="w-14 text-center text-4xl font-light
                           text-blue-600 bg-transparent border-0
                           focus:ring-0 p-0 tabular-nums"
                >

                <span class="text-xs text-gray-400">ساعت</span>

                <button type="button"
                        wire:click="decrementHour"
                        class="text-gray-400 hover:text-blue-500 text-xl">
                    ⌄
                </button>
            </div>

            <span class="text-3xl text-gray-300">:</span>

            {{-- Minute --}}
            <div class="flex flex-col items-center gap-2">
                <button type="button"
                        wire:click="incrementMinute"
                        class="text-gray-400 hover:text-blue-500 text-xl">
                    ⌃
                </button>

                <input
                    type="text"
                    inputmode="numeric"
                    maxlength="2"
                    wire:model.live.debounce.300ms="minute"
                    class="w-14 text-center text-4xl font-light
                           text-blue-600 bg-transparent border-0
                           focus:ring-0 p-0 tabular-nums"
                >

                <span class="text-xs text-gray-400">دقیقه</span>

                <button type="button"
                        wire:click="decrementMinute"
                        class="text-gray-400 hover:text-blue-500 text-xl">
                    ⌄
                </button>
            </div>

            {{-- AM / PM --}}
            <div class="flex flex-col gap-2 min-w-0">
                <button
                    type="button"
                    wire:click="$set('period', 'AM')"
                    class="w-12 rounded-lg px-2 py-2 text-xs font-semibold transition
    {{ $period === 'AM'
        ? 'bg-blue-500 text-white'
        : 'bg-gray-100 text-gray-500' }}"
                >
                    AM
                </button>

                <button
                    type="button"
                    wire:click="$set('period', 'PM')"
                    class="w-12 rounded-lg px-2 py-2 text-xs font-semibold transition
    {{ $period === 'PM'
        ? 'bg-blue-500 text-white'
        : 'bg-gray-100 text-gray-500' }}"
                >
                    PM
                </button>
            </div>

        </div>

        {{-- Confirm --}}
        <button
            type="button"
            wire:click="confirmTime"
            @click="open = false"
            class="mt-5 w-full rounded-xl bg-blue-500
                   py-2.5 text-sm font-medium text-white
                   hover:bg-blue-600 transition"
        >
            تأیید
        </button>
    </div>
</div>

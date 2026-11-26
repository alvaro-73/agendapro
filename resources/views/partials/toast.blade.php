@if (session()->has('success') || session()->has('update') || session()->has('delete') || session()->has('warning') || session()->has('error'))

    @php
        if (session()->has('success')) {
            $message = session('success');
            $icon = '✓';
            $color = '#16a34a';
        } elseif (session()->has('update')) {
            $message = session('update');
            $icon = '✎';
            $color = '#ca8a04';
        } elseif (session()->has('delete')) {
            $message = session('delete');
            $icon = '×';
            $color = '#dc2626';
        } elseif (session()->has('error')) {
            $message = session('error');
            $icon = '!';
            $color = '#dc2626';
        } else {
            $message = session('warning');
            $icon = '⚠';
            $color = '#ca8a04';
        }
    @endphp

    <div
        x-data="{ show: true }"
        x-init="setTimeout(() => show = false, 4500)"
        x-show="show"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-x-8"
        x-transition:enter-end="opacity-100 translate-x-0"
        x-transition:leave="transition ease-in duration-300"
        x-transition:leave-start="opacity-100 translate-x-0"
        x-transition:leave-end="opacity-0 translate-x-8"
        class="fixed top-5 right-5 z-50 flex flex-col rounded-xl shadow-xl overflow-hidden max-w-sm w-full"
        style="background-color: {{ $color }}; color: white;"
        role="alert"
    >
        <div class="flex items-center gap-3 px-6 py-4">

            <span class="text-2xl font-bold">
                {{ $icon }}
            </span>

            <span class="font-semibold flex-1">
                {{ $message }}
            </span>

            <button
                type="button"
                x-on:click="show = false"
                class="text-white text-xl font-bold hover:opacity-70"
            >
                ×
            </button>

        </div>

        <div class="h-1 w-full bg-white/30">
            <div class="h-full bg-white toast-progress"></div>
        </div>
    </div>

    <style>
        @keyframes toastProgress {
            from { width: 100%; }
            to { width: 0%; }
        }

        .toast-progress {
            animation: toastProgress 4.5s linear forwards;
        }
    </style>

@endif

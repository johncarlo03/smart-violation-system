<div x-data="{
        open: false,
        message: '',
        student: '',
        offense: '',
        action: '',
        timer: null
    }" x-on:show-violation-toast.window="
        message = $event.detail.message;
        student = $event.detail.student;
        offense = $event.detail.offense;
        action = $event.detail.action;
        open = true;
        playNotificationChime();
        clearTimeout(timer);
        timer = setTimeout(() => open = false, 5000);
    " x-show="open" x-transition x-cloak class="fixed top-5 right-5 z-[100] w-[calc(100%-2.5rem)] max-w-sm">
        <div class="bg-white rounded-2xl shadow-2xl border border-gray-200/80 p-5">
            <div class="flex items-start gap-3">

                <div class="w-10 h-10 rounded-xl bg-amber-50 border border-amber-200/80 text-amber-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                </div>

                <div class="flex-1 min-w-0">
                    <div class="font-black text-sm text-gray-900">
                        {{ __('Violation Notification') }}
                    </div>

                    <p class="text-xs sm:text-sm text-gray-600 mt-1" x-text="message"></p>

                    <div class="mt-3 p-2.5 rounded-xl bg-gray-50 border border-gray-100 text-xs text-gray-600 space-y-1">
                        <p class="truncate">
                            <span class="font-bold text-gray-800">Student:</span>
                            <span x-text="student"></span>
                        </p>
                        <p class="truncate">
                            <span class="font-bold text-gray-800">Offense:</span>
                            <span x-text="offense"></span>
                        </p>
                    </div>

                    <div class="text-[10px] text-amber-700 font-black tracking-wider uppercase mt-2.5" x-text="action">
                    </div>
                </div>

                <button type="button" x-on:click="open = false"
                    class="w-7 h-7 rounded-lg text-gray-400 hover:text-gray-700 hover:bg-gray-100 flex items-center justify-center text-lg leading-none transition shrink-0 cursor-pointer"
                    aria-label="Close notification">
                    &times;
                </button>
            </div>
        </div>
    </div>
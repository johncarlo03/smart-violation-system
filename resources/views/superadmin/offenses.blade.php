<x-app-layout>
    <div class="min-h-screen bg-gray-50 flex flex-col md:flex-row">
        @include('layouts.superadmin-nav')

        <div class="flex-1 flex flex-col min-w-0">
            <main class="p-4 sm:p-6 lg:p-10">

                <div class="max-w-7xl mx-auto">

                    {{-- Header --}}
                    <div class="mb-6 sm:mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div class="min-w-0">
                            <h2 class="text-2xl sm:text-3xl font-black text-gray-900 tracking-tight">
                                Offense & Rule Management
                            </h2>
                            <p class="text-xs sm:text-sm text-gray-500 mt-1">
                                Create, view, and modify student handbook violations and graduated penalties.
                            </p>
                        </div>

                        <button type="button" onclick="document.getElementById('create-modal').showModal()"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-[#1f2937] hover:bg-gray-800 text-white px-4 py-2.5 rounded-xl text-xs font-black uppercase tracking-wider shadow-xs transition shrink-0 cursor-pointer">
                            <span>+ Add New Rule</span>
                        </button>
                    </div>

                    {{-- Flash Success --}}
                    @if(session('success'))
                        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 rounded-2xl flex items-center gap-3 shadow-xs">
                            <div class="w-8 h-8 rounded-xl bg-emerald-100 flex items-center justify-center text-emerald-700 shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <p class="text-xs sm:text-sm font-semibold text-emerald-900 break-words">{{ session('success') }}</p>
                        </div>
                    @endif

                    {{-- Duplicate / Validation Error --}}
                    @if($errors->any())
                        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-2xl text-xs sm:text-sm text-red-700 space-y-1">
                            @foreach($errors->all() as $error)
                                <p class="font-medium break-words">{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    {{-- Offenses Card --}}
                    <div class="w-full bg-white rounded-2xl border border-gray-200/80 shadow-xs overflow-hidden">
                        <div class="px-5 sm:px-6 py-4 sm:py-5 border-b border-gray-100 bg-gray-50/70 flex flex-wrap justify-between items-center gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-10 h-10 rounded-xl bg-amber-50 border border-amber-200/80 text-amber-600 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M20.618 5.984A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016zM12 9v2m0 4h.01" />
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <h3 class="text-base sm:text-lg font-black text-gray-900 truncate">
                                        Student Handbook Offenses & Rules
                                    </h3>
                                    <p class="text-xs text-gray-500">
                                        Configured infractions ordered by severity category.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="min-w-0">
                            <livewire:offense-table />
                        </div>
                    </div>

                </div>

            </main>
        </div>
    </div>

    {{-- Create New Rule Modal --}}
    <dialog id="create-modal"
        class="backdrop:bg-gray-900/60 rounded-2xl p-0 w-[calc(100%-1.5rem)] max-w-lg max-h-[90vh] overflow-y-auto shadow-2xl border border-gray-200/80 m-auto bg-white">
        <div class="px-5 sm:px-6 py-4 border-b border-gray-100 bg-gray-50/70 flex justify-between items-center gap-3">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-9 h-9 rounded-xl bg-amber-50 border border-amber-200/80 text-amber-600 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <h3 class="text-base sm:text-lg font-black text-gray-900 truncate">Create New Rule</h3>
                    <p class="text-xs text-gray-500">Define infraction details and 1st–3rd offense penalties.</p>
                </div>
            </div>
            <button type="button" onclick="document.getElementById('create-modal').close()"
                class="w-8 h-8 rounded-lg text-gray-400 hover:text-gray-700 hover:bg-gray-100 flex items-center justify-center text-xl leading-none transition shrink-0 cursor-pointer"
                aria-label="Close modal">&times;</button>
        </div>

        <form id="create-offense-form" action="{{ route('superadmin.offenses.store') }}" method="POST" class="p-5 sm:p-6 space-y-5">
            @csrf

            <div class="space-y-4">
                <div>
                    <label for="create-offense-name" class="block text-xs font-black uppercase tracking-wider text-gray-600 mb-1.5">
                        Offense Name <span class="text-red-600">*</span>
                    </label>
                    <input id="create-offense-name" type="text" name="name" required
                        class="w-full border-gray-200 rounded-xl shadow-xs text-base sm:text-sm font-medium text-gray-800 placeholder:text-gray-400 focus:border-[#1f2937] focus:ring-[#1f2937]"
                        placeholder="e.g., Dress code violation">
                </div>

                <div>
                    <label for="create-offense-category" class="block text-xs font-black uppercase tracking-wider text-gray-600 mb-1.5">
                        Category <span class="text-red-600">*</span>
                    </label>
                    <select id="create-offense-category" name="category" required
                        class="w-full border-gray-200 rounded-xl shadow-xs text-base sm:text-sm font-medium text-gray-800 focus:border-[#1f2937] focus:ring-[#1f2937]">
                        <option value="" disabled selected>Select a category</option>
                        <option value="Academic">Academic</option>
                        <option value="Non-Academic">Non-Academic</option>
                        <option value="Serious">Serious</option>
                        <option value="Very Serious">Very Serious</option>
                    </select>
                </div>
            </div>

            <div class="space-y-3 pt-2">
                <div class="flex items-center gap-2">
                    <span class="text-[11px] font-black uppercase tracking-[0.15em] text-gray-400">
                        Graduated Penalties <span class="text-red-600">*</span>
                    </span>
                    <div class="h-px flex-1 bg-gray-100"></div>
                </div>

                <div class="space-y-3 bg-gray-50/80 p-4 rounded-xl border border-gray-200/80">
                    @for ($i = 1; $i <= 3; $i++)
                        <div>
                            <label for="create-penalty-{{ $i }}" class="block text-xs font-black uppercase tracking-wider text-gray-600 mb-1.5">
                                {{ \Illuminate\Support\Number::ordinal($i) }} Offense Penalty <span class="text-red-600">*</span>
                            </label>
                            <textarea id="create-penalty-{{ $i }}" name="penalties[{{ $i }}][description]" required rows="2"
                                placeholder="Enter sanction for {{ \Illuminate\Support\Number::ordinal($i) }} offense..."
                                class="w-full border-gray-200 bg-white rounded-xl shadow-xs focus:border-[#1f2937] focus:ring-[#1f2937] p-2.5 text-base sm:text-sm font-medium text-gray-800 placeholder:text-gray-400"></textarea>
                        </div>
                    @endfor
                </div>
            </div>

            <div class="flex flex-col-reverse sm:flex-row justify-end gap-2 pt-4 border-t border-gray-100">
                <button type="button" onclick="document.getElementById('create-modal').close()"
                    class="w-full sm:w-auto px-4 py-2.5 rounded-xl border border-gray-300 bg-white hover:bg-gray-100 text-gray-700 text-xs font-bold uppercase tracking-wider transition cursor-pointer">
                    Cancel
                </button>
                <button type="submit"
                    class="w-full sm:w-auto bg-[#1f2937] hover:bg-gray-800 text-white px-5 py-2.5 rounded-xl text-xs font-black uppercase tracking-wider shadow-xs transition cursor-pointer">
                    Create Rule
                </button>
            </div>
        </form>
    </dialog>
</x-app-layout>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Close modals on backdrop click
        document.querySelectorAll('dialog').forEach(dialog => {
            dialog.addEventListener('click', function (event) {
                if (event.target === dialog) {
                    dialog.close();
                }
            });
        });

        document.addEventListener('submit', function (event) {
            const form = event.target.closest('.delete-offense-form');
            if (!form) return;

            event.preventDefault();

            const offenseName = form.dataset.name;

            Swal.fire({
                title: 'Are you sure?',
                text: `You are about to permanently delete "${offenseName}". This action cannot be undone!`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#b91c1c',
                cancelButtonColor: '#4b5563',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel',
                background: '#ffffff',
                customClass: {
                    popup: 'rounded-2xl',
                    confirmButton: 'px-4 py-2 rounded-xl text-xs font-bold uppercase tracking-wider',
                    cancelButton: 'px-4 py-2 rounded-xl text-xs font-bold uppercase tracking-wider'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>
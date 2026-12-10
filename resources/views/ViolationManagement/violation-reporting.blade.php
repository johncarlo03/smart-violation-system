<x-app-layout>
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
    <script
        src="https://cdn.jsdelivr.net/npm/browser-image-compression@2.0.2/dist/browser-image-compression.js"></script>

    <style>
        .ts-dropdown {
            z-index: 9999 !important;
            border-radius: 0.75rem !important;
            border-color: #e5e7eb !important;
            box-shadow: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1) !important;
            overflow: hidden;
            margin-top: 0.25rem;
        }

        .ts-wrapper.single .ts-control {
            border-radius: 0.75rem !important;
            border-color: #e5e7eb !important;
            background-color: rgb(249 250 251 / 0.5) !important;
            padding: 0.625rem 0.875rem !important;
            min-height: 2.75rem;
            box-shadow: 0 1px 2px 0 rgb(0 0 0 / 0.03) !important;
            font-size: 0.875rem;
            font-weight: 500;
            color: #1f2937;
            transition: all 150ms ease;
        }

        .ts-wrapper.single.focus .ts-control {
            background-color: #ffffff !important;
            border-color: #1f2937 !important;
            box-shadow: 0 0 0 1px #1f2937 !important;
        }

        @media (max-width: 639px) {

            .ts-wrapper.single .ts-control,
            .ts-wrapper .ts-control input {
                font-size: 16px !important;
            }
        }
    </style>

    @php
        $roleLabels = [
            2 => ['title' => "Campus Safety Officer's Dashboard", 'badge' => 'CSO Portal'],
            3 => ['title' => 'SAO Violation Report', 'badge' => 'Student Affairs Office'],
            5 => ['title' => "Teaching Staff's Dashboard", 'badge' => 'Faculty Portal'],
            6 => ['title' => 'Chairman Violation Report', 'badge' => 'Department Chairman'],
            7 => ['title' => 'Dean Violation Report', 'badge' => 'College Dean'],
        ];
        $currentRoleMeta = $roleLabels[(int) Auth::user()->role] ?? ['title' => 'Report Violation', 'badge' => 'Reporting Portal'];
    @endphp
    @include('ViolationManagement.partials.notification')
    {{-- Student Identity Confirmation Modal --}}
    <div id="studentInfoModal"
        class="fixed inset-0 z-[60] hidden bg-gray-900/60 flex items-center justify-center p-4 sm:p-6 overflow-y-auto"
        role="dialog" aria-modal="true" aria-labelledby="student-modal-title">
        <div
            class="bg-white rounded-2xl border border-gray-200/80 shadow-2xl max-w-md w-full max-h-[90vh] overflow-hidden my-auto flex flex-col">

            {{-- Modal Header --}}
            <div
                class="px-5 py-4 border-b border-gray-100 bg-gray-50/70 flex items-center justify-between gap-3 shrink-0">
                <div class="flex items-center gap-2.5">
                    <div
                        class="w-8 h-8 rounded-xl bg-indigo-50 border border-indigo-200/80 text-indigo-600 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <div>
                        <h3 id="student-modal-title" class="text-sm font-black text-gray-900">Verify Student Identity
                        </h3>
                        <p class="text-[11px] text-gray-500">Confirm student details before filing report.</p>
                    </div>
                </div>
                <button type="button" onclick="closeInfoModal()" aria-label="Close modal"
                    class="w-8 h-8 rounded-lg text-gray-400 hover:text-gray-700 hover:bg-gray-100 flex items-center justify-center text-xl leading-none transition cursor-pointer">
                    &times;
                </button>
            </div>

            {{-- Modal Body --}}
            <div class="p-5 sm:p-6 text-center overflow-y-auto space-y-4">
                <div>
                    <img id="modal_student_photo" src="/images/default-avatar.png"
                        onerror="this.onerror=null; this.src='/images/default-avatar.png';" alt="Student photo"
                        class="w-24 h-24 sm:w-28 sm:h-28 rounded-full mx-auto object-cover border-4 border-indigo-500 shadow-md bg-gray-100">
                </div>

                <div>
                    <h4 id="modal_student_name" class="text-lg sm:text-xl font-black text-gray-900 break-words"></h4>
                    <p id="modal_student_details" class="text-xs text-gray-500 mt-0.5 break-words"></p>
                </div>

                <div
                    class="grid grid-cols-2 gap-3 text-left bg-gray-50/80 border border-gray-200/80 p-4 rounded-xl text-xs">
                    <div class="min-w-0">
                        <span class="text-[10px] font-black uppercase tracking-wider text-gray-400 block mb-0.5">Student
                            ID</span>
                        <span id="modal_student_id" class="font-bold text-gray-900 break-all"></span>
                    </div>
                    <div class="min-w-0">
                        <span class="text-[10px] font-black uppercase tracking-wider text-gray-400 block mb-0.5">Year
                            Level</span>
                        <span id="modal_student_year" class="font-bold text-gray-900"></span>
                    </div>
                    <div class="min-w-0">
                        <span
                            class="text-[10px] font-black uppercase tracking-wider text-gray-400 block mb-0.5">Course</span>
                        <span id="modal_student_course" class="font-bold text-indigo-700 break-words"></span>
                    </div>
                    <div class="min-w-0">
                        <span
                            class="text-[10px] font-black uppercase tracking-wider text-gray-400 block mb-0.5">Department</span>
                        <span id="modal_student_department" class="font-bold text-indigo-700 break-words"></span>
                    </div>
                </div>

                <div class="pt-2 flex flex-col-reverse sm:flex-row gap-2.5">
                    <button type="button" onclick="closeInfoModal()"
                        class="w-full sm:flex-1 px-4 py-2.5 rounded-xl border border-gray-300 bg-white hover:bg-gray-100 text-gray-700 text-xs font-bold uppercase tracking-wider transition cursor-pointer">
                        Close
                    </button>
                    <button type="button" onclick="closeInfoModal()"
                        class="w-full sm:flex-1 px-4 py-2.5 rounded-xl bg-[#1f2937] hover:bg-gray-800 text-white text-xs font-black uppercase tracking-wider shadow-xs transition cursor-pointer">
                        Confirm Identity
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Violation Category & Specific Offense Modal --}}
    <div id="violationModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title"
        role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-full p-4 sm:p-6">
            <div class="fixed inset-0 transition-opacity bg-gray-900/60" aria-hidden="true" onclick="closeModal()">
            </div>

            <div
                class="relative z-10 w-full max-w-2xl overflow-visible text-left transition-all transform bg-white rounded-2xl border border-gray-200/80 shadow-2xl my-auto">

                {{-- Modal Header --}}
                <div
                    class="px-5 sm:px-6 py-4 bg-gray-50/70 border-b border-gray-100 rounded-t-2xl flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <div
                            class="w-9 h-9 rounded-xl bg-indigo-50 border border-indigo-200/80 text-indigo-600 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-base sm:text-lg font-black text-gray-900 truncate" id="modal-title">
                                Select Violation Type
                            </h3>
                            <p class="text-xs text-gray-500">Choose a category to browse specific handbook offenses.</p>
                        </div>
                    </div>

                    <button type="button" onclick="closeModal()" aria-label="Close modal"
                        class="w-8 h-8 rounded-lg text-gray-400 hover:text-gray-700 hover:bg-gray-100 flex items-center justify-center text-xl leading-none transition shrink-0 cursor-pointer">
                        &times;
                    </button>
                </div>

                {{-- Modal Body --}}
                <div class="p-5 sm:p-6 space-y-5">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @if(auth()->user()->role != 2)
                            <button type="button" onclick="showOffenses('Academic')"
                                class="group p-4 rounded-xl border border-gray-200/80 bg-gray-50/50 hover:bg-indigo-50/60 hover:border-indigo-300 text-left transition min-w-0 cursor-pointer">
                                <span class="font-black text-sm text-gray-900 group-hover:text-indigo-900 block">Academic
                                    Violations</span>
                                <span class="text-xs text-gray-500 mt-0.5 block">e.g., Cheating, Plagiarism</span>
                            </button>
                        @endif

                        <button type="button" onclick="showOffenses('Non-Academic')"
                            class="group p-4 rounded-xl border border-gray-200/80 bg-gray-50/50 hover:bg-emerald-50/60 hover:border-emerald-300 text-left transition min-w-0 cursor-pointer">
                            <span
                                class="font-black text-sm text-gray-900 group-hover:text-emerald-900 block">Non-Academic
                                Offenses</span>
                            <span class="text-xs text-gray-500 mt-0.5 block">e.g., Dress code, ID violations</span>
                        </button>

                        <button type="button" onclick="showOffenses('Serious')"
                            class="group p-4 rounded-xl border border-gray-200/80 bg-gray-50/50 hover:bg-amber-50/60 hover:border-amber-300 text-left transition min-w-0 cursor-pointer">
                            <span class="font-black text-sm text-gray-900 group-hover:text-amber-900 block">Serious
                                Offenses</span>
                            <span class="text-xs text-gray-500 mt-0.5 block">e.g., Vandalism, Smoking</span>
                        </button>

                        <button type="button" onclick="showOffenses('Very Serious')"
                            class="group p-4 rounded-xl border border-gray-200/80 bg-gray-50/50 hover:bg-red-50/60 hover:border-red-300 text-left transition min-w-0 cursor-pointer">
                            <span class="font-black text-sm text-gray-900 group-hover:text-red-900 block">Very Serious
                                Offenses</span>
                            <span class="text-xs text-gray-500 mt-0.5 block">e.g., Drugs, Theft, Violence</span>
                        </button>
                    </div>

                    <div id="offenseList" class="hidden pt-4 border-t border-gray-100 space-y-3">
                        <div class="flex items-center justify-between">
                            <label for="specificOffense" id="categoryTitle"
                                class="text-[11px] font-black uppercase tracking-[0.12em] text-indigo-700"></label>
                            <span class="text-[11px] text-gray-400 font-medium">Search or select specific
                                violation</span>
                        </div>

                        <select id="specificOffense"
                            class="block w-full border-gray-200 rounded-xl shadow-xs text-base sm:text-sm">
                        </select>

                        <div class="pt-1 flex justify-end">
                            <button type="button" onclick="confirmViolation()"
                                class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-[#1f2937] hover:bg-gray-800 text-white text-xs font-black uppercase tracking-wider shadow-xs transition cursor-pointer">
                                Confirm Selection
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Modal Footer --}}
                <div class="px-5 sm:px-6 py-3.5 bg-gray-50/70 border-t border-gray-100 rounded-b-2xl flex justify-end">
                    <button type="button" onclick="closeModal()"
                        class="w-full sm:w-auto px-4 py-2 rounded-xl border border-gray-300 bg-white hover:bg-gray-100 text-gray-700 text-xs font-bold uppercase tracking-wider transition cursor-pointer">
                        Cancel
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Page Content --}}
    <div class="py-6 sm:py-10 bg-gray-50 min-h-screen overflow-x-clip">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6 sm:space-y-8 min-w-0">

            {{-- Page Header --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 min-w-0">
                <div class="min-w-0">
                    <div class="flex items-center gap-2.5 flex-wrap">
                        <h2 class="text-2xl sm:text-3xl font-black text-gray-900 tracking-tight truncate">
                            {{ $currentRoleMeta['title'] }}
                        </h2>
                        <span
                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-indigo-50 text-indigo-700 border border-indigo-200/80">
                            {{ $currentRoleMeta['badge'] }}
                        </span>
                    </div>
                    <p class="text-xs sm:text-sm text-gray-500 mt-1">
                        Scan a student RFID or search by name/ID to file an official violation report.
                    </p>
                </div>
            </div>

            {{-- Status / Error Alerts --}}
            @if (session('status'))
                <div
                    class="p-4 bg-emerald-50 border border-emerald-200 rounded-2xl text-emerald-800 text-xs sm:text-sm font-bold flex items-center gap-2.5 shadow-xs">
                    <span class="w-2 h-2 rounded-full bg-emerald-600 shrink-0"></span>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div
                    class="p-4 bg-red-50 border border-red-200 rounded-2xl text-red-700 text-xs sm:text-sm space-y-1 shadow-xs">
                    @foreach ($errors->all() as $error)
                        <p class="font-semibold">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            {{-- Report Form Card --}}
            <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs overflow-hidden min-w-0">
                {{-- Card Header --}}
                <div class="px-5 sm:px-6 py-4 sm:py-5 border-b border-gray-100 bg-gray-50/70 flex items-center gap-3">
                    <div
                        class="w-10 h-10 rounded-xl bg-indigo-50 border border-indigo-200/80 text-indigo-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <h3 class="text-base sm:text-lg font-black text-gray-900">Report New Violation</h3>
                        <p class="text-xs text-gray-500">Complete all required fields accurately before submitting.</p>
                    </div>
                </div>

                {{-- Form Body --}}
                <form id="violationForm" method="POST" action="{{ route('violations.store') }}"
                    enctype="multipart/form-data" class="p-5 sm:p-6 space-y-5 min-w-0">
                    @csrf

                    {{-- Student Search / RFID --}}
                    <div class="min-w-0">
                        <label for="student_id"
                            class="block text-[11px] font-black uppercase tracking-[0.12em] text-gray-500 mb-2">
                            Scan RFID or Search Student
                        </label>
                        <select id="student_id" name="student_id"
                            placeholder="Search by student name, ID number, or RFID..."
                            class="w-full text-base sm:text-sm">
                            <option value="">-- Select or Scan --</option>
                        </select>
                    </div>

                    {{-- Violation Category & Type --}}
                    <div class="min-w-0">
                        <label for="type_display"
                            class="block text-[11px] font-black uppercase tracking-[0.12em] text-gray-500 mb-2">
                            Violation Category &amp; Type
                        </label>
                        <div class="flex flex-col sm:flex-row gap-2.5 min-w-0">
                            <input type="text" id="type_display" readonly required
                                placeholder="Click 'Browse Offenses' to select violation..."
                                class="w-full rounded-xl border-gray-200 bg-gray-50/80 text-base sm:text-sm font-semibold text-gray-800 placeholder:text-gray-400 placeholder:font-normal shadow-xs focus:border-[#1f2937] focus:ring-[#1f2937] min-w-0 cursor-pointer"
                                onclick="openModal()" />
                            <input type="hidden" name="offense_id" id="type_hidden">

                            <button type="button" onclick="openModal()"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl border border-indigo-200 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-black uppercase tracking-wider transition shrink-0 cursor-pointer">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                                </svg>
                                <span>Browse Offenses</span>
                            </button>
                        </div>
                        <x-input-error :messages="$errors->get('offense_id')" class="mt-1.5" />
                    </div>

                    {{-- Incident Details --}}
                    <div class="min-w-0">
                        <label for="description"
                            class="block text-[11px] font-black uppercase tracking-[0.12em] text-gray-500 mb-2">
                            Incident Details
                        </label>
                        <textarea name="description" id="description" required rows="4"
                            placeholder="Describe what happened, including location, time, and relevant context..."
                            class="w-full rounded-xl border-gray-200 bg-gray-50/50 text-base sm:text-sm font-medium text-gray-800 placeholder:text-gray-400 shadow-xs focus:bg-white focus:border-[#1f2937] focus:ring-[#1f2937] transition">{{ old('description') }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-1.5" />
                    </div>

                    {{-- Evidence Photo --}}
                    <div class="min-w-0">
                        <label for="evidence_image"
                            class="block text-[11px] font-black uppercase tracking-[0.12em] text-gray-500 mb-2">
                            Evidence Photo
                            <span class="font-semibold text-gray-400 normal-case tracking-normal">(Optional)</span>
                        </label>
                        <input type="file" onchange="handleImageUpload(event)" name="evidence_image" id="evidence_image"
                            accept="image/*" class="block w-full text-xs sm:text-sm text-gray-600 border border-gray-200 bg-gray-50/50 rounded-xl p-2
                                file:mr-3 sm:file:mr-4 file:py-1.5 file:px-3.5
                                file:rounded-lg file:border-0
                                file:text-xs file:font-black file:uppercase file:tracking-wider
                                file:bg-indigo-50 file:text-indigo-700
                                hover:file:bg-indigo-100 transition cursor-pointer">
                        <p id="upload-status" class="mt-1.5 text-[11px] font-medium text-gray-400">
                            Formats: JPG, PNG. Maximum 2MB (auto-optimized before upload).
                        </p>
                    </div>

                    {{-- Submit Action --}}
                    <div
                        class="pt-3 border-t border-gray-100 flex flex-col sm:flex-row sm:items-center justify-end gap-3">
                        <button type="submit" id="submit-report-btn"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-[#1f2937] hover:bg-gray-800 disabled:opacity-50 text-white text-xs font-black uppercase tracking-wider shadow-xs transition cursor-pointer">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Submit Violation Report</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('violationForm').addEventListener('submit', function (event) {
            const studentId = document.getElementById('student_id').value;
            const offenseId = document.getElementById('type_hidden').value;

            if (!studentId) {
                event.preventDefault();

                Swal.fire({
                    icon: 'warning',
                    title: 'Student Required',
                    text: 'Please select a student before submitting the report.',
                    confirmButtonText: 'Okay',
                    confirmButtonColor: '#1f2937'
                }).then(() => {
                    document.getElementById('student_id').focus();
                });

                return;
            }

            if (!offenseId) {
                event.preventDefault();

                Swal.fire({
                    icon: 'warning',
                    title: 'Offense Required',
                    text: 'Please select an offense before submitting the report.',
                    confirmButtonText: 'Select Offense',
                    confirmButtonColor: '#1f2937'
                }).then((result) => {
                    if (result.isConfirmed) {
                        openModal();
                    }
                });

                return;
            }
        });

        async function handleImageUpload(event) {
            const imageFile = event.target.files[0];
            if (!imageFile) return;

            const submitBtn = document.getElementById('submit-report-btn');
            const statusText = document.getElementById('upload-status');
            const originalBtnHtml = submitBtn.innerHTML;

            submitBtn.disabled = true;
            submitBtn.innerText = 'Optimizing Image...';
            if (statusText) {
                statusText.innerText = 'Compressing image for upload...';
                statusText.className = 'mt-1.5 text-[11px] font-bold text-indigo-600';
            }

            const options = {
                maxSizeMB: 0.8,
                maxWidthOrHeight: 1280,
                useWebWorker: true,
            };

            try {
                const compressedFile = await imageCompression(imageFile, options);

                const dataTransfer = new DataTransfer();
                dataTransfer.items.add(new File([compressedFile], imageFile.name, {
                    type: imageFile.type,
                }));

                event.target.files = dataTransfer.files;

                if (statusText) {
                    statusText.innerText = `Image optimized (${(compressedFile.size / 1024).toFixed(0)} KB) and ready to upload.`;
                    statusText.className = 'mt-1.5 text-[11px] font-bold text-emerald-700';
                }
            } catch (error) {
                if (statusText) {
                    statusText.innerText = 'Could not compress image. Original file will be uploaded.';
                    statusText.className = 'mt-1.5 text-[11px] font-bold text-amber-700';
                }
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnHtml;
            }
        }

        const offensesByGroup = @json(\App\Models\Offense::all()->groupBy('category'));

        function openModal() {
            document.getElementById('violationModal').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('violationModal').classList.add('hidden');
        }

        function showOffenses(category) {
            const list = document.getElementById('offenseList');
            const title = document.getElementById('categoryTitle');

            list.classList.remove('hidden');
            title.innerText = category + ' Offenses';
            title.dataset.category = category;

            offenseSelect.clear();
            offenseSelect.clearOptions();

            const categoryOffenses = offensesByGroup[category] || [];

            categoryOffenses.forEach(offense => {
                offenseSelect.addOption({
                    value: offense.id,
                    text: offense.name
                });
            });

            offenseSelect.refreshOptions(false);
            offenseSelect.open();
        }

        function confirmViolation() {
            const selectedId = offenseSelect.getValue();

            if (!selectedId) {
                return;
            }

            const selectedOption = offenseSelect.options[selectedId];
            const selectedName = selectedOption.text;
            const titleEl = document.getElementById('categoryTitle');
            const category = titleEl.dataset.category || titleEl.innerText;

            document.getElementById('type_display').value = `${category}: ${selectedName}`;
            document.getElementById('type_hidden').value = selectedId;

            closeModal();
        }

        function closeInfoModal() {
            document.getElementById('studentInfoModal').classList.add('hidden');
        }

        const offenseSelect = new TomSelect("#specificOffense", {
            dropdownParent: 'body',
            searchField: ["text"],
            maxOptions: 20,
            placeholder: "Search specific offense...",
            allowEmptyOption: true,
        });

        new TomSelect("#student_id", {
            valueField: "id",
            labelField: "name",
            searchField: ["name", "id_number", "rfid"],
            maxOptions: 10,

            onChange: function (value) {
                if (!value) return;

                const data = this.options[value];
                const studentDeptId = data.department_id;
                const studentPhoto = document.getElementById('modal_student_photo');

                studentPhoto.classList.remove('border-red-700', 'border-blue-800', 'border-green-800', 'border-yellow-500', 'border-indigo-500');
                const ringColors = {
                    1: 'border-red-700',
                    2: 'border-blue-800',
                    3: 'border-green-800',
                    4: 'border-yellow-500'
                };

                const ringClass = ringColors[studentDeptId] || 'border-indigo-500';
                studentPhoto.classList.add(ringClass);

                document.getElementById('modal_student_name').innerText = data.name || 'Unknown Student';
                document.getElementById('modal_student_details').innerText = data.email || '';
                document.getElementById('modal_student_id').innerText = data.id_number || 'N/A';
                document.getElementById('modal_student_course').innerText = data.course_name || 'N/A';
                document.getElementById('modal_student_department').innerText = data.dept_name || 'N/A';
                document.getElementById('modal_student_year').innerText = data.year_level ? `Year ${data.year_level}` : 'N/A';
                studentPhoto.src = data.profile_photo_url || '/images/default-avatar.png';

                document.getElementById('studentInfoModal').classList.remove('hidden');
            },

            load: function (query, callback) {
                if (!query.length) return callback();

                fetch(`/students/search?q=${encodeURIComponent(query)}`)
                    .then(response => response.json())
                    .then(data => callback(data))
                    .catch(() => callback());
            },

            render: {
                option: function (item, escape) {
                    const badgeColor = item.badge_color || 'bg-indigo-50 text-indigo-700 border-indigo-200';

                    return `<div class="py-2.5 px-3.5 border-b border-gray-100 flex flex-wrap items-center justify-between gap-2 hover:bg-gray-50">
                        <div class="min-w-0">
                            <span class="font-bold text-gray-900 text-sm break-words block">${escape(item.name || 'Unknown Student')}</span>
                            <div class="text-xs text-gray-500 font-medium">ID: ${escape(item.id_number || 'N/A')}</div>
                        </div>
                        <span class="text-[10px] uppercase font-black tracking-wider px-2.5 py-1 rounded-full border shrink-0 ${badgeColor}">
                            ${escape(item.course_name || '')} ${escape(item.year_level || '')}
                        </span>
                    </div>`;
                },
                item: function (item, escape) {
                    const badgeColor = item.badge_color || 'bg-indigo-50 text-indigo-700 border-indigo-200';
                    return `<div class="flex flex-wrap items-center gap-1.5 min-w-0">
                        <span class="font-bold text-gray-900 truncate">${escape(item.name || '')}</span>
                        <span class="text-[10px] uppercase font-black tracking-wider px-2 py-0.5 rounded-full border shrink-0 ${badgeColor}">
                            ${escape(item.course_name || '')} ${escape(item.year_level || '')}
                        </span>
                    </div>`;
                }
            }
        });
    </script>
</x-app-layout>
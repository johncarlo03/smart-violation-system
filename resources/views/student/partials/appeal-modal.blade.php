<div
    x-data="{ open: false, violationId: null }"
    x-show="open"
    x-cloak
    style="display: none;"
    @open-appeal.window="violationId = $event.detail; open = true;"
    @keydown.escape.window="open = false"
    class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-6 overflow-y-auto"
>
    <!-- Dark overlay with smooth fade transition -->
    <div 
        x-show="open"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-gray-900/60" 
        @click="open = false"
    ></div>

    <!-- Modal Card with scale transition -->
    <div 
        x-show="open"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-95 translate-y-4"
        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 scale-100 translate-y-0"
        x-transition:leave-end="opacity-0 scale-95 translate-y-4"
        class="relative bg-white w-full max-w-lg rounded-2xl border border-gray-200/80 shadow-2xl overflow-hidden my-auto max-h-[90vh] flex flex-col z-10"
    >

        <!-- Header -->
        <div class="px-5 sm:px-6 py-4 border-b border-gray-100 bg-gray-50/70 flex items-center justify-between gap-3 shrink-0">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-9 h-9 rounded-xl bg-indigo-50 border border-indigo-200/80 text-indigo-600 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <h3 class="text-base sm:text-lg font-black text-gray-900 truncate">Appeal Violation</h3>
                    <p class="text-xs text-gray-500">Submit your formal request for review.</p>
                </div>
            </div>
            
            <button 
                type="button" 
                @click="open = false" 
                class="w-8 h-8 rounded-lg text-gray-400 hover:text-gray-700 hover:bg-gray-100 flex items-center justify-center text-xl leading-none transition shrink-0 cursor-pointer"
                aria-label="Close modal"
            >
                &times;
            </button>
        </div>

        <!-- Body Form -->
        <form method="POST" :action="`/student/violations/${violationId}/appeal`" enctype="multipart/form-data" class="p-5 sm:p-6 overflow-y-auto space-y-5">
            @csrf

            <div>
                <label class="block text-[11px] font-black uppercase tracking-[0.12em] text-gray-500 mb-2">
                    Reason for Appeal
                </label>
                <textarea name="reason" rows="4" required minlength="20" maxlength="2000"
                    class="w-full rounded-xl border-gray-200 text-base sm:text-sm font-medium text-gray-800 placeholder:text-gray-400 focus:border-[#1f2937] focus:ring-[#1f2937] transition shadow-xs"
                    placeholder="Explain why you believe this violation should be reviewed..."></textarea>
                <p class="text-[11px] text-gray-400 font-medium mt-1.5">
                    Provide a clear and factual explanation (minimum of 20 characters).
                </p>
            </div>

            <div>
                <label class="block text-[11px] font-black uppercase tracking-[0.12em] text-gray-500 mb-2">
                    Supporting Evidence
                    <span class="font-semibold text-gray-400 normal-case tracking-normal">(Optional)</span>
                </label>
                <input type="file" onchange="handleImageUpload(event)" id="evidence_image" name="evidence_image" accept=".jpg,.jpeg,.png"
                    class="block w-full text-xs sm:text-sm text-gray-600 border border-gray-200 bg-gray-50/50 rounded-xl p-2 file:mr-3 file:py-1.5 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-black file:uppercase file:tracking-wider file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition cursor-pointer">
                <p id="upload-status" class="text-[11px] text-gray-400 font-medium mt-1.5">
                    JPG or PNG, maximum 2MB.
                </p>
            </div>

            <div class="bg-indigo-50/70 border border-indigo-200/80 rounded-xl p-4">
                <p class="text-xs text-gray-700 leading-relaxed">
                    <strong class="font-black text-indigo-800 uppercase tracking-wider text-[11px] block mb-0.5">Before submitting</strong>
                    Please provide accurate information and any supporting evidence relevant to your appeal.
                    The reviewing office will evaluate your submission before making a final decision.
                </p>
            </div>

            <!-- Modal Action Buttons -->
            <div class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-2.5 pt-3 border-t border-gray-100">
                <button type="button" @click="open = false"
                    class="w-full sm:w-auto px-4 py-2.5 rounded-xl border border-gray-300 bg-white hover:bg-gray-100 text-gray-700 text-xs font-bold uppercase tracking-wider transition cursor-pointer">
                    Cancel
                </button>
                <button type="submit" id="submit-appeal-btn"
                    class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-[#1f2937] hover:bg-gray-800 disabled:opacity-50 text-white text-xs font-black uppercase tracking-wider shadow-xs transition cursor-pointer">
                    Submit Appeal
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    window.openAppealModal = function(violationId) {
        window.dispatchEvent(new CustomEvent('open-appeal', { detail: violationId }));
    };

    window.handleImageUpload = async function(event) {
        const imageFile = event.target.files[0];
        if (!imageFile) return;

        const submitBtn = document.getElementById('submit-appeal-btn');
        const statusText = document.getElementById('upload-status');
        const originalBtnText = submitBtn.innerText;
        
        submitBtn.disabled = true;
        submitBtn.innerText = 'Optimizing Image...';
        if (statusText) {
            statusText.innerText = 'Compressing image for upload...';
            statusText.className = 'text-[11px] text-indigo-600 font-bold mt-1.5';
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
                statusText.innerText = `Image compressed successfully (${(compressedFile.size / 1024).toFixed(0)} KB).`;
                statusText.className = 'text-[11px] text-emerald-700 font-bold mt-1.5';
            }
        } catch (error) {
            console.error(error);
            if (statusText) {
                statusText.innerText = 'Error compressing image. Original file kept.';
                statusText.className = 'text-[11px] text-red-700 font-bold mt-1.5';
            }
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerText = originalBtnText;
        }
    };
</script>
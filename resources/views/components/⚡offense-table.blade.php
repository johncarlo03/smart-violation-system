<?php

use App\Models\Offense;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Url;
use Livewire\Attributes\Computed;

new class extends Component {
    use WithPagination;

    #[Url]
    public $selectedCategory = 'all';

    #[Url]
    public $search = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function selectCategory(string $category): void
    {
        $this->selectedCategory = $category;
        $this->resetPage();
    }

    public function categoryBadge(string $category): string
    {
        return match ($category) {
            'Academic' => 'bg-indigo-100 text-indigo-800 border-indigo-300',
            'Non-Academic' => 'bg-emerald-50 text-emerald-800 border-emerald-300',
            'Serious' => 'bg-amber-50 text-amber-800 border-amber-300',
            'Very Serious' => 'bg-red-50 text-red-700 border-red-300',
            default => 'bg-gray-100 text-gray-700 border-gray-300',
        };
    }

    #[Computed]
    public function categoryCounts(): array
    {
        $counts = Offense::query()
            ->selectRaw('category, COUNT(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category')
            ->map(fn ($count) => (int) $count)
            ->all();

        $counts['all'] = array_sum($counts);

        return $counts;
    }

    #[Computed]
    public function offenses()
    {
        $search = trim($this->search);

        return Offense::with(['penalties' => fn ($q) => $q->orderBy('level')])
            ->when($this->selectedCategory !== 'all', function ($query) {
                $query->where('category', $this->selectedCategory);
            })
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'ilike', "%{$search}%")
                        ->orWhere('category', 'ilike', "%{$search}%");
                });
            })
            ->orderByRaw("
                CASE category
                    WHEN 'Academic' THEN 1
                    WHEN 'Non-Academic' THEN 2
                    WHEN 'Serious' THEN 3
                    WHEN 'Very Serious' THEN 4
                    ELSE 5
                END ASC
            ")
            ->orderBy('name')
            ->paginate(10);
    }
};
?>

<div class="min-w-0">
    {{-- Category Filter Tabs --}}
    <div class="px-4 sm:px-6 py-3.5 border-b border-gray-100 bg-white">
        <div class="flex items-center justify-between gap-2 mb-2.5">
            <span class="text-[10px] font-black uppercase tracking-[0.15em] text-gray-400">
                Filter by Category
            </span>
            <span wire:loading wire:target="selectCategory" class="text-[11px] font-bold text-indigo-600">
                Filtering...
            </span>
        </div>

        <div class="flex items-center gap-2 overflow-x-auto pb-1 scrollbar-none" role="tablist" aria-label="Filter offenses by category">
            @php
                $categories = [
                    'all'          => 'All Categories',
                    'Academic'     => 'Academic',
                    'Non-Academic' => 'Non-Academic',
                    'Serious'      => 'Serious',
                    'Very Serious' => 'Very Serious',
                ];
                $counts = $this->categoryCounts;
            @endphp

            @foreach($categories as $value => $label)
                @php
                    $isActive = (string) $selectedCategory === (string) $value;
                    $count = $counts[$value] ?? 0;
                @endphp

                <button type="button"
                    role="tab"
                    aria-selected="{{ $isActive ? 'true' : 'false' }}"
                    wire:key="category-tab-{{ \Illuminate\Support\Str::slug($value) }}"
                    wire:click="selectCategory('{{ $value }}')"
                    wire:loading.attr="disabled"
                    class="shrink-0 inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-extrabold tracking-wide border transition-all cursor-pointer disabled:opacity-60
                        {{ $isActive
                            ? 'bg-[#1f2937] text-white border-[#1f2937] shadow-xs'
                            : 'bg-gray-50/80 text-gray-600 border-gray-200/80 hover:bg-gray-100 hover:text-gray-900' }}">
                    <span>{{ $label }}</span>
                    <span class="px-1.5 py-0.5 rounded-md text-[10px] font-black leading-none
                        {{ $isActive
                            ? 'bg-white/15 text-white'
                            : 'bg-white text-gray-500 border border-gray-200/80' }}">
                        {{ $count }}
                    </span>
                </button>
            @endforeach
        </div>
    </div>

    {{-- Search Bar --}}
    <div class="px-4 sm:px-6 py-4 border-b border-gray-100 bg-gray-50/70">
        <input type="text"
            wire:model.live.debounce.300ms="search"
            placeholder="Search by violation name or category..."
            class="w-full rounded-xl border-gray-200 bg-white text-base sm:text-sm font-medium text-gray-800 placeholder:text-gray-400 shadow-xs focus:border-[#1f2937] focus:ring-[#1f2937] transition">
    </div>

    {{-- Mobile Card List (Visible below md) --}}
    <div wire:loading.class="opacity-50 pointer-events-none"
        class="md:hidden divide-y divide-gray-100 transition-opacity">
        @forelse($this->offenses as $offense)
            @php
                $badgeClasses = $this->categoryBadge($offense->category);
            @endphp

            <div wire:key="mobile-offense-{{ $offense->id }}" class="p-4 space-y-3 hover:bg-gray-50/70 transition-colors">
                <div class="flex items-start justify-between gap-2.5">
                    <div class="min-w-0">
                        <div class="text-[11px] font-mono font-bold text-gray-400">
                            #{{ $this->offenses->firstItem() + $loop->index }}
                        </div>
                        <div class="font-bold text-sm text-gray-900 break-words mt-0.5">{{ $offense->name }}</div>
                    </div>

                    <span class="shrink-0 px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider border {{ $badgeClasses }}">
                        {{ $offense->category }}
                    </span>
                </div>

                <div class="flex items-center gap-2 pt-0.5">
                    <button type="button"
                        onclick="document.getElementById('edit-modal-{{ $offense->id }}').showModal()"
                        class="flex-1 inline-flex items-center justify-center px-3 py-2 text-xs font-bold uppercase tracking-wider text-white bg-[#1f2937] hover:bg-gray-800 rounded-xl transition cursor-pointer">
                        Edit
                    </button>

                    <form action="{{ route('superadmin.offenses.destroy', $offense->id) }}" method="POST"
                        class="flex-1 delete-offense-form" data-name="{{ $offense->name }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="w-full inline-flex items-center justify-center px-3 py-2 text-xs font-bold uppercase tracking-wider text-red-700 bg-red-50 hover:bg-red-100 border border-red-200 rounded-xl transition cursor-pointer">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="p-10 text-center text-gray-400 text-sm">
                @if($search)
                    No offenses found matching "{{ $search }}".
                @else
                    No offenses or rules found. Add one to get started!
                @endif
            </div>
        @endforelse
    </div>

    {{-- Desktop Table (Visible md and up) --}}
    <div wire:loading.class="opacity-50 pointer-events-none"
        class="hidden md:block overflow-x-auto transition-opacity">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-gray-200 bg-gray-50/80">
                    <th class="px-6 py-4 text-[11px] font-black uppercase tracking-[0.15em] text-gray-500 w-20">No.</th>
                    <th class="px-6 py-4 text-[11px] font-black uppercase tracking-[0.15em] text-gray-500">Rule / Offense Name</th>
                    <th class="px-6 py-4 text-[11px] font-black uppercase tracking-[0.15em] text-gray-500">Category</th>
                    <th class="px-6 py-4 text-[11px] font-black uppercase tracking-[0.15em] text-gray-500 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm text-gray-700">
                @forelse($this->offenses as $offense)
                    @php
                        $badgeClasses = $this->categoryBadge($offense->category);
                    @endphp

                    <tr wire:key="desktop-offense-{{ $offense->id }}" class="h-[64px] hover:bg-gray-50/80 transition-colors">
                        <td class="px-6 py-3.5 font-mono text-xs font-bold text-gray-400">
                            {{ $this->offenses->firstItem() + $loop->index }}
                        </td>
                        <td class="px-6 py-3.5 font-bold text-gray-900">{{ $offense->name }}</td>
                        <td class="px-6 py-3.5">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-black uppercase tracking-wider border {{ $badgeClasses }}">
                                {{ $offense->category }}
                            </span>
                        </td>
                        <td class="px-6 py-3.5 text-center">
                            <div class="inline-flex items-center justify-center gap-2">
                                <button type="button"
                                    onclick="document.getElementById('edit-modal-{{ $offense->id }}').showModal()"
                                    class="px-3.5 py-1.5 text-xs font-bold uppercase tracking-wider text-white bg-[#1f2937] hover:bg-gray-800 rounded-xl transition cursor-pointer">
                                    Edit
                                </button>

                                <form action="{{ route('superadmin.offenses.destroy', $offense->id) }}" method="POST"
                                    class="inline-block delete-offense-form" data-name="{{ $offense->name }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="px-3.5 py-1.5 text-xs font-bold uppercase tracking-wider text-red-700 bg-red-50 hover:bg-red-100 border border-red-200 rounded-xl transition cursor-pointer">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr class="h-[640px]">
                        <td colspan="4" class="p-10 text-center text-gray-400 text-sm align-middle">
                            @if($search)
                                No offenses found matching "{{ $search }}".
                            @else
                                No offenses or rules found. Add one to get started!
                            @endif
                        </td>
                    </tr>
                @endforelse

                {{-- Filler rows to maintain a fixed 10-row height when results > 0 and < 10 --}}
                @if($this->offenses->isNotEmpty() && $this->offenses->count() < 10)
                    @for($i = $this->offenses->count(); $i < 10; $i++)
                        <tr class="h-[64px] pointer-events-none select-none" aria-hidden="true">
                            <td colspan="4" class="px-6 py-3.5">&nbsp;</td>
                        </tr>
                    @endfor
                @endif
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($this->offenses->hasPages())
        <div class="px-4 sm:px-6 py-4 bg-gray-50/70 border-t border-gray-100 overflow-x-auto">
            {{ $this->offenses->links() }}
        </div>
    @endif

    {{-- Edit Rule Modals --}}
    @foreach($this->offenses as $offense)
        <dialog wire:key="edit-modal-{{ $offense->id }}" id="edit-modal-{{ $offense->id }}"
            class="backdrop:bg-gray-900/60 rounded-2xl p-0 w-[calc(100%-1.5rem)] max-w-lg max-h-[90vh] overflow-y-auto shadow-2xl border border-gray-200/80 m-auto bg-white">
            <div class="px-5 sm:px-6 py-4 border-b border-gray-100 bg-gray-50/70 flex justify-between items-center gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-9 h-9 rounded-xl bg-amber-50 border border-amber-200/80 text-amber-600 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <h3 class="text-base sm:text-lg font-black text-gray-900 truncate">Edit Rule</h3>
                        <p class="text-xs text-gray-500 truncate">{{ $offense->name }}</p>
                    </div>
                </div>
                <button type="button" onclick="document.getElementById('edit-modal-{{ $offense->id }}').close()"
                    class="w-8 h-8 rounded-lg text-gray-400 hover:text-gray-700 hover:bg-gray-100 flex items-center justify-center text-xl leading-none transition shrink-0 cursor-pointer"
                    aria-label="Close modal">&times;</button>
            </div>

            <form action="{{ route('superadmin.offenses.update', $offense->id) }}" method="POST" class="p-5 sm:p-6 space-y-5">
                @csrf
                @method('PUT')

                <div class="space-y-4">
                    <div>
                        <label for="edit-name-{{ $offense->id }}" class="block text-xs font-black uppercase tracking-wider text-gray-600 mb-1.5">
                            Offense Name <span class="text-red-600">*</span>
                        </label>
                        <input id="edit-name-{{ $offense->id }}" type="text" name="name" value="{{ $offense->name }}" required
                            class="w-full border-gray-200 rounded-xl shadow-xs text-base sm:text-sm font-medium text-gray-800 focus:border-[#1f2937] focus:ring-[#1f2937]">
                    </div>

                    <div>
                        <label for="edit-category-{{ $offense->id }}" class="block text-xs font-black uppercase tracking-wider text-gray-600 mb-1.5">
                            Category <span class="text-red-600">*</span>
                        </label>
                        <select id="edit-category-{{ $offense->id }}" name="category" required
                            class="w-full border-gray-200 rounded-xl shadow-xs text-base sm:text-sm font-medium text-gray-800 focus:border-[#1f2937] focus:ring-[#1f2937]">
                            <option value="" disabled>Select a category</option>
                            <option value="Academic" @selected($offense->category === 'Academic')>Academic</option>
                            <option value="Non-Academic" @selected($offense->category === 'Non-Academic')>Non-Academic</option>
                            <option value="Serious" @selected($offense->category === 'Serious')>Serious</option>
                            <option value="Very Serious" @selected($offense->category === 'Very Serious')>Very Serious</option>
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
                        @foreach($offense->penalties as $index => $penalty)
                            @php
                                $levelNumber = $penalty->level ?? ($index + 1);
                            @endphp
                            <div>
                                <label for="edit-penalty-{{ $penalty->id }}" class="block text-xs font-black uppercase tracking-wider text-gray-600 mb-1.5">
                                    {{ \Illuminate\Support\Number::ordinal($levelNumber) }} Offense Penalty <span class="text-red-600">*</span>
                                </label>
                                <textarea id="edit-penalty-{{ $penalty->id }}" name="penalties[{{ $penalty->id }}][description]"
                                    required
                                    rows="2"
                                    class="w-full border-gray-200 bg-white rounded-xl shadow-xs focus:border-[#1f2937] focus:ring-[#1f2937] p-2.5 text-base sm:text-sm font-medium text-gray-800">{{ $penalty->penalty_description }}</textarea>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="flex flex-col-reverse sm:flex-row justify-end gap-2 pt-4 border-t border-gray-100">
                    <button type="button" onclick="document.getElementById('edit-modal-{{ $offense->id }}').close()"
                        class="w-full sm:w-auto px-4 py-2.5 rounded-xl border border-gray-300 bg-white hover:bg-gray-100 text-gray-700 text-xs font-bold uppercase tracking-wider transition cursor-pointer">
                        Cancel
                    </button>
                    <button type="submit"
                        class="w-full sm:w-auto bg-[#1f2937] hover:bg-gray-800 text-white px-5 py-2.5 rounded-xl text-xs font-black uppercase tracking-wider shadow-xs transition cursor-pointer">
                        Save Changes
                    </button>
                </div>
            </form>
        </dialog>
    @endforeach
</div>
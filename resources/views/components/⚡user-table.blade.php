<?php

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Url;
use Livewire\Attributes\Computed;

new class extends Component {
    use WithPagination;

    #[Url]
    public $selectedRole = 'all';

    #[Url]
    public $search = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function selectRole(string $role): void
    {
        $this->selectedRole = $role;
        $this->resetPage();
    }

    public function roleBadge(int $role): array
    {
        return match ($role) {
            1 => ['label' => 'Student', 'classes' => 'bg-gray-100 text-gray-800 border-gray-200'],
            2 => ['label' => 'CSO Officer', 'classes' => 'bg-orange-50 text-orange-800 border-orange-200'],
            3 => ['label' => 'SAO Faculty', 'classes' => 'bg-emerald-50 text-emerald-800 border-emerald-200'],
            4 => ['label' => 'Admin', 'classes' => 'bg-red-50 text-red-700 border-red-200'],
            5 => ['label' => 'Teaching Staff', 'classes' => 'bg-amber-50 text-amber-800 border-amber-200'],
            6 => ['label' => 'Chairman', 'classes' => 'bg-amber-50 text-amber-800 border-amber-200'],
            7 => ['label' => 'Dean', 'classes' => 'bg-amber-50 text-amber-800 border-amber-200'],
            default => ['label' => 'User', 'classes' => 'bg-gray-100 text-gray-700 border-gray-200'],
        };
    }

    #[Computed]
    public function users()
    {
        $search = trim($this->search);

        return User::query()
            ->select([
                'id',
                'name',
                'email',
                'id_number',
                'rfid_number',
                'role',
                'department_id',
                'course_id',
                'year_level',
            ])->when($this->selectedRole !== 'all', function ($query) {
                $query->where('role', $this->selectedRole);
            })
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'ilike', "%{$search}%")
                        ->orWhere('email', 'ilike', "%{$search}%")
                        ->orWhere('id_number', 'ilike', "%{$search}%")
                        ->orWhere('rfid_number', 'ilike', "%{$search}%");
                });
            })
            ->orderByRaw("
                CASE role
                    WHEN 4 THEN 1
                    WHEN 3 THEN 2
                    WHEN 7 THEN 3
                    WHEN 6 THEN 4
                    WHEN 5 THEN 5
                    WHEN 2 THEN 6
                    WHEN 1 THEN 7
                    ELSE 8
                END ASC
            ")
            ->paginate(10);
    }

    #[Computed]
    public function roleCounts(): array
    {
        $counts = User::query()
            ->selectRaw('role, COUNT(*) as total')
            ->groupBy('role')
            ->pluck('total', 'role')
            ->map(fn($count) => (int) $count)
            ->all();

        $counts['all'] = array_sum($counts);

        return $counts;
    }
};
?>

<div class="min-w-0">
    {{-- Role Filter Tabs --}}
    <div class="px-4 sm:px-6 py-3.5 border-b border-gray-100 bg-white">
        <div class="flex items-center justify-between gap-2 mb-2.5">
            <span class="text-[10px] font-black uppercase tracking-[0.15em] text-gray-400">
                Filter by Role
            </span>
            <span wire:loading wire:target="selectRole" class="text-[11px] font-bold text-indigo-600">
                Filtering...
            </span>
        </div>

        <div class="flex items-center gap-2 overflow-x-auto pb-1 scrollbar-none" role="tablist"
            aria-label="Filter users by role">
            @php
                $roles = [
                    'all' => 'All Users',
                    '4' => 'Admin',
                    '3' => 'SAO Faculty',
                    '7' => 'Dean',
                    '6' => 'Chairman',
                    '5' => 'Teaching Staff',
                    '2' => 'CSO Officer',
                    '1' => 'Students',
                ];
                $counts = $this->roleCounts;
            @endphp

            @foreach($roles as $value => $label)
                    @php
                        $isActive = (string) $selectedRole === (string) $value;
                        $count = $counts[$value] ?? ($counts[(int) $value] ?? 0);
                    @endphp

                    <button type="button" role="tab" aria-selected="{{ $isActive ? 'true' : 'false' }}"
                        wire:key="role-tab-{{ $value }}" wire:click="selectRole('{{ $value }}')" wire:loading.attr="disabled"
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
        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search by name, email, ID, or RFID..."
            class="w-full rounded-xl border-gray-200 bg-white text-base sm:text-sm font-medium text-gray-800 placeholder:text-gray-400 shadow-xs focus:border-[#1f2937] focus:ring-[#1f2937] transition">
    </div>

    {{-- Mobile Card List (Visible below md) --}}
    <div wire:loading.class="opacity-50 pointer-events-none"
        class="md:hidden divide-y divide-gray-100 transition-opacity">
        @forelse($this->users as $user)
            @php
                $roleMeta = $this->roleBadge((int) $user->role);
            @endphp

            <div class="p-4 space-y-3 hover:bg-gray-50/70 transition">
                <div class="flex items-start justify-between gap-2.5">
                    <div class="min-w-0">
                        <div class="font-bold text-sm text-gray-900 truncate">{{ $user->name }}</div>
                        <div class="text-xs text-gray-500 truncate mt-0.5">{{ $user->email }}</div>
                    </div>

                    <span
                        class="shrink-0 text-[10px] font-black uppercase tracking-wider px-2.5 py-1 rounded-full border {{ $roleMeta['classes'] }}">
                        {{ $roleMeta['label'] }}
                    </span>
                </div>

                <div
                    class="bg-gray-50 rounded-xl p-3 border border-gray-100 flex flex-wrap items-center justify-between gap-2 text-xs text-gray-600">
                    <div><span class="font-bold text-gray-800">ID:</span> {{ $user->id_number }}</div>
                    <div><span class="font-bold text-gray-800">RFID:</span> {{ $user->rfid_number ?? 'N/A' }}</div>
                </div>

                <div class="flex items-center gap-2 pt-0.5">
                    <button type="button"
                        class="edit-user-btn flex-1 inline-flex items-center justify-center px-3 py-2 rounded-xl bg-[#1f2937] hover:bg-gray-800 text-white text-xs font-bold uppercase tracking-wider transition cursor-pointer"
                        data-id="{{ $user->id }}" data-name="{{ $user->name }}" data-id_number="{{ $user->id_number }}"
                        data-rfid_number="{{ $user->rfid_number }}" data-email="{{ $user->email }}"
                        data-role="{{ $user->role }}" data-department_id="{{ $user->department_id ?? '' }}"
                        data-course_id="{{ $user->course_id ?? '' }}" data-year_level="{{ $user->year_level ?? '' }}">
                        Edit
                    </button>

                    <button type="button"
                        class="delete-user-btn flex-1 inline-flex items-center justify-center px-3 py-2 rounded-xl bg-red-50 hover:bg-red-100 border border-red-200 text-red-700 text-xs font-bold uppercase tracking-wider transition cursor-pointer"
                        data-id="{{ $user->id }}" data-name="{{ $user->name }}">
                        Delete
                    </button>
                </div>
            </div>
        @empty
            <div class="p-10 text-center text-gray-400 text-sm">
                @if($search)
                    No users found matching "{{ $search }}".
                @else
                    No users registered yet.
                @endif
            </div>
        @endforelse
    </div>

    {{-- Desktop Table (Visible md and up) --}}
    <div wire:loading.class="opacity-50 pointer-events-none" class="hidden md:block overflow-x-auto transition-opacity">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-gray-200 bg-gray-50/80">
                    <th class="px-6 py-4 text-[11px] font-black uppercase tracking-[0.15em] text-gray-500">Name / Email
                    </th>
                    <th class="px-6 py-4 text-[11px] font-black uppercase tracking-[0.15em] text-gray-500">ID / RFID
                    </th>
                    <th class="px-6 py-4 text-[11px] font-black uppercase tracking-[0.15em] text-gray-500">Role</th>
                    <th class="px-6 py-4 text-[11px] font-black uppercase tracking-[0.15em] text-gray-500 text-center">
                        Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($this->users as $user)
                    @php
                        $roleMeta = $this->roleBadge((int) $user->role);
                    @endphp

                    <tr class="h-[68px] hover:bg-gray-50/80 transition">
                        <td class="px-6 py-3.5">
                            <div class="font-bold text-gray-900 text-sm">{{ $user->name }}</div>
                            <div class="text-xs text-gray-500 mt-0.5">{{ $user->email }}</div>
                        </td>
                        <td class="px-6 py-3.5 text-sm font-medium text-gray-700">
                            <div><span
                                    class="text-xs font-bold text-gray-400 uppercase mr-1">ID:</span>{{ $user->id_number }}
                            </div>
                            <div class="text-xs text-gray-500 mt-0.5"><span
                                    class="font-bold text-gray-400 uppercase mr-1">RFID:</span>{{ $user->rfid_number ?? 'N/A' }}
                            </div>
                        </td>
                        <td class="px-6 py-3.5">
                            <span
                                class="inline-flex items-center text-[11px] font-black uppercase tracking-wider px-2.5 py-1 rounded-full border {{ $roleMeta['classes'] }}">
                                {{ $roleMeta['label'] }}
                            </span>
                        </td>
                        <td class="px-6 py-3.5 text-center">
                            <div class="inline-flex items-center justify-center gap-2">
                                <button type="button"
                                    class="edit-user-btn inline-flex items-center px-3.5 py-1.5 rounded-xl bg-[#1f2937] hover:bg-gray-800 text-white text-xs font-bold uppercase tracking-wider transition cursor-pointer"
                                    data-id="{{ $user->id }}" data-name="{{ $user->name }}"
                                    data-id_number="{{ $user->id_number }}" data-rfid_number="{{ $user->rfid_number }}"
                                    data-email="{{ $user->email }}" data-role="{{ $user->role }}"
                                    data-department_id="{{ $user->department_id ?? '' }}"
                                    data-course_id="{{ $user->course_id ?? '' }}"
                                    data-year_level="{{ $user->year_level ?? '' }}">
                                    Edit
                                </button>
                                <button type="button"
                                    class="delete-user-btn inline-flex items-center px-3.5 py-1.5 rounded-xl bg-red-50 hover:bg-red-100 border border-red-200 text-red-700 text-xs font-bold uppercase tracking-wider transition cursor-pointer"
                                    data-id="{{ $user->id }}" data-name="{{ $user->name }}">
                                    Delete
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr class="h-[680px]">
                        <td colspan="4" class="p-10 text-center text-gray-400 text-sm align-middle">
                            @if($search)
                                No users found matching "{{ $search }}".
                            @else
                                No users registered yet.
                            @endif
                        </td>
                    </tr>
                @endforelse

                {{-- Filler rows to maintain a fixed 10-row height when results > 0 and < 10 --}}
                    @if($this->users->isNotEmpty() && $this->users->count() < 10)
                        @for($i = $this->users->count(); $i < 10; $i++)
                            <tr class="h-[68px] pointer-events-none select-none" aria-hidden="true">
                                <td colspan="4" class="px-6 py-3.5">&nbsp;</td>
                            </tr>
                        @endfor
                    @endif
            </tbody>
        </table>
    </div>

    <form id="global-delete-form" method="POST" class="hidden">
        @csrf
        @method('DELETE')
    </form>

    {{-- Pagination --}}
    @if($this->users->hasPages())
        <div class="px-4 sm:px-6 py-4 bg-gray-50/70 border-t border-gray-100 overflow-x-auto">
            {{ $this->users->links() }}
        </div>
    @endif
</div>
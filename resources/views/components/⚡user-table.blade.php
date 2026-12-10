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
                'google2fa_enabled',
            ])
            ->when($this->selectedRole !== 'all', function ($query) {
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
                $canReset2fa = in_array((int) $user->role, [3, 4, 6, 7], true) && (bool) $user->google2fa_enabled;
            @endphp

            <div x-data="{ open: false }" class="p-4 space-y-3 hover:bg-gray-50/70 transition">
                <div class="flex items-start justify-between gap-2.5">
                    <div class="min-w-0">
                        <div class="font-bold text-sm text-gray-900 truncate">{{ $user->name }}</div>
                        <div class="text-xs text-gray-500 truncate mt-0.5">{{ $user->email }}</div>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        <span
                            title="{{ $canReset2fa ? 'Google Authenticator 2FA Enabled' : '' }}"
                            class="inline-flex items-center gap-1.5 text-[10px] font-black uppercase tracking-wider px-2.5 py-1 rounded-full border {{ $roleMeta['classes'] }}">
                            <span>{{ $roleMeta['label'] }}</span>
                            @if($canReset2fa)
                                <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                            @endif
                        </span>

                        {{-- Action Menu --}}
                        <div class="relative" @click.outside="open = false">
                            <button type="button" @click="open = !open"
                                class="w-8 h-8 rounded-xl border border-gray-200 bg-white hover:bg-gray-50 text-gray-600 flex items-center justify-center transition cursor-pointer"
                                aria-label="User actions">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z" />
                                </svg>
                            </button>

                            <div x-show="open" x-cloak
                                x-transition:enter="transition ease-out duration-100"
                                x-transition:enter-start="opacity-0 scale-95"
                                x-transition:enter-end="opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-75"
                                x-transition:leave-start="opacity-100 scale-100"
                                x-transition:leave-end="opacity-0 scale-95"
                                class="absolute right-0 mt-1.5 w-44 rounded-xl bg-white shadow-lg border border-gray-200/80 py-1.5 z-30 origin-top-right">

                                <button type="button" @click="open = false"
                                    class="edit-user-btn w-full px-3.5 py-2 text-left text-xs font-bold text-gray-700 hover:bg-gray-50 flex items-center gap-2.5 transition cursor-pointer"
                                    data-id="{{ $user->id }}" data-name="{{ $user->name }}"
                                    data-id_number="{{ $user->id_number }}" data-rfid_number="{{ $user->rfid_number }}"
                                    data-email="{{ $user->email }}" data-role="{{ $user->role }}"
                                    data-department_id="{{ $user->department_id ?? '' }}"
                                    data-course_id="{{ $user->course_id ?? '' }}"
                                    data-year_level="{{ $user->year_level ?? '' }}">
                                    <svg class="w-3.5 h-3.5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                    <span>Edit User</span>
                                </button>

                                @if($canReset2fa)
                                    <button type="button" @click="open = false"
                                        class="reset-2fa-btn w-full px-3.5 py-2 text-left text-xs font-bold text-amber-700 hover:bg-amber-50 flex items-center gap-2.5 transition cursor-pointer"
                                        data-url="{{ route('admin.users.reset-2fa', $user) }}" data-name="{{ $user->name }}">
                                        <svg class="w-3.5 h-3.5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                                        </svg>
                                        <span>Reset 2FA</span>
                                    </button>
                                @endif

                                <div class="my-1 border-t border-gray-100"></div>

                                <button type="button" @click="open = false"
                                    class="delete-user-btn w-full px-3.5 py-2 text-left text-xs font-bold text-red-600 hover:bg-red-50 flex items-center gap-2.5 transition cursor-pointer"
                                    data-id="{{ $user->id }}" data-name="{{ $user->name }}">
                                    <svg class="w-3.5 h-3.5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                    <span>Delete User</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div
                    class="bg-gray-50 rounded-xl p-3 border border-gray-100 flex flex-wrap items-center justify-between gap-2 text-xs text-gray-600">
                    <div><span class="font-bold text-gray-800">ID:</span> {{ $user->id_number }}</div>
                    <div><span class="font-bold text-gray-800">RFID:</span> {{ $user->rfid_number ?? 'N/A' }}</div>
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
                    <th class="px-6 py-4 text-[11px] font-black uppercase tracking-[0.15em] text-gray-500 text-right">
                        Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($this->users as $user)
                    @php
                        $roleMeta = $this->roleBadge((int) $user->role);
                        $canReset2fa = in_array((int) $user->role, [3, 4, 6, 7], true) && (bool) $user->google2fa_enabled;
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
                                title="{{ $canReset2fa ? 'Google Authenticator 2FA Enabled' : '' }}"
                                class="inline-flex items-center gap-1.5 text-[11px] font-black uppercase tracking-wider px-2.5 py-1 rounded-full border {{ $roleMeta['classes'] }}">
                                <span>{{ $roleMeta['label'] }}</span>
                                @if($canReset2fa)
                                    <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                    </svg>
                                @endif
                            </span>
                        </td>
                        <td class="px-6 py-3.5 text-right">
                            <div x-data="{ open: false }" @click.outside="open = false" class="relative inline-block text-left">
                                <button type="button" @click="open = !open"
                                    class="inline-flex items-center justify-center w-9 h-9 rounded-xl border border-gray-200 bg-white hover:bg-gray-50 text-gray-600 hover:text-gray-900 shadow-2xs transition cursor-pointer"
                                    aria-label="Open actions for {{ $user->name }}">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z" />
                                    </svg>
                                </button>

                                <div x-show="open" x-cloak
                                    x-transition:enter="transition ease-out duration-100"
                                    x-transition:enter-start="opacity-0 scale-95"
                                    x-transition:enter-end="opacity-100 scale-100"
                                    x-transition:leave="transition ease-in duration-75"
                                    x-transition:leave-start="opacity-100 scale-100"
                                    x-transition:leave-end="opacity-0 scale-95"
                                    class="absolute right-0 mt-1.5 w-44 rounded-xl bg-white shadow-lg border border-gray-200/80 py-1.5 z-30 origin-top-right">

                                    <button type="button" @click="open = false"
                                        class="edit-user-btn w-full px-3.5 py-2 text-left text-xs font-bold text-gray-700 hover:bg-gray-50 flex items-center gap-2.5 transition cursor-pointer"
                                        data-id="{{ $user->id }}" data-name="{{ $user->name }}"
                                        data-id_number="{{ $user->id_number }}" data-rfid_number="{{ $user->rfid_number }}"
                                        data-email="{{ $user->email }}" data-role="{{ $user->role }}"
                                        data-department_id="{{ $user->department_id ?? '' }}"
                                        data-course_id="{{ $user->course_id ?? '' }}"
                                        data-year_level="{{ $user->year_level ?? '' }}">
                                        <svg class="w-3.5 h-3.5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                        <span>Edit User</span>
                                    </button>

                                    @if($canReset2fa)
                                        <button type="button" @click="open = false"
                                            class="reset-2fa-btn w-full px-3.5 py-2 text-left text-xs font-bold text-amber-700 hover:bg-amber-50 flex items-center gap-2.5 transition cursor-pointer"
                                            data-url="{{ route('admin.users.reset-2fa', $user) }}" data-name="{{ $user->name }}">
                                            <svg class="w-3.5 h-3.5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                                            </svg>
                                            <span>Reset 2FA</span>
                                        </button>
                                    @endif

                                    <div class="my-1 border-t border-gray-100"></div>

                                    <button type="button" @click="open = false"
                                        class="delete-user-btn w-full px-3.5 py-2 text-left text-xs font-bold text-red-600 hover:bg-red-50 flex items-center gap-2.5 transition cursor-pointer"
                                        data-id="{{ $user->id }}" data-name="{{ $user->name }}">
                                        <svg class="w-3.5 h-3.5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                        <span>Delete User</span>
                                    </button>
                                </div>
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

    <form id="global-reset-2fa-form" method="POST" class="hidden">
        @csrf
    </form>

    {{-- Pagination --}}
    @if($this->users->hasPages())
        <div class="px-4 sm:px-6 py-4 bg-gray-50/70 border-t border-gray-100 overflow-x-auto">
            {{ $this->users->links() }}
        </div>
    @endif
</div>

<script>
    document.addEventListener('click', function (event) {
        const btn = event.target.closest('.reset-2fa-btn');
        if (!btn) return;

        const resetUrl = btn.dataset.url;
        const userName = btn.dataset.name || 'this user';
        const form = document.getElementById('global-reset-2fa-form');
        if (!form || !resetUrl) return;

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Reset Two-Factor Auth?',
                text: `Reset Google Authenticator for ${userName}? They will be required to scan a new QR code on their next login.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d97706',
                cancelButtonColor: '#4b5563',
                confirmButtonText: 'Yes, reset 2FA',
                cancelButtonText: 'Cancel',
                background: '#ffffff',
                customClass: {
                    popup: 'rounded-2xl',
                    confirmButton: 'px-4 py-2 rounded-xl text-xs font-bold uppercase tracking-wider',
                    cancelButton: 'px-4 py-2 rounded-xl text-xs font-bold uppercase tracking-wider'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    form.action = resetUrl;
                    form.submit();
                }
            });
        } else if (confirm(`Reset Google Authenticator for ${userName}? They will be required to set it up again on next login.`)) {
            form.action = resetUrl;
            form.submit();
        }
    });
</script>
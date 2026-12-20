@extends('layouts.superAdmin')

@section('title', 'Subjects')

@section('content')
@php
    $input = 'w-full rounded-xl border border-black/15 bg-white px-4 py-2.5 text-sm outline-none transition placeholder:text-black/35 focus:border-red-600 focus:ring-4 focus:ring-red-600/15';
    $hasFilters = ! empty(array_filter($filters ?? []));
    $cols = $isSuperAdmin ? 6 : 5;
@endphp

<div class="mb-6 flex flex-wrap items-end justify-between gap-3">
    <div>
        <h1 class="text-3xl font-extrabold tracking-tight">Subjects</h1>
        <p class="mt-1 text-black/60">
            Subjects taught in {{ $isSuperAdmin ? 'every organisation' : 'your organisation' }}.
            Use the <span class="font-semibold">⋮</span> menu on a row to edit or delete.
        </p>
    </div>
    <button
        type="button"
        id="open-create"
        class="rounded-xl bg-red-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-red-700 focus:outline-none focus:ring-4 focus:ring-red-600/25">
        + New subject
    </button>
</div>

@if (session('success'))
    <div class="mb-4 rounded-xl bg-emerald-50 px-4 py-3 text-sm text-emerald-700 ring-1 ring-emerald-600/20">
        {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div class="mb-4 rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700 ring-1 ring-red-600/20">
        {{ $errors->first() }}
    </div>
@endif

<form method="GET" class="mb-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
    <input
        type="text"
        name="q"
        value="{{ $filters['q'] ?? '' }}"
        placeholder="Search code or name"
        class="{{ $input }}">

    @if ($isSuperAdmin)
        <select name="organisation" class="{{ $input }}">
            <option value="">All organisations</option>
            @foreach ($organisations as $org)
                <option
                    value="{{ $org->uuid }}"
                    @selected(($filters['organisation'] ?? '') === $org->uuid)>
                    {{ $org->name }}
                </option>
            @endforeach
        </select>
    @endif

    <div class="flex gap-2">
        <button class="rounded-xl bg-black px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-black/80">
            Filter
        </button>
        @if ($hasFilters)
            <a
                href="{{ route('superadmin.subjects.index') }}"
                class="rounded-xl border border-black/15 px-5 py-2.5 text-sm font-semibold text-black/70 transition hover:bg-black/5">
                Reset
            </a>
        @endif
    </div>
</form>

<div class="overflow-hidden rounded-2xl border border-black/10 bg-white">
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-black/[0.03] text-left text-xs font-semibold uppercase tracking-wide text-black/50">
                <tr>
                    <th class="px-5 py-3">Code</th>
                    <th class="px-5 py-3">Name</th>
                    @if ($isSuperAdmin)
                        <th class="px-5 py-3">Organisation</th>
                    @endif
                    <th class="px-5 py-3">Updated</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="w-14 px-5 py-3">
                        <span class="sr-only">Actions</span>
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y divide-black/5">
                @forelse ($subjects as $subject)
                    <tr class="transition hover:bg-black/[0.02]">
                        <td class="whitespace-nowrap px-5 py-3.5 font-mono text-xs text-black/70">
                            {{ $subject->code ?? '—' }}
                        </td>
                        <td class="whitespace-nowrap px-5 py-3.5 font-medium">
                            {{ $subject->name }}
                        </td>
                        @if ($isSuperAdmin)
                            <td class="whitespace-nowrap px-5 py-3.5">
                                {{ $subject->organisation?->name ?? '—' }}
                            </td>
                        @endif
                        <td class="whitespace-nowrap px-5 py-3.5">
                            {{ $subject->updated_at?->diffForHumans() }}
                        </td>
                        <td class="whitespace-nowrap px-5 py-3.5">
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-bold text-emerald-700 ring-1 ring-emerald-600/20">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                Active
                            </span>
                        </td>
                        <td class="whitespace-nowrap px-5 py-3.5 text-right">
                            <button
                                type="button"
                                data-menu
                                aria-label="Actions for {{ $subject->name }}"
                                aria-haspopup="menu"
                                data-name="{{ $subject->name }}"
                                data-code="{{ $subject->code }}"
                                data-org="{{ $subject->organisation?->name ?? '' }}"
                                data-update-url="{{ route('superadmin.subjects.update', $subject->id) }}"
                                data-delete-url="{{ route('superadmin.subjects.destroy', $subject->id) }}"
                                class="rounded-lg p-2 text-black/50 transition hover:bg-black/5 hover:text-black focus:outline-none focus:ring-4 focus:ring-red-600/15">
                                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <circle cx="10" cy="4" r="1.6" />
                                    <circle cx="10" cy="10" r="1.6" />
                                    <circle cx="10" cy="16" r="1.6" />
                                </svg>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $cols }}" class="px-5 py-12 text-center text-black/50">
                            No subjects found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-5">{{ $subjects->links() }}</div>
@endsection

@push('overlays')
@php
    $input = 'w-full rounded-xl border border-black/15 bg-white px-4 py-2.5 text-sm outline-none transition placeholder:text-black/35 focus:border-red-600 focus:ring-4 focus:ring-red-600/15';
@endphp

<div id="row-menu" role="menu" class="fixed z-[60] hidden w-52 rounded-xl border border-black/10 bg-white py-1.5 shadow-xl"></div>

{{-- Create Modal --}}
<div id="create-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4" data-modal>
    <form
        id="subject-create-form"
        data-action="{{ route('superadmin.subjects.store') }}"
        class="w-full max-w-md space-y-4 rounded-2xl bg-white p-6 shadow-2xl">
        <h2 class="text-xl font-extrabold tracking-tight">New subject</h2>

        @if ($isSuperAdmin)
            <div>
                <label class="mb-1.5 block text-sm font-semibold">Organisation</label>
                <select name="organisation" required class="{{ $input }}">
                    <option value="">Select…</option>
                    @foreach ($organisations as $org)
                        <option value="{{ $org->uuid }}">{{ $org->name }}</option>
                    @endforeach
                </select>
            </div>
        @endif

        <div>
            <label class="mb-1.5 block text-sm font-semibold">
                Code <span class="font-normal text-black/40">(optional)</span>
            </label>
            <input name="code" maxlength="50" placeholder="e.g. MATH-101" class="{{ $input }} uppercase">
        </div>

        <div>
            <label class="mb-1.5 block text-sm font-semibold">Name</label>
            <input name="name" maxlength="150" required class="{{ $input }}">
        </div>

        <div data-error class="hidden rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700 ring-1 ring-red-600/20"></div>

        <div class="flex justify-end gap-2 pt-1">
            <button type="button" data-close class="rounded-xl border border-black/15 px-5 py-2.5 text-sm font-semibold text-black/70 transition hover:bg-black/5">
                Cancel
            </button>
            <button type="submit" class="rounded-xl bg-red-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-red-700">
                Create
            </button>
        </div>
    </form>
</div>

{{-- Edit Modal --}}
<div id="edit-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4" data-modal>
    <form id="subject-edit-form" class="w-full max-w-md space-y-4 rounded-2xl bg-white p-6 shadow-2xl">
        <h2 class="text-xl font-extrabold tracking-tight">Edit subject</h2>

        @if ($isSuperAdmin)
            <div class="rounded-xl bg-black/[0.03] px-4 py-3">
                <div class="text-xs font-semibold uppercase tracking-wide text-black/50">Organisation</div>
                <div id="edit-org" class="mt-0.5 font-medium"></div>
            </div>
        @endif

        <div>
            <label class="mb-1.5 block text-sm font-semibold">
                Code <span class="font-normal text-black/40">(optional)</span>
            </label>
            <input name="code" maxlength="50" class="{{ $input }} uppercase">
        </div>

        <div>
            <label class="mb-1.5 block text-sm font-semibold">Name</label>
            <input name="name" maxlength="150" required class="{{ $input }}">
        </div>

        <div data-error class="hidden rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700 ring-1 ring-red-600/20"></div>

        <div class="flex justify-end gap-2 pt-1">
            <button type="button" data-close class="rounded-xl border border-black/15 px-5 py-2.5 text-sm font-semibold text-black/70 transition hover:bg-black/5">
                Cancel
            </button>
            <button type="submit" class="rounded-xl bg-red-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-red-700">
                Save changes
            </button>
        </div>
    </form>
</div>

{{-- Confirm Modal --}}
<div id="confirm-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4" data-modal>
    <div class="w-full max-w-sm space-y-3 rounded-2xl bg-white p-6 shadow-2xl" role="alertdialog" aria-labelledby="confirm-title">
        <h2 id="confirm-title" class="text-xl font-extrabold tracking-tight"></h2>
        <p id="confirm-message" class="text-sm text-black/60"></p>
        <div id="confirm-error" class="hidden rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700 ring-1 ring-red-600/20"></div>
        <div class="flex justify-end gap-2 pt-2">
            <button type="button" data-close class="rounded-xl border border-black/15 px-5 py-2.5 text-sm font-semibold text-black/70 transition hover:bg-black/5">
                Cancel
            </button>
            <button type="button" id="confirm-ok" class="rounded-xl px-5 py-2.5 text-sm font-semibold text-white transition"></button>
        </div>
    </div>
</div>
@endpush

@push('scripts')
<script>
(() => {
    const headers = {
        'X-CSRF-TOKEN': '{{ csrf_token() }}',
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
    };
    const $ = (s, r = document) => r.querySelector(s);

    async function send(url, method, body) {
        const res = await fetch(url, {
            method,
            headers,
            body: body ? JSON.stringify(body) : undefined
        });
        const json = await res.json().catch(() => ({}));
        if (!res.ok) {
            throw new Error(json.message || Object.values(json.errors || {})[0]?.[0] || 'Something went wrong.');
        }
        return json;
    }

    const showError = (root, msg) => {
        const e = root ? $('[data-error]', root) : null;
        if (!e) return;
        e.textContent = msg;
        e.classList.remove('hidden');
    };

    const clearError = (root) => {
        if (root) $('[data-error]', root)?.classList.add('hidden');
    };

    const openModal = (m) => {
        if (!m) return;
        m.classList.remove('hidden');
        m.classList.add('flex');
    };

    const closeModal = (m) => {
        if (!m) return;
        m.classList.add('hidden');
        m.classList.remove('flex');
    };

    document.querySelectorAll('[data-modal]').forEach((m) => {
        m.addEventListener('click', (e) => {
            if (e.target === m) closeModal(m);
        });
        const closeBtn = $('[data-close]', m);
        if (closeBtn) closeBtn.onclick = () => closeModal(m);
    });

    // Create
    const createModal = $('#create-modal');
    const createForm = $('#subject-create-form');
    const openCreateBtn = $('#open-create');
    if (openCreateBtn && createModal && createForm) {
        openCreateBtn.onclick = () => {
            createForm.reset();
            clearError(createForm);
            openModal(createModal);
        };
    }
    if (createForm) {
        createForm.onsubmit = async (e) => {
            e.preventDefault();
            try {
                await send(createForm.dataset.action, 'POST', Object.fromEntries(new FormData(createForm)));
                location.reload();
            } catch (err) {
                showError(createForm, err.message);
            }
        };
    }

    // Edit
    const editModal = $('#edit-modal');
    const editForm = $('#subject-edit-form');
    function openEdit(d) {
        if (!editForm) return;
        editForm.dataset.action = d.updateUrl;
        if (editForm.elements.code) editForm.elements.code.value = d.code || '';
        if (editForm.elements.name) editForm.elements.name.value = d.name || '';
        const org = $('#edit-org');
        if (org) org.textContent = d.org || '—';
        clearError(editForm);
        openModal(editModal);
        if (editForm.elements.name) editForm.elements.name.focus();
    }
    if (editForm) {
        editForm.onsubmit = async (e) => {
            e.preventDefault();
            try {
                await send(editForm.dataset.action, 'PUT', Object.fromEntries(new FormData(editForm)));
                location.reload();
            } catch (err) {
                showError(editForm, err.message);
            }
        };
    }

    // Confirm
    const confirmModal = $('#confirm-modal');
    const okBtn = $('#confirm-ok');
    const confirmErr = $('#confirm-error');
    function ask({ title, message, label, url, method }) {
        const titleEl = $('#confirm-title');
        const msgEl = $('#confirm-message');
        if (titleEl) titleEl.textContent = title;
        if (msgEl) msgEl.textContent = message;
        if (confirmErr) confirmErr.classList.add('hidden');
        if (!okBtn) return;
        okBtn.textContent = label;
        okBtn.className = `rounded-xl px-5 py-2.5 text-sm font-semibold text-white transition bg-red-600 hover:bg-red-700`;
        okBtn.disabled = false;
        okBtn.onclick = async () => {
            okBtn.disabled = true;
            try {
                await send(url, method);
                location.reload();
            } catch (err) {
                if (confirmErr) {
                    confirmErr.textContent = err.message;
                    confirmErr.classList.remove('hidden');
                }
                okBtn.disabled = false;
            }
        };
        openModal(confirmModal);
    }

    // Row menu
    const menu = $('#row-menu');
    let menuBtn = null;
    const closeMenu = () => {
        if (menu) menu.classList.add('hidden');
        menuBtn = null;
    };
    function item(label, cls, fn) {
        const b = document.createElement('button');
        b.type = 'button';
        b.className = `block w-full px-4 py-2 text-left text-sm font-medium transition ${cls}`;
        b.textContent = label;
        b.onclick = () => { closeMenu(); fn(); };
        return b;
    }
    function openMenu(btn) {
        if (!menu) return;
        const d = { ...btn.dataset };
        menu.replaceChildren();
        menu.append(
            item('Edit', 'text-black/80 hover:bg-black/5', () => openEdit(d)),
            item('Delete', 'text-red-600 hover:bg-red-50', () => ask({
                title: 'Delete subject?',
                message: `"${d.name}" will be deleted permanently. This cannot be undone.`,
                label: 'Delete',
                url: d.deleteUrl,
                method: 'DELETE',
            })),
        );
        menu.classList.remove('hidden');
        const r = btn.getBoundingClientRect();
        const w = menu.offsetWidth;
        const h = menu.offsetHeight;
        const left = Math.max(8, Math.min(r.right - w, window.innerWidth - w - 8));
        let top = r.bottom + 4;
        if (top + h > window.innerHeight - 8) top = Math.max(8, r.top - h - 4);
        menu.style.left = `${left}px`;
        menu.style.top = `${top}px`;
        menuBtn = btn;
    }

    document.querySelectorAll('[data-menu]').forEach((btn) => {
        btn.onclick = (e) => {
            e.stopPropagation();
            menuBtn === btn ? closeMenu() : openMenu(btn);
        };
    });
    document.addEventListener('click', (e) => {
        if (menuBtn && menu && !menu.contains(e.target)) closeMenu();
    });
    window.addEventListener('scroll', closeMenu, true);
    window.addEventListener('resize', closeMenu);
    document.addEventListener('keydown', (e) => {
        if (e.key !== 'Escape') return;
        closeMenu();
        document.querySelectorAll('[data-modal]').forEach(closeModal);
    });
})();
</script>
@endpush
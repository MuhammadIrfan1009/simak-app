@props([
    'showRoute'     => null,
    'showParam'     => null,
    'editRoute'     => null,
    'editParam'     => null,
    'deleteRoute'   => null,
    'deleteParam'   => null,
    'deleteConfirm' => 'Yakin ingin menghapus data ini?',
])

<div class="flex flex-wrap items-center justify-center gap-1.5">
    @if ($showRoute)
        <a href="{{ route($showRoute, $showParam) }}"
           class="inline-flex items-center gap-1 rounded-lg px-2.5 py-2 sm:py-1.5 text-xs font-semibold text-indigo-600 bg-indigo-50/60 hover:bg-indigo-100/70 transition-colors">
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7Z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9a3 3 0 1 0 0 6 3 3 0 0 0 0-6Z"/>
            </svg>
            Detail
        </a>
    @endif

    @if ($editRoute)
        <a href="{{ route($editRoute, $editParam) }}"
           class="inline-flex items-center gap-1 rounded-lg px-2.5 py-2 sm:py-1.5 text-xs font-semibold text-amber-700 bg-amber-50/70 hover:bg-amber-100/80 transition-colors">
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-3.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z"/>
            </svg>
            Edit
        </a>
    @endif

    @if ($deleteRoute)
        <form action="{{ route($deleteRoute, $deleteParam) }}" method="POST" class="inline">
            @csrf
            @method('DELETE')
            <button type="submit"
                    onclick="return confirm('{{ $deleteConfirm }}')"
                    class="inline-flex items-center gap-1 rounded-lg px-2.5 py-2 sm:py-1.5 text-xs font-semibold text-rose-600 bg-rose-50/70 hover:bg-rose-100/80 transition-colors cursor-pointer">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9 14 19M10 9l-.74 10M6 5h12M9 5V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v1"/>
                </svg>
                Hapus
            </button>
        </form>
    @endif
</div>

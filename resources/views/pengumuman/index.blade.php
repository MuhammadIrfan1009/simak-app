@extends('layouts.app')

@section('content')
<div class="py-6 sm:py-10">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

        <x-page-header
            title="Pengumuman Akademik"
            subtitle="Informasi resmi perkuliahan, KRS, dan ujian."
            color="amber"
            :paths="['M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z']"
        >
            @if (auth()->user()->isAdmin())
                <a href="{{ route('pengumuman.create') }}" class="btn btn-primary">+ Buat Pengumuman</a>
            @endif
        </x-page-header>

        @if (session('success'))
            <div class="mb-5"><x-alert type="success" :message="session('success')" /></div>
        @endif

        <div class="space-y-4">
            @forelse ($pengumumans as $info)
                <article class="card {{ $info->is_pinned ? 'border-indigo-200 bg-indigo-50/30' : '' }}">
                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                        <div class="space-y-2 min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                @if ($info->is_pinned)
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-indigo-600 text-white">Disematkan</span>
                                @endif
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase bg-amber-50 text-amber-700 border border-amber-200">
                                    {{ $info->kategori }}
                                </span>
                                <span class="text-xs text-slate-400">
                                    {{ $info->published_at?->translatedFormat('d M Y, H:i') }} • Target: {{ ucfirst($info->target_role) }}
                                </span>
                            </div>
                            <h2 class="text-base sm:text-lg font-bold text-slate-900">{{ $info->judul }}</h2>
                            <p class="text-sm text-slate-600 leading-relaxed whitespace-pre-line">{{ $info->isi }}</p>
                        </div>

                        @if (auth()->user()->isAdmin())
                            <div class="shrink-0">
                                <x-action-buttons
                                    edit-route="pengumuman.edit" :edit-param="$info"
                                    delete-route="pengumuman.destroy" :delete-param="$info"
                                    delete-confirm="Hapus pengumuman ini?"
                                />
                            </div>
                        @endif
                    </div>
                </article>
            @empty
                <div class="card"><x-empty-state text="Belum ada pengumuman akademik." /></div>
            @endforelse
        </div>

        <div class="mt-6">{{ $pengumumans->links() }}</div>
    </div>
</div>
@endsection

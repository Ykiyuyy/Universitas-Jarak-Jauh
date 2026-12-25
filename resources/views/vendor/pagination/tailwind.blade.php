@if ($paginator->hasPages())
    <nav class="flex flex-wrap items-center justify-end gap-1.5" aria-label="Paginasi halaman">
        @if ($paginator->onFirstPage())
            <span class="cursor-not-allowed rounded-lg border border-line bg-white px-3.5 py-2 text-sm font-bold text-slate-400">Sebelumnya</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="rounded-lg border border-line bg-white px-3.5 py-2 text-sm font-bold text-navy-900 hover:bg-navy-50">Sebelumnya</a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="px-2 text-sm text-slate-400">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span aria-current="page" class="rounded-lg bg-navy-900 px-3.5 py-2 text-sm font-bold text-white">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="rounded-lg border border-line bg-white px-3.5 py-2 text-sm font-bold text-navy-900 hover:bg-navy-50">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="rounded-lg border border-line bg-white px-3.5 py-2 text-sm font-bold text-navy-900 hover:bg-navy-50">Berikutnya</a>
        @else
            <span class="cursor-not-allowed rounded-lg border border-line bg-white px-3.5 py-2 text-sm font-bold text-slate-400">Berikutnya</span>
        @endif
    </nav>
@endif

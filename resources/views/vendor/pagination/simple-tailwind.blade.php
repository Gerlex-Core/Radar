<div class="flex justify-center gap-2">
    {{-- Previous --}}
    @if ($paginator->onFirstPage())
        <span class="bg-slate-100 text-slate-400 px-4 py-2 rounded-full text-sm font-semibold cursor-not-allowed">
            <i class="fa-solid fa-chevron-left mr-1"></i> Anterior
        </span>
    @else
        <a href="{{ $paginator->previousPageUrl() }}" class="bg-white hover:bg-libre-green hover:text-white text-slate-600 px-4 py-2 rounded-full text-sm font-semibold shadow-sm border border-gray-100 transition">
            <i class="fa-solid fa-chevron-left mr-1"></i> Anterior
        </a>
    @endif

    {{-- Page Info --}}
    <span class="bg-white text-slate-600 px-4 py-2 rounded-full text-sm font-semibold shadow-sm border border-gray-100">
        Página {{ $paginator->currentPage() }}
    </span>

    {{-- Next --}}
    @if ($paginator->hasMorePages())
        <a href="{{ $paginator->nextPageUrl() }}" class="bg-white hover:bg-libre-green hover:text-white text-slate-600 px-4 py-2 rounded-full text-sm font-semibold shadow-sm border border-gray-100 transition">
            Siguiente <i class="fa-solid fa-chevron-right ml-1"></i>
        </a>
    @else
        <span class="bg-slate-100 text-slate-400 px-4 py-2 rounded-full text-sm font-semibold cursor-not-allowed">
            Siguiente <i class="fa-solid fa-chevron-right ml-1"></i>
        </span>
    @endif
</div>

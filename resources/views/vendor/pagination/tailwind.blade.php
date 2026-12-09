@if ($paginator->hasPages())
    <nav class="pagination-nav">
        <div class="pagination-info">
            Mostrando <strong>{{ $paginator->firstItem() }}</strong> a <strong>{{ $paginator->lastItem() }}</strong> de <strong>{{ $paginator->total() }}</strong> produtos
        </div>

        <ul class="pagination-list">
            {{-- Botão Anterior --}}
            @if ($paginator->onFirstPage())
                <li><span class="page-link disabled">&laquo; Anterior</span></li>
            @else
                <li><a href="{{ $paginator->previousPageUrl() }}" class="page-link">&laquo; Anterior</a></li>
            @endif

            {{-- Números das Páginas --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <li><span class="page-link disabled">{{ $element }}</span></li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li><span class="page-link active">{{ $page }}</span></li>
                        @else
                            <li><a href="{{ $url }}" class="page-link">{{ $page }}</a></li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Botão Próxima --}}
            @if ($paginator->hasMorePages())
                <li><a href="{{ $paginator->nextPageUrl() }}" class="page-link">Próxima &raquo;</a></li>
            @else
                <li><span class="page-link disabled">Próxima &raquo;</span></li>
            @endif
        </ul>
    </nav>
@endif

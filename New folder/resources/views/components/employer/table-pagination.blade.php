{{-- Needs: $page, $lastPage, $pages, $found, $per, $pageUrl (closure: page number => url) --}}
@if ($found > 0)
    @php($from = ($page - 1) * $per + 1)
    @php($to = min($found, $page * $per))
    <div class="tb-foot">
        <span class="tb-count">Showing <b>{{ $from }}–{{ $to }}</b> of <b>{{ $found }}</b></span>
        @if ($lastPage > 1)
            <nav class="tb-pages" aria-label="Pages">
                @if ($page > 1)<a class="tb-pg" href="{{ $pageUrl($page - 1) }}" aria-label="Previous page"><i class="bi bi-chevron-left"></i></a>@else<span class="tb-pg off"><i class="bi bi-chevron-left"></i></span>@endif
                @foreach ($pages as $n)
                    @if (! $loop->first && $n - $pages[$loop->index - 1] > 1)<span class="tb-pg gap">…</span>@endif
                    <a class="tb-pg {{ $n === $page ? 'active' : '' }}" href="{{ $pageUrl($n) }}" @if ($n === $page) aria-current="page" @endif>{{ $n }}</a>
                @endforeach
                @if ($page < $lastPage)<a class="tb-pg" href="{{ $pageUrl($page + 1) }}" aria-label="Next page"><i class="bi bi-chevron-right"></i></a>@else<span class="tb-pg off"><i class="bi bi-chevron-right"></i></span>@endif
            </nav>
        @endif
    </div>
@endif

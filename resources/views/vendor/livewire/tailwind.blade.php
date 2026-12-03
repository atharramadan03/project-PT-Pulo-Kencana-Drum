@php
if (! isset($scrollTo)) {
    $scrollTo = '#page-root';
}

$scrollIntoViewJsSnippet = ($scrollTo !== false)
    ? <<<JS
       (\$el.closest('{$scrollTo}') || document.querySelector('{$scrollTo}') || document.body).scrollIntoView({ behavior: 'smooth', block: 'start' })
    JS
    : '';
@endphp

<div>
    @if ($paginator->hasPages())
        <nav role="navigation" aria-label="Paginasi" class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-1 justify-between sm:hidden">
                @if ($paginator->onFirstPage())
                    <span class="btn btn-outline btn-sm pointer-events-none opacity-40">Sebelumnya</span>
                @else
                    <button type="button" wire:click="previousPage('{{ $paginator->getPageName() }}')" x-on:click="{{ $scrollIntoViewJsSnippet }}" wire:loading.attr="disabled" class="btn btn-outline btn-sm cursor-pointer">Sebelumnya</button>
                @endif

                @if ($paginator->hasMorePages())
                    <button type="button" wire:click="nextPage('{{ $paginator->getPageName() }}')" x-on:click="{{ $scrollIntoViewJsSnippet }}" wire:loading.attr="disabled" class="btn btn-outline btn-sm cursor-pointer">Berikutnya</button>
                @else
                    <span class="btn btn-outline btn-sm pointer-events-none opacity-40">Berikutnya</span>
                @endif
            </div>

            <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between gap-3">
                <p class="text-xs text-muted-foreground tabular-nums">
                    Menampilkan <span class="font-medium text-foreground">{{ $paginator->firstItem() }}</span>–<span class="font-medium text-foreground">{{ $paginator->lastItem() }}</span>
                    dari <span class="font-medium text-foreground">{{ $paginator->total() }}</span> data
                </p>

                <div class="flex items-center gap-1">
                    @if ($paginator->onFirstPage())
                        <span class="page-btn pointer-events-none opacity-40" aria-hidden="true">
                            <x-ui.icon name="chevron-left" class="h-4 w-4" />
                        </span>
                    @else
                        <button type="button" wire:click="previousPage('{{ $paginator->getPageName() }}')" x-on:click="{{ $scrollIntoViewJsSnippet }}" wire:loading.attr="disabled" class="page-btn cursor-pointer" aria-label="Halaman sebelumnya">
                            <x-ui.icon name="chevron-left" class="h-4 w-4" />
                        </button>
                    @endif

                    @foreach ($elements as $element)
                        @if (is_string($element))
                            <span class="page-btn pointer-events-none opacity-40">{{ $element }}</span>
                        @endif

                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                <span wire:key="paginator-{{ $paginator->getPageName() }}-page{{ $page }}">
                                    @if ($page == $paginator->currentPage())
                                        <span class="page-btn" aria-current="page">{{ $page }}</span>
                                    @else
                                        <button type="button" wire:click="gotoPage({{ $page }}, '{{ $paginator->getPageName() }}')" x-on:click="{{ $scrollIntoViewJsSnippet }}" class="page-btn cursor-pointer" aria-label="Halaman {{ $page }}">{{ $page }}</button>
                                    @endif
                                </span>
                            @endforeach
                        @endif
                    @endforeach

                    @if ($paginator->hasMorePages())
                        <button type="button" wire:click="nextPage('{{ $paginator->getPageName() }}')" x-on:click="{{ $scrollIntoViewJsSnippet }}" wire:loading.attr="disabled" class="page-btn cursor-pointer" aria-label="Halaman berikutnya">
                            <x-ui.icon name="chevron-right" class="h-4 w-4" />
                        </button>
                    @else
                        <span class="page-btn pointer-events-none opacity-40" aria-hidden="true">
                            <x-ui.icon name="chevron-right" class="h-4 w-4" />
                        </span>
                    @endif
                </div>
            </div>
        </nav>
    @endif
</div>


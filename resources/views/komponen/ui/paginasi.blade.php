@props([
    'paginator',
    'border' => true,
    'kelas' => 'mt-6',
])

@if ($paginator && $paginator->hasPages())
    <div {{ $attributes->merge(['class' => ($border ? 'pt-4 border-t border-slate-100 ' : '') . $kelas]) }}>
        {{ $paginator->links() }}
    </div>
@endif


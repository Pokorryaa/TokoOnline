@php
    $alertStyles = [
        'success' => 'border-emerald-200 bg-emerald-50 text-emerald-800',
        'error' => 'border-red-200 bg-red-50 text-red-800',
        'warning' => 'border-amber-200 bg-amber-50 text-amber-800',
    ];
@endphp
@foreach(['success' => '✓', 'error' => '!', 'warning' => 'i'] as $type => $icon)
    @if(session($type))
        <div class="mx-auto w-full max-w-[1240px] px-4 sm:px-6">
            <div class="mt-4 flex items-start gap-2.5 rounded-2xl border px-4 py-3 text-sm shadow-[0_12px_30px_-18px_rgba(13,18,32,0.2)] {{ $alertStyles[$type] }}" role="alert">
                <span class="grid size-[22px] shrink-0 place-items-center rounded-full bg-black/5 text-[0.72rem] font-bold" aria-hidden="true">{{ $icon }}</span>
                <span>{{ session($type) }}</span>
            </div>
        </div>
    @endif
@endforeach

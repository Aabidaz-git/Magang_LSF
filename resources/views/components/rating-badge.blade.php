{{--
    Komponen logo klasifikasi usia resmi LSF RI.
    Penggunaan: @include('components.rating-badge', ['rating' => 'SU', 'size' => 'md'])
    Size: sm (20px), md (28px), lg (40px), xl (56px)
--}}

@php
    $sizes = [
        'sm'  => ['container' => 'w-5 h-5',    'text' => 'text-[7px]',  'px' => 20],
        'md'  => ['container' => 'w-7 h-7',    'text' => 'text-[9px]',  'px' => 28],
        'lg'  => ['container' => 'w-10 h-10',  'text' => 'text-[11px]', 'px' => 40],
        'xl'  => ['container' => 'w-14 h-14',  'text' => 'text-sm',     'px' => 56],
        '2xl' => ['container' => 'w-20 h-20',  'text' => 'text-lg',     'px' => 80],
    ];

    $sz     = $sizes[$size ?? 'md'];
    $r      = $rating ?? 'SU';
    $inline = $inline ?? false;
@endphp

@if($r === 'SU')
    {{-- Lingkaran Hijau --}}
    <div class="{{ $sz['container'] }} rounded-full flex items-center justify-center font-black text-white {{ $sz['text'] }} shrink-0"
         style="background:#6BBF4E;"
         title="SU — Semua Umur">
        SU
    </div>

@elseif($r === '13+')
    {{-- Segitiga Kuning — clip-path triangle --}}
    <div class="{{ $sz['container'] }} flex items-center justify-center font-black text-white {{ $sz['text'] }} shrink-0 relative overflow-hidden"
         style="clip-path:polygon(50% 0%,0% 100%,100% 100%);background:#E8C930;"
         title="13+ — 13 Tahun ke Atas">
        <span class="absolute" style="bottom:20%;font-size:inherit">13+</span>
    </div>

@elseif($r === '17+')
    {{-- Kotak Merah --}}
    <div class="{{ $sz['container'] }} rounded-sm flex items-center justify-center font-black text-white {{ $sz['text'] }} shrink-0"
         style="background:#C0392B;"
         title="17+ — 17 Tahun ke Atas">
        17+
    </div>

@elseif($r === '21+')
    {{-- Belah Ketupat Hitam --}}
    <div class="{{ $sz['container'] }} flex items-center justify-center font-black text-white {{ $sz['text'] }} shrink-0"
         style="clip-path:polygon(50% 0%,100% 50%,50% 100%,0% 50%);background:#1a1a1a;"
         title="21+ — 21 Tahun ke Atas">
        21+
    </div>

@else
    {{-- Fallback --}}
    <div class="{{ $sz['container'] }} rounded flex items-center justify-center font-black text-white {{ $sz['text'] }} shrink-0 bg-slate-400">
        {{ $r }}
    </div>
@endif


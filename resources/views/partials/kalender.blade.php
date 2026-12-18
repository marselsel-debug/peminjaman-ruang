{{-- Kalender 1 bulan untuk satu ruangan. Variabel: $room, $kal (awal bulan), $items (booking disetujui ruangan ini di bulan tsb) --}}
@php
    $first = $kal->copy()->startOfMonth();
    $offset = $first->dayOfWeekIso - 1;          // Senin = kolom pertama
    $days = $first->daysInMonth;
    $byDate = $items->groupBy(fn ($b) => $b->tanggal->toDateString());
    $hari = today();
@endphp
<div class="cal-head">
    @foreach (['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $h)
        <div>{{ $h }}</div>
    @endforeach
</div>
<div class="cal-grid">
    @for ($i = 0; $i < $offset; $i++)
        <div class="cal-cell empty"></div>
    @endfor
    @for ($d = 1; $d <= $days; $d++)
        @php
            $date = $first->copy()->day($d);
            $list = $byDate->get($date->toDateString());
            $past = $date->lt($hari);
            $cls = $past ? 'past' : ($list ? 'busy' : 'free');
            $tip = $list
                ? $list->map(fn ($b) => $b->jam . ' ' . $b->nama_kegiatan)->implode("\n")
                : ($past ? '' : 'Tersedia');
        @endphp
        <div class="cal-cell {{ $cls }} {{ $date->isSameDay($hari) ? 'today' : '' }}" title="{{ $tip }}">{{ $d }}</div>
    @endfor
</div>

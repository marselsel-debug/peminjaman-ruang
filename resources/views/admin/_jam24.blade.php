{{-- Dropdown jam (00-23) + menit (per 5 menit); nilai dikirim lewat input tersembunyi {{ $field }} berformat HH:MM --}}
<label class="form-label small mb-0">{{ $label }} (24 jam)</label>
<input type="hidden" name="{{ $field }}" id="{{ $field }}" value="{{ $nilai }}">
<div class="input-group input-group-sm">
    <select class="form-select" id="{{ $field }}_h" aria-label="{{ $label }} - jam">
        <option value="">JJ</option>
        @foreach (range(0, 23) as $h)
            <option value="{{ sprintf('%02d', $h) }}">{{ sprintf('%02d', $h) }}</option>
        @endforeach
    </select>
    <span class="input-group-text">:</span>
    <select class="form-select" id="{{ $field }}_m" aria-label="{{ $label }} - menit">
        <option value="">MM</option>
        @foreach (range(0, 55, 5) as $m)
            <option value="{{ sprintf('%02d', $m) }}">{{ sprintf('%02d', $m) }}</option>
        @endforeach
    </select>
</div>
@error($field)<div class="text-danger small">{{ $message }}</div>@enderror

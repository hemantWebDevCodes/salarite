{{-- Searchable select / tag picker. Needs: $name, $label, $options (list). Optional: $multi, $allowNew, $required, $full, $bulk, $placeholder --}}
@php
    $multi = $multi ?? true;
    $old = old($name, []);
    $selected = array_values(array_filter(is_array($old) ? $old : [$old], fn ($v) => $v !== null && $v !== ''));
@endphp
<div class="jf-field {{ !empty($full) ? 'is-full' : '' }}" data-field="{{ $name }}" @if (!empty($required)) data-required @endif>
    <div class="jf-label-row">
        <label class="jf-label" for="f-{{ $name }}">{{ $label }}@if (!empty($required)) <b aria-hidden="true">*</b>@endif</label>
        @if (!empty($bulk))
            <span class="jf-bulk">
                <button type="button" class="jf-mini" data-combo-all="{{ $name }}">Select all</button>
                <button type="button" class="jf-mini is-ghost" data-combo-none="{{ $name }}">Deselect all</button>
            </span>
        @endif
    </div>
    <div class="jf-combo" id="f-{{ $name }}" data-combo
         data-name="{{ $name }}"
         data-multi="{{ $multi ? 1 : 0 }}"
         data-allow-new="{{ !empty($allowNew) ? 1 : 0 }}"
         data-placeholder="{{ $placeholder ?? ($multi ? 'Search and select' : 'Search or select') }}"
         data-options="{{ json_encode(array_values($options)) }}"
         data-value="{{ json_encode($selected) }}"></div>
    @error($name)<p class="jf-error">{{ $message }}</p>@enderror
</div>

{{-- Select field for the Create Job form. Needs: $name, $label, $options (value => label). Optional: $required, $full --}}
@php $val = (string) old($name, $value ?? ''); @endphp
<div class="jf-field {{ !empty($full) ? 'is-full' : '' }}" data-field="{{ $name }}" @if (!empty($required)) data-required @endif>
    <label class="jf-label" for="f-{{ $name }}">{{ $label }}@if (!empty($required)) <b aria-hidden="true">*</b>@endif</label>
    <select class="form-select" id="f-{{ $name }}" name="{{ $name }}">
        <option value="">Please select</option>
        @foreach ($options as $k => $t)
            <option value="{{ $k }}" @selected($val === (string) $k)>{{ $t }}</option>
        @endforeach
    </select>
    @error($name)<p class="jf-error">{{ $message }}</p>@enderror
</div>

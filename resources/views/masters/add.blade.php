@extends(request()->ajax() ? 'layout.ajax' : 'layout.app')

@section('title', ($isEdit ? 'Edit ' : 'Add ') . $masterConfig['name'] . ' | Austro Carbon ERP')
@section('eyebrow', 'Master Configuration')
@section('header_title', ($isEdit ? 'Edit ' : 'Add ') . $masterConfig['name'])

@section('content')
<style>
    .kl-form-container {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.04);
        border: 1px solid #e2f0e0;
        overflow: hidden;
    }

    .kl-form-header {
        background: #0b5e2b;
        padding: 24px 30px;
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .kl-form-icon-wrap {
        width: 48px;
        height: 48px;
        background: #ffffff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #0b5e2b;
        font-size: 1.2rem;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
    }

    .kl-form-header h3 {
        margin: 0 0 4px 0;
        color: #ffffff;
        font-size: 1.2rem;
        font-weight: 800;
    }

    .kl-form-header p {
        margin: 0;
        color: rgba(255, 255, 255, 0.8);
        font-size: 0.85rem;
        font-weight: 500;
    }

    .kl-form-body {
        padding: 30px;
    }

    .kl-section-title {
        color: #0b5e2b;
        font-size: 0.95rem;
        font-weight: 800;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .kl-section-title i {
        font-size: 1.1rem;
    }

    .kl-grid-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    @media (max-width: 768px) {
        .kl-grid-2 {
            grid-template-columns: 1fr;
        }
    }

    .kl-field {
        background: #fff;
        border: 1px solid #e4f0e2;
        border-radius: 8px;
        padding: 14px 16px;
        position: relative;
        transition: border-color 0.2s, box-shadow 0.2s;
    }

    .kl-field:focus-within {
        border-color: #0b5e2b;
        box-shadow: 0 0 0 3px rgba(11, 94, 43, 0.1);
    }

    .kl-field label {
        display: block;
        font-size: 0.75rem;
        font-weight: 800;
        color: #1a3325;
        margin-bottom: 8px;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .kl-field label .req {
        color: #dc2626;
        margin-left: 2px;
    }

    .kl-field-input-wrap {
        position: relative;
    }

    .kl-field input:not([type="checkbox"]),
    .kl-field select,
    .kl-field textarea {
        width: 100%;
        box-sizing: border-box;
        border: none;
        background: transparent;
        font-size: 0.95rem;
        font-weight: 500;
        color: #1b2d20;
        outline: none;
        appearance: none;
        padding: 0;
        margin: 0;
        line-height: 1.5;
        height: 24px;
    }

    .kl-field textarea {
        height: auto;
        min-height: 60px;
    }

    .kl-field.has-icon input:not([type="checkbox"]),
    .kl-field.has-icon select,
    .kl-field.has-icon textarea {
        padding-right: 30px;
        /* space for icon */
    }

    .kl-field input::placeholder,
    .kl-field textarea::placeholder {
        color: #a0b8a2;
    }

    .kl-field-icon {
        position: absolute;
        right: 0;
        top: 50%;
        transform: translateY(-50%);
        color: #47a643;
        pointer-events: none;
        font-size: 1rem;
    }

    .kl-field select {
        cursor: pointer;
    }

    .kl-error {
        font-size: 0.75rem;
        color: #dc2626;
        margin-top: 8px;
        display: flex;
        align-items: center;
        gap: 5px;
        font-weight: 600;
    }

    .kl-form-footer {
        padding: 20px 30px;
        background: #fafdfa;
        border-top: 1px solid #eef8ec;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .kl-footer-info {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #47a643;
        font-size: 0.85rem;
        font-weight: 600;
    }

    .kl-footer-actions {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .kl-btn-submit {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #0b5e2b;
        color: #fff;
        border: none;
        border-radius: 8px;
        font-size: 0.9rem;
        font-weight: 700;
        padding: 10px 24px;
        cursor: pointer;
        transition: opacity 0.2s, background 0.2s;
    }

    .kl-btn-submit:hover {
        background: #084921;
    }

    .kl-btn-cancel {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #fff;
        color: #1a3325;
        border: 1px solid #d1e8cc;
        border-radius: 8px;
        font-size: 0.9rem;
        font-weight: 700;
        padding: 9px 22px;
        cursor: pointer;
        transition: all 0.2s;
        text-decoration: none;
    }

    .kl-btn-cancel:hover {
        background: #f3f9f2;
        border-color: #0b5e2b;
    }
</style>

<div class="kl-page">
    <form action="{{ $isEdit ? route('masters.update', [$masterKey, $record->id]) : route('masters.store', $masterKey) }}" method="POST" enctype="multipart/form-data" autocomplete="off" id="masterForm">
        @csrf
        @if($isEdit)
        @method('PUT')
        @endif

        <div class="kl-form-container">
            <div class="kl-form-header">
                <div class="kl-form-icon-wrap">
                    <i class="fa-regular fa-calendar-plus"></i>
                </div>
                <div>
                    <h3>{{ $isEdit ? 'Edit ' : 'Add ' }} {{ str_replace(' Master', '', $masterConfig['name']) }}</h3>
                    <p>{{ $isEdit ? 'Update existing master record details' : 'Create a new master record' }}</p>
                </div>
            </div>

            <div class="kl-form-body">
                <div class="kl-section-title">
                    <i class="fa-regular fa-address-card"></i> Record Details
                </div>

                <div class="kl-grid-2">
                    @foreach($masterConfig['fields'] as $field)
                    @php
                    // Determine icon based on field type and name
                    $icon = 'fa-regular fa-pen-to-square';
                    $showIcon = true;
                    if (($field['type'] ?? 'text') === 'select') {
                    $icon = 'fa-solid fa-chevron-down';
                    } elseif (str_contains(strtolower($field['name']), 'time') || ($field['type'] ?? '') === 'time' || ($field['type'] ?? '') === 'date') {
                    // Browsers add their own icons for time/date inputs
                    $showIcon = false;
                    } elseif (str_contains(strtolower($field['name']), 'name')) {
                    $icon = 'fa-regular fa-user';
                    }
                    @endphp

                    <div class="kl-field {{ $showIcon ? 'has-icon' : '' }}">
                        <label for="{{ $field['name'] }}">
                            {{ $field['label'] }}
                            @if(str_contains($field['rules'] ?? '', 'required'))
                            <span class="req">*</span>
                            @endif
                        </label>

                        <div class="kl-field-input-wrap">
                            @if(($field['type'] ?? 'text') === 'textarea')
                            <textarea id="{{ $field['name'] }}" name="{{ $field['name'] }}" class="@error($field['name']) is-invalid @enderror" placeholder="Enter {{ strtolower($field['label']) }}..." rows="2">{{ old($field['name'], $record?->{$field['name']} ?? '') }}</textarea>
                            @elseif(($field['type'] ?? 'text') === 'file')
                            <input id="{{ $field['name'] }}" type="file" name="{{ $field['name'] }}" class="@error($field['name']) is-invalid @enderror" accept="image/*" style="padding-top: 4px;">
                            @if($isEdit && !empty($record?->{$field['name']}))
                            <div class="subtle" style="margin-top: 8px; font-size: 0.78rem;">
                                <i class="fa-solid fa-file-image"></i> Current file: {{ basename($record->{$field['name']}) }}
                            </div>
                            @endif
                            @elseif(($field['type'] ?? 'text') === 'checkbox')
                            <div style="margin-top: 4px;">
                                <label style="display: inline-flex; align-items: center; gap: 10px; font-weight: 700; cursor: pointer; text-transform: none; letter-spacing: normal;">
                                    <input type="checkbox" name="{{ $field['name'] }}" value="1" {{ old($field['name'], $record?->{$field['name']} ?? false) ? 'checked' : '' }} style="width: auto; cursor: pointer; padding: 0;">
                                    Active / Enabled
                                </label>
                            </div>
                            @elseif(($field['type'] ?? 'text') === 'select')
                            @php($selectedValue = old($field['name'], $record?->{$field['name']} ?? ($field['default'] ?? 'Active')))
                            <select
                                id="{{ $field['name'] }}"
                                name="{{ $field['name'] }}"
                                class="@error($field['name']) is-invalid @enderror">
                                @foreach(($field['options'] ?? []) as $option)
                                <option value="{{ $option }}" @selected($selectedValue===$option)>{{ $option }}</option>
                                @endforeach
                            </select>
                            @if($showIcon)<i class="{{ $icon }} kl-field-icon"></i>@endif
                            @else
                            <input
                                id="{{ $field['name'] }}"
                                type="{{ $field['type'] ?? 'text' }}"
                                name="{{ $field['name'] }}"
                                class="@error($field['name']) is-invalid @enderror"
                                placeholder="Enter {{ strtolower($field['label']) }}..."
                                value="{{ old($field['name'], $record?->{$field['name']} ?? '') }}">
                            @if($showIcon)<i class="{{ $icon }} kl-field-icon"></i>@endif
                            @endif
                        </div>

                        @error($field['name'])
                        <div class="kl-error"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>
                        @enderror
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="kl-form-footer">
                <div class="kl-footer-info">
                    <i class="fa-solid fa-circle-info"></i> Please verify all information before saving.
                </div>
                <div class="kl-footer-actions">
                    <button type="submit" form="masterForm" class="kl-btn-submit">
                        <i class="fa-solid fa-floppy-disk"></i> Save Record
                    </button>
                    <a href="{{ route('masters.view', $masterKey) }}" class="kl-btn-cancel"><i class="fa-solid fa-xmark"></i> Cancel</a>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

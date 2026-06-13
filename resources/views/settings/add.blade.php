@extends(request()->ajax() ? 'layout.ajax' : 'layout.app')

@section('title', ($setting->id ? 'Edit' : 'Add') . ' Settings | Austro Carbon ERP')
@section('eyebrow', 'Admin Configuration')

@section('content')
<style>
    .kl-form-page {
        margin: 0 0 36px;
    }

    .kl-form-card {
        background: #fff;
        border: 1px solid #d8ecd4;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 24px rgba(47, 97, 48, 0.07);
    }

    .kl-form-head {
        background: var(--green);
        color: #fff;
        padding: 18px 24px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .kl-form-icon {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.18);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .kl-form-head h3 {
        margin: 0;
        color: #fff;
        font-size: 1.05rem;
        font-weight: 800;
    }

    .kl-form-head p {
        margin: 4px 0 0;
        color: rgba(255, 255, 255, 0.78);
        font-size: 0.74rem;
        font-weight: 500;
    }

    .kl-form-body {
        padding: 24px;
    }

    .kl-field-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 22px;
        align-items: start;
    }

    .kl-field-grid.full-width {
        grid-template-columns: 1fr;
    }

    .kl-field label {
        display: block;
        margin-bottom: 6px;
        color: #3d5e3f;
        font-size: 0.7rem;
        font-weight: 800;
        letter-spacing: 0.07em;
        text-transform: uppercase;
    }

    .kl-field .form-control,
    .kl-field .form-select {
        width: 100%;
        box-sizing: border-box;
        border: 1.5px solid #d1e8cc;
        border-radius: 10px;
        padding: 9px 12px;
        font-size: 0.88rem;
        font-weight: 600;
        color: #1b2d20;
        background-color: #fff;
        box-shadow: none;
        outline: none;
        min-height: 42px;
    }

    .kl-field textarea.form-control {
        min-height: 100px;
        resize: vertical;
    }

    .kl-field .form-control:focus,
    .kl-field .form-select:focus {
        border-color: var(--green);
        box-shadow: 0 0 0 3px rgba(28, 122, 57, 0.12);
    }

    .kl-form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding: 16px 24px;
        border-top: 1px solid #e8f3e4;
        background: #f8faf7;
    }

    @media (max-width: 768px) {
        .kl-field-grid {
            grid-template-columns: 1fr;
        }

        .kl-form-actions {
            flex-direction: column-reverse;
        }

        .kl-form-actions .btn {
            width: 100%;
        }
    }

    .kl-page {
        padding: 24px;
    }

    .current-logo {
        margin-top: 10px;
        max-width: 150px;
        max-height: 150px;
        border: 1px dashed #d1e8cc;
        padding: 8px;
        border-radius: 8px;
        background: #f9fbf8;
        display: block;
    }
</style>
<div class="kl-page">
    <div class="kl-form-page">
        <div class="kl-form-card">
            <div class="kl-form-head">
                <div class="kl-form-icon">
                    <i class="fa-solid fa-cogs"></i>
                </div>
                <div>
                    <h3>{{ $setting->id ? 'Edit Company Settings' : 'Add Company Settings' }}</h3>
                    <p>{{ $setting->id ? 'Update global company settings and logo' : 'Configure company details and logo' }}</p>
                </div>
            </div>
            <div class="kl-form-body">
                <form method="POST" action="{{ $setting->id ? route('settings.update', $setting->id) : route('settings.store') }}" enctype="multipart/form-data" autocomplete="off">
                    @csrf
                    @if($setting->id)
                    @method('PUT')
                    @endif
                    
                    <div class="kl-field-grid">
                        <div class="kl-field">
                            <label for="company_name">Company Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('company_name') is-invalid @enderror" id="company_name" name="company_name" placeholder="Enter Company Name" value="{{ old('company_name', $setting->company_name) }}">
                            @error('company_name')<div class="text-danger mt-1">{{ $message }}</div>@enderror
                        </div>
                        <div class="kl-field">
                            <label for="status">Status</label>
                            <select name="status" id="status" class="form-select">
                                <option value="Active" {{ old('status', $setting->status ?? 'Active') === 'Active' ? 'selected' : '' }}>Active</option>
                                <option value="Inactive" {{ old('status', $setting->status ?? '') === 'Inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="kl-field-grid full-width">
                        <div class="kl-field">
                            <label for="address">Address</label>
                            <textarea class="form-control" id="address" name="address" placeholder="Enter Company Address">{{ old('address', $setting->address) }}</textarea>
                        </div>
                    </div>

                    <div class="kl-field-grid full-width">
                        <div class="kl-field">
                            <label for="logo_image">Logo Image (optional)</label>
                            <input type="file" class="form-control @error('logo_image') is-invalid @enderror" id="logo_image" name="logo_image" accept="image/*">
                            <small class="text-muted d-block mt-1">Recommended size: 200x200px. Formats: jpeg, png, jpg, gif.</small>
                            @error('logo_image')<div class="text-danger mt-1">{{ $message }}</div>@enderror
                            
                            @if($setting->logo_image)
                            <div class="mt-3">
                                <strong>Current Logo:</strong>
                                <img src="{{ asset($setting->logo_image) }}" alt="Current Logo" class="current-logo">
                            </div>
                            @endif
                        </div>
                    </div>

            </div>
            <div class="kl-form-actions">
                <button type="submit" class="btn btn-primary">Save Settings</button>
                    <a href="{{ route('settings.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
            </form>
        </div>
    </div>
</div>
@endsection

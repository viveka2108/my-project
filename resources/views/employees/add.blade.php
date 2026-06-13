@extends(request()->ajax() ? 'layout.ajax' : 'layout.app')
@section('title', ($employee ? 'Edit' : 'Add') . ' Employee - ' . env('WEBSITE_NAME'))
@section('content')
<style>
    /* â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
   EMPLOYEE FORM â€” Kiln Log / kl-form style
   â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• */

    .ef-page {
        padding: 26px 32px 60px;
        background: #f0f4f1;
        min-height: 100vh;
        font-family: var(--font-main);
    }

    /* Form panel container */
    .kl-form {
        background: #fff;
        border: 1px solid #d8ecd4;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 24px rgba(47, 97, 48, 0.07);
        max-width: 1000px;
        margin: 0 auto;
    }

    /* Form header */
    .kl-form-head {
        background: var(--green);
        padding: 18px 26px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .kl-form-head h3 {
        font-size: 1.05rem;
        font-weight: 800;
        color: #fff;
        margin: 0;
    }

    .kl-form-head p {
        font-size: 0.72rem;
        color: rgba(255, 255, 255, 0.78);
        margin: 4px 0 0;
    }

    .kl-form-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.18);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        color: #fff;
        flex-shrink: 0;
    }

    /* Form body */
    .kl-form-body {
        padding: 26px;
    }

    /* Form sections */
    .kl-form-section {
        margin-bottom: 24px;
    }

    .kl-form-section:last-child {
        margin-bottom: 0;
    }

    .kl-form-section-label {
        font-size: 0.65rem;
        font-weight: 800;
        color: #9aba91;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        margin-bottom: 14px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .kl-form-section-label::after {
        content: '';
        flex: 1;
        height: 1px;
        background: #e5f0e0;
    }

    /* Grid system */
    .kl-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 14px;
    }

    .kl-grid:last-child {
        margin-bottom: 0;
    }

    .kl-grid.cols-3 {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }

    .kl-grid.cols-2 {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    /* Fields */
    .kl-field {
        display: flex;
        flex-direction: column;
    }

    .kl-field.span-2 {
        grid-column: span 2;
    }

    .kl-field label {
        display: block;
        font-size: 0.68rem;
        font-weight: 800;
        color: #3d5e3f;
        text-transform: uppercase;
        letter-spacing: 0.07em;
        margin-bottom: 6px;
    }

    .kl-field label span.req {
        color: #d93025;
        margin-left: 1px;
    }

    /* Input elements */
    .kl-field input,
    .kl-field select,
    .kl-field textarea {
        width: 100%;
        box-sizing: border-box;
        border: 1.5px solid #d1e8cc;
        border-radius: 8px;
        padding: 10px 14px;
        font-size: 0.86rem;
        font-weight: 600;
        color: #1b2d20;
        background: #fff;
        transition: border-color 0.2s, box-shadow 0.2s;
        outline: none;
    }

    .kl-field input:focus,
    .kl-field select:focus,
    .kl-field textarea:focus {
        border-color: #4a824e;
        box-shadow: 0 0 0 3px rgba(47, 97, 48, 0.12);
    }

    .kl-field input::placeholder {
        color: #b0c8b0;
        font-weight: 500;
    }

    .kl-field input.is-invalid,
    .kl-field select.is-invalid {
        border-color: #d93025;
    }

    /* Select element customization */
    .kl-field select {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6' viewBox='0 0 10 6'%3E%3Cpath d='M1 1l4 4 4-4' stroke='%23666' stroke-width='1.6' fill='none' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 12px center;
        padding-right: 34px;
        cursor: pointer;
        -webkit-appearance: none;
        appearance: none;
    }

    /* Password wrap */
    .kl-pwd-wrap {
        position: relative;
        width: 100%;
    }

    .kl-pwd-wrap input {
        padding-right: 42px;
    }

    .kl-pwd-toggle {
        position: absolute;
        right: 11px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: #8aaa95;
        cursor: pointer;
        font-size: 1.05rem;
        line-height: 1;
        padding: 0;
        transition: color 0.15s;
    }

    .kl-pwd-toggle:hover {
        color: var(--green);
    }

    /* Errors */
    .kl-error {
        font-size: 0.7rem;
        color: #d93025;
        margin-top: 4px;
        display: flex;
        align-items: center;
        gap: 4px;
        font-weight: 600;
    }

    /* Hints */
    .kl-hint {
        font-size: 0.68rem;
        color: #8aaa95;
        margin-top: 5px;
    }

    .kl-form-footer {
        padding: 18px 26px;
        border-top: 1px solid #e8f3e4;
        background: #f8faf7;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .kl-form-footer-hint {
        font-size: 0.76rem;
        color: #8aaa95;
        font-weight: 500;
    }

    .kl-form-footer-actions {
        display: flex;
        gap: 10px;
    }

    /* Buttons */
    .kl-btn-submit {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: var(--green);
        color: #fff;
        border: none;
        border-radius: 8px;
        font-size: 0.8rem;
        font-weight: 800;
        padding: 11px 24px;
        cursor: pointer;
        transition: opacity 0.2s;
        box-shadow: 0 4px 14px rgba(47, 97, 48, 0.28);
    }

    .kl-btn-submit:hover {
        opacity: 0.88;
    }

    .kl-btn-cancel {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: #fff;
        color: #6b7280;
        border: 1.5px solid #d1d5db;
        border-radius: 8px;
        font-size: 0.8rem;
        font-weight: 700;
        padding: 10px 20px;
        cursor: pointer;
        transition: all 0.2s;
        text-decoration: none;
    }

    .kl-btn-cancel:hover {
        background: #f3f4f6;
        color: #374151;
    }

    @media (max-width: 768px) {
        .ef-page {
            padding: 12px;
        }

        .kl-grid,
        .kl-grid.cols-3,
        .kl-grid.cols-2 {
            grid-template-columns: 1fr;
        }

        .kl-field.span-2 {
            grid-column: span 1;
        }

        .kl-form-footer {
            flex-direction: column;
            align-items: stretch;
            text-align: center;
        }

        .kl-form-footer-actions {
            justify-content: center;
        }
    }
</style>

<div class="ef-page">

    <form id="employeeForm" action="{{ url('employees/add' . ($employee ? '/' . $employee->id : '')) }}"
        method="POST" autocomplete="off" enctype="multipart/form-data">
        @csrf

    <div class="kl-form">
        <div class="kl-form-head">
            <div class="kl-form-icon">
                @if($employee)
                <i class="fa-solid fa-user-pen"></i>
                @else
                <i class="fa-solid fa-user-plus"></i>
                @endif
            </div>
            <div>
                <h3>{{ $employee ? 'Edit Employee' : 'Add Employee' }}</h3>
                <p>{{ $employee ? 'Modify employee account and personal info' : 'Create a new employee profile' }}</p>
            </div>
        </div>

        <div class="kl-form-body">
                {{-- Section 1: Employee Details --}}
                <div class="kl-form-section">
                    <div class="kl-form-section-label">
                        <i class="fa-solid fa-id-card"></i> Employee Details
                    </div>

                    <div class="kl-grid cols-3">
                        <div class="kl-field">
                            <label>Role <span class="req">*</span></label>
                            @php
                                $isSuperAdmin = session('active_role') === 'Super Admin / MD';
                                $canEditRole = !$employee || $isSuperAdmin;
                            @endphp
                            @if(!$canEditRole)
                                <input type="hidden" name="role_id" value="{{ old('role_id', $employee->role_id ?? '') }}">
                            @endif
                            <select name="role_id" class="@error('role_id') is-invalid @enderror" {{ !$canEditRole ? 'disabled' : '' }}>
                                <option value="">Select Role</option>
                                @foreach($roles as $role)
                                <option value="{{ $role->id }}" {{ old('role_id', $employee->role_id ?? '') == $role->id ? 'selected' : '' }}>{{ $role->name }}</option>
                                @endforeach
                            </select>
                            @error('role_id')<div class="kl-error"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>@enderror
                        </div>
                        <div class="kl-field">
                            <label>Employee ID <span class="req">*</span></label>
                            <input type="text" name="emp_id" class="@error('emp_id') is-invalid @enderror" placeholder="e.g. EMP001" value="{{ old('emp_id', $employee->emp_id ?? '') }}" {{ !$canEditRole ? 'readonly' : '' }}>
                            @error('emp_id')<div class="kl-error"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>@enderror
                        </div>
                        <div class="kl-field">
                            <label>Full Name <span class="req">*</span></label>
                            <input type="text" name="name" class="@error('name') is-invalid @enderror" placeholder="e.g. Rajesh Kumar" value="{{ old('name', $employee->name ?? '') }}">
                            @error('name')<div class="kl-error"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="kl-grid cols-4">
                        <div class="kl-field">
                            <label>Email <span class="req">*</span></label>
                            <input type="email" name="email" class="@error('email') is-invalid @enderror" placeholder="email@example.com" value="{{ old('email', $employee->email ?? '') }}">
                            @error('email')<div class="kl-error"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>@enderror
                        </div>
                        <div class="kl-field">
                            <label>Phone Number <span class="req">*</span></label>
                            <input type="text" name="phone" class="@error('phone') is-invalid @enderror" placeholder="10-digit mobile" value="{{ old('phone', $employee->phone ?? '') }}">
                            @error('phone')<div class="kl-error"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>@enderror
                        </div>
                        <div class="kl-field">
                            <label>Password {{ !$employee ? '*' : '' }}</label>
                            <div class="kl-pwd-wrap">
                                <input type="password" name="password" id="password" class="@error('password') is-invalid @enderror" placeholder="••••••••">
                                <button type="button" class="kl-pwd-toggle" id="togglePwd"><i class="fa-solid fa-eye-slash"></i></button>
                            </div>
                            @if($employee)<div class="kl-hint">Leave blank to keep current password</div>@endif
                            @error('password')<div class="kl-error"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>@enderror
                        </div>
                        <div class="kl-field">
                            <label>Shift Assignment</label>
                            <select name="shift_id" class="@error('shift_id') is-invalid @enderror">
                                <option value="">None</option>
                                @foreach($shifts as $shift)
                                <option value="{{ $shift->id }}" {{ old('shift_id', $employee->shift_id ?? '') == $shift->id ? 'selected' : '' }}>{{ $shift->shift_name }}</option>
                                @endforeach
                            </select>
                            @error('shift_id')<div class="kl-error"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>

                {{-- Section 2: Address Information --}}
                <div class="kl-form-section" style="margin-bottom: 0;">
                    <div class="kl-form-section-label">
                        <i class="fa-solid fa-location-dot"></i> Address Information
                    </div>


                    <div class="kl-field span-2">
                        <label>Address Line 1 <span class="req">*</span></label>
                        <input type="text" name="address_line1" class="@error('address_line1') is-invalid @enderror" placeholder="House / Flat / Street" value="{{ old('address_line1', $employee->address_line1 ?? '') }}">
                        @error('address_line1')<div class="kl-error"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>@enderror
                    </div>
                </div>

                {{-- Section 3: Profile Settings --}}
                <div class="kl-form-section" style="margin-bottom: 0; margin-top: 24px;">
                    <div class="kl-form-section-label">
                        <i class="fa-solid fa-image"></i> Profile Settings
                    </div>

                    <div class="kl-field span-2">
                        <label>Profile Image</label>
                        <input type="file" name="profile_image" class="form-control" accept="image/*">
                        <div class="kl-hint">Recommended size 200x200px. Upload to update avatar.</div>
                        @if($employee && $employee->profile_image)
                            <div style="margin-top: 10px;">
                                <img src="{{ asset($employee->profile_image) }}" style="width: 60px; height: 60px; border-radius: 50%; object-fit: cover; border: 2px solid #d1e8cc;">
                            </div>
                        @endif
                    </div>
                </div>
        </div>

        <div class="kl-form-footer">
            <div class="kl-form-footer-hint">
                After saving, the employee can log in with their email and password.
            </div>
            <div class="kl-form-footer-actions">
                <button type="submit" form="employeeForm" class="kl-btn-submit">
                    <i class="fa-solid fa-floppy-disk"></i>
                    {{ $employee ? 'Update Employee' : 'Save Employee' }}
                </button>
                    <a href="{{ url('employees') }}" class="kl-btn-cancel"><i class="fa-solid fa-xmark"></i> Cancel</a>
            </div>
        </div>
    </div>
    </form>

</div>

@endsection
@section('scripts')
<script>
    document.getElementById('togglePwd').addEventListener('click', function() {
        const pwd = document.getElementById('password');
        const icon = this.querySelector('i');
        if (pwd.type === 'password') {
            pwd.type = 'text';
            icon.className = 'fa-solid fa-eye';
        } else {
            pwd.type = 'password';
            icon.className = 'fa-solid fa-eye-slash';
        }
    });
</script>
@endsection


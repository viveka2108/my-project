@extends(request()->ajax() ? 'layout.ajax' : 'layout.app')

@section('title', 'Edit Profile')

@section('content')

<div class="kl-page" style="padding: 20px;">
    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="profile-edit-header">
            <div class="profile-edit-icon"><i class="fa-solid fa-user-pen"></i></div>
            <div>
                <h2 class="profile-edit-title">Edit Employee</h2>
                <p class="profile-edit-subtitle">Modify employee account and personal info</p>
            </div>
        </div>

        <div class="profile-edit-body">
            
            <div class="profile-section-title">
                <i class="fa-regular fa-id-card"></i> EMPLOYEE DETAILS
            </div>
            
            <div class="profile-form-grid">
                <div class="profile-form-group">
                    <label>ROLE <span>*</span></label>
                    <select disabled class="profile-input profile-disabled">
                        <option>{{ optional($employee->role)->name ?? 'Employee' }}</option>
                    </select>
                </div>
                <div class="profile-form-group">
                    <label>EMPLOYEE ID <span>*</span></label>
                    <input type="text" value="{{ $employee->emp_id }}" disabled class="profile-input profile-disabled">
                </div>
                <div class="profile-form-group">
                    <label>FULL NAME <span>*</span></label>
                    <input type="text" name="name" value="{{ old('name', $employee->name) }}" class="profile-input" required>
                    @error('name') <span class="text-danger" style="font-size:0.75rem;">{{ $message }}</span> @enderror
                </div>
                <div class="profile-form-group">
                    <label>EMAIL <span>*</span></label>
                    <input type="email" name="email" value="{{ old('email', $employee->email) }}" class="profile-input" required>
                    @error('email') <span class="text-danger" style="font-size:0.75rem;">{{ $message }}</span> @enderror
                </div>
                <div class="profile-form-group">
                    <label>PHONE NUMBER <span>*</span></label>
                    <input type="text" name="phone" value="{{ old('phone', $employee->phone) }}" class="profile-input" required>
                    @error('phone') <span class="text-danger" style="font-size:0.75rem;">{{ $message }}</span> @enderror
                </div>
                <div class="profile-form-group">
                    <label>PASSWORD</label>
                    <div class="password-wrapper">
                        <input type="password" name="password" placeholder="........" class="profile-input">
                        <i class="fa-regular fa-eye-slash pw-toggle"></i>
                    </div>
                    <span class="profile-input-help">Leave blank to keep current password</span>
                    @error('password') <span class="text-danger" style="font-size:0.75rem;">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="profile-section-divider"></div>

            <div class="profile-section-title">
                <i class="fa-solid fa-location-dot"></i> ADDRESS INFORMATION
            </div>

            <div class="profile-form-group">
                <label>ADDRESS LINE 1 <span>*</span></label>
                <input type="text" name="address_line1" value="{{ old('address_line1', $employee->address_line1) }}" class="profile-input" required>
                @error('address_line1') <span class="text-danger" style="font-size:0.75rem;">{{ $message }}</span> @enderror
            </div>

            <div class="profile-section-divider"></div>

            <div class="profile-section-title">
                <i class="fa-regular fa-image"></i> PROFILE SETTINGS
            </div>

            <div class="profile-form-group" style="max-width: 100%;">
                <label>PROFILE IMAGE</label>
                <div class="profile-file-input-wrapper">
                    <input type="file" name="profile_image" id="profile_image" class="profile-file-input" accept="image/*">
                    <label for="profile_image" class="profile-file-btn">Choose File</label>
                    <span class="profile-file-text" id="file_name_display">No file chosen</span>
                </div>
                <span class="profile-input-help">Recommended size 200x200px. Upload to update avatar.</span>
                
                @if($employee->profile_image)
                <div class="profile-current-img-preview">
                    <img src="{{ asset($employee->profile_image) }}" alt="Current Image">
                </div>
                @else
                <div class="profile-current-img-preview" style="background: #f2f7f3; display:flex; align-items:center; justify-content:center; color:#2F7A33;">
                    <i class="fa-solid fa-user"></i>
                </div>
                @endif
                @error('profile_image') <span class="text-danger" style="font-size:0.75rem;">{{ $message }}</span> @enderror
            </div>
            
        </div>

        <div class="profile-edit-footer">
            <div class="profile-footer-text">
                After saving, the employee can log in with their email and password.
            </div>
            <div class="profile-footer-actions">
                <a href="{{ route('profile.index') }}" class="profile-btn-cancel"><i class="fa-solid fa-xmark"></i> Cancel</a>
                <button type="submit" class="profile-btn-save"><i class="fa-solid fa-floppy-disk"></i> Update Employee</button>
            </div>
        </div>
    </form>
</div>

<script>
    document.getElementById('profile_image').addEventListener('change', function() {
        const fileName = this.files[0] ? this.files[0].name : 'No file chosen';
        document.getElementById('file_name_display').textContent = fileName;
    });
</script>

@endsection

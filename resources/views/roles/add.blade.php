@extends(request()->ajax() ? 'layout.ajax' : 'layout.app')
@section('title', ($role->id ? 'Edit' : 'Add') . ' Role - ' . env('WEBSITE_NAME'))
@section('content')
<style>
    .role-form-page {
        margin: 0 0 36px;
    }

    .role-form-card {
        background: #fff;
        border: 1px solid #d8ecd4;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 24px rgba(47, 97, 48, 0.07);
    }

    .role-form-head {
        background: var(--green);
        color: #fff;
        padding: 18px 24px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .role-form-icon {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.18);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .role-form-head h3 {
        margin: 0;
        color: #fff;
        font-size: 1.05rem;
        font-weight: 800;
    }

    .role-form-head p {
        margin: 4px 0 0;
        color: rgba(255, 255, 255, 0.78);
        font-size: 0.74rem;
        font-weight: 500;
    }

    .role-form-body {
        padding: 24px;
    }

    .role-field-grid {
        display: grid;
        grid-template-columns: minmax(220px, 1fr) minmax(180px, 260px);
        gap: 14px;
        margin-bottom: 22px;
        align-items: end;
    }

    .role-field label {
        display: block;
        margin-bottom: 6px;
        color: #3d5e3f;
        font-size: 0.7rem;
        font-weight: 800;
        letter-spacing: 0.07em;
        text-transform: uppercase;
    }

    .role-field .form-control,
    .role-field .form-select {
        width: 100%;
        height: 42px;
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
    }

    .role-field .form-control:focus,
    .role-field .form-select:focus {
        border-color: var(--green);
        box-shadow: 0 0 0 3px rgba(28, 122, 57, 0.12);
    }

    .role-permission-shell {
        overflow-x: auto;
        border: 1px solid #e1efdd;
        border-radius: 14px;
    }

    .role-permission-shell table {
        margin: 0;
        min-width: 850px;
    }

    .role-form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding: 16px 24px;
        border-top: 1px solid #e8f3e4;
        background: #f8faf7;
    }

    @media (max-width: 768px) {
        .role-form-page {
            margin: 0 0 28px;
        }

        .role-field-grid {
            grid-template-columns: 1fr;
        }

        .role-form-actions {
            flex-direction: column-reverse;
        }

        .role-form-actions .btn {
            width: 100%;
        }
    }

    .kl-page {
        padding: 24px;
    }
</style>
<div class="kl-page">
    <div class="role-form-page">
            <div class="role-form-card">
                <div class="role-form-head">
                    <div class="role-form-icon">
                        <i class="fa-solid {{ $role->id ? 'fa-user-shield' : 'fa-user-plus' }}"></i>
                    </div>
                    <div>
                        <h3>{{ $role->id ? 'Edit Role' : 'Add Role' }}</h3>
                        <p>{{ $role->id ? 'Update role details and permissions' : 'Create a new role and assign permissions' }}</p>
                    </div>
                </div>
                <div class="role-form-body">
                    <form method="POST" action="{{ $role->id ? url('roles/add/'.$role->id) : url('roles/add') }}" autocomplete="off">
                        @csrf
                        <div class="role-field-grid">
                            <div class="role-field">
                                <label for="name">Role Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" placeholder="Enter Role Name" value="{{ old('name', $role->name) }}">
                                    @error('name')<div class="text-danger mt-1">{{ $message }}</div>@enderror
                            </div>
                            <div class="role-field">
                                <label for="status">Status</label>
                                    <select name="status" id="status" class="form-select">
                                        <option value="Active" {{ old('status', $role->status ?? 'Active') === 'Active' ? 'selected' : '' }}>Active</option>
                                        <option value="Inactive" {{ old('status', $role->status ?? '') === 'Inactive' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                            </div>
                        </div>
                            <div>
                                <div class="table-fixed-header role-permission-shell">
                                    <table class="table table-bordered align-middle">
                                        <thead class="table-light">
                                            <tr>
                                                <th style="width: 12%;">Allow All</th>
                                                <th>Module</th>
                                                <th>Full</th>
                                                <th>View</th>
                                                <th>Own</th>
                                                <th>Add / Enter</th>
                                                <th>Approve / Authorize</th>
                                                <th>Edit</th>
                                                <th>Delete</th>
                                            </tr>
                                        </thead>
                                        <tbody> 
                                            @foreach ($permissions as $main => $submodules)
                                            @php
                                                $grouped = $submodules->groupBy('action');
                                                $availablePermissions = $submodules->pluck('name')->toArray();
                                                $checkedPermissions = array_intersect($availablePermissions, $rolePermissions ?? []);
                                                $allChecked = count($availablePermissions) > 0 && count($checkedPermissions) === count($availablePermissions);
                                                $moduleLabel = $moduleDefinitions[$main]['label'] ?? ucwords(str_replace(['-', '_'], ' ', $main));
                                            @endphp
                                            <tr>
                                                <td class="text-center">
                                                    <input type="checkbox" class="allow-all-sub" data-sub="{{ $main }}" {{ $allChecked ? 'checked' : '' }}>
                                                </td>
                                                <td class="ps-4">
                                                    <strong>{{ $moduleLabel }}</strong>
                                                </td>
                                                @foreach(['full', 'view', 'own'] as $action)
                                                    <td class="text-center">
                                                        @if(isset($grouped[$action]))
                                                            <input type="checkbox" class="permission" data-sub="{{ $main }}" name="permissions[]" value="{{ $action }} {{ $main }}" {{ in_array("$action $main", $rolePermissions ?? []) ? 'checked' : '' }}>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                @endforeach
                                                <td class="text-start">
                                                    @foreach(['create' => 'Add', 'enter' => 'Enter'] as $action => $label)
                                                        @if(isset($grouped[$action]))
                                                            <label class="form-check d-inline-flex align-items-center gap-1 me-2 mb-1">
                                                                <input type="checkbox" class="permission" data-sub="{{ $main }}" name="permissions[]" value="{{ $action }} {{ $main }}" {{ in_array("$action $main", $rolePermissions ?? []) ? 'checked' : '' }}>
                                                                <span class="small">{{ $label }}</span>
                                                            </label>
                                                        @endif
                                                    @endforeach
                                                    @if(!isset($grouped['create']) && !isset($grouped['enter']))
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                                <td class="text-start">
                                                    @foreach(['approve' => 'Approve', 'authorize' => 'Authorize'] as $action => $label)
                                                        @if(isset($grouped[$action]))
                                                            <label class="form-check d-inline-flex align-items-center gap-1 me-2 mb-1">
                                                                <input type="checkbox" class="permission" data-sub="{{ $main }}" name="permissions[]" value="{{ $action }} {{ $main }}" {{ in_array("$action $main", $rolePermissions ?? []) ? 'checked' : '' }}>
                                                                <span class="small">{{ $label }}</span>
                                                            </label>
                                                        @endif
                                                    @endforeach
                                                    @if(!isset($grouped['approve']) && !isset($grouped['authorize']))
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                                @foreach(['edit', 'delete'] as $action)
                                                    <td class="text-center">
                                                        @if(isset($grouped[$action]))
                                                            <input type="checkbox" class="permission" data-sub="{{ $main }}" name="permissions[]" value="{{ $action }} {{ $main }}" {{ in_array("$action $main", $rolePermissions ?? []) ? 'checked' : '' }}>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                @endforeach
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="role-form-actions">
                                <button type="submit" class="btn btn-primary">Submit</button>
                    <a href="{{ url('roles') }}" class="btn btn-secondary">Cancel</a>
                            </div>
                    </form>
                </div>
            </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.allow-all-sub').forEach(allowAll => {
            allowAll.addEventListener('change', function() {
                const sub = this.getAttribute('data-sub');
                const isChecked = this.checked;
                document.querySelectorAll(`.permission[data-sub="${sub}"]`).forEach(cb => {
                    cb.checked = isChecked;
                });
            });
        });
        document.querySelectorAll('.permission').forEach(perm => {
            perm.addEventListener('change', function() {
                const sub = this.getAttribute('data-sub');
                const all = document.querySelectorAll(`.permission[data-sub="${sub}"]`);
                const allChecked = Array.from(all).every(cb => cb.checked);
                const allowAll = document.querySelector(`.allow-all-sub[data-sub="${sub}"]`);
                if (allowAll) allowAll.checked = allChecked;
            });
        });
    });
</script>
@endsection


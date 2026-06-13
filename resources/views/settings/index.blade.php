@extends('layout.app')

@section('title', 'Company Settings | Austro Carbon ERP')
@section('eyebrow', 'Admin Configuration')

@section('content')
<style>
    .kl-panel {
        background: #fff;
        border: 1px solid #d8ecd4;
        border-radius: 14px;
        padding: 20px 22px;
    }

    .kl-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 16px;
    }

    .kl-title {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #0f2018;
        font-size: 0.92rem;
        font-weight: 900;
    }

    .kl-add-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: var(--green);
        color: #fff;
        border: none;
        border-radius: 10px;
        font-size: 0.8rem;
        font-weight: 700;
        padding: 11px 20px;
        cursor: pointer;
        transition: opacity 0.2s, transform 0.15s;
        text-decoration: none;
    }

    .kl-add-btn:hover {
        opacity: 0.88;
        transform: translateY(-1px);
    }

    .kl-table-wrap {
        overflow-x: auto;
        border: 1px solid #e0ead8;
        border-radius: 10px;
    }

    .kl-table {
        width: 100%;
        min-width: 820px;
        border-collapse: collapse;
        font-size: 0.78rem;
    }

    .kl-table th {
        padding: 10px 14px;
        background: var(--green);
        color: #fff;
        text-align: left;
        font-size: 0.62rem;
        font-weight: 900;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .kl-table td {
        padding: 10px 14px;
        border-bottom: 1px solid #f0f5ee;
        color: #1b2d20;
        font-weight: 650;
        white-space: nowrap;
        vertical-align: middle;
    }

    .kl-table tbody tr:nth-child(odd) td {
        background: #fdfefc;
    }

    .kl-table tbody tr:hover td {
        background: #ecf5e9;
    }

    .status-pill {
        display: inline-flex;
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 0.62rem;
        font-weight: 900;
    }

    .pill-ready {
        background: #dcfce7;
        color: #166534;
    }

    .pill-pend {
        background: #fef9c3;
        color: #854d0e;
    }

    .kl-tbl-btn {
        border: 0;
        border-radius: 8px;
        cursor: pointer;
        padding: 6px 10px;
        font-size: 0.72rem;
        font-weight: 900;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        text-decoration: none;
    }

    .kl-tbl-del {
        background: #fee2e2;
        color: #991b1b;
    }

    .kl-tbl-edit {
        background: #fef3c7;
        color: #d97706;
    }

    .kl-empty {
        text-align: center;
        color: #8aab80;
        padding: 28px;
    }

    .logo-img {
        max-width: 50px;
        max-height: 50px;
        border-radius: 4px;
        object-fit: contain;
        background: #f4f8f2;
        padding: 4px;
        border: 1px solid #d8ecd4;
    }
</style>

<div class="kl-page">
    <div class="kl-panel">
        <div class="kl-head">
            <div class="kl-title">
                <i class="fa-solid fa-cogs"></i> Company Settings
            </div>
            @if($settings->count() == 0)
            <a class="kl-add-btn" href="{{ route('settings.create') }}">
                <i class="fa-solid fa-plus"></i> Add Settings
            </a>
            @endif
        </div>

        <div class="kl-table-wrap">
            <table class="kl-table">
                <thead>
                    <tr>
                        <th style="width: 80px">Logo</th>
                        <th>Company Name</th>
                        <th>Address</th>
                        <th style="width: 100px">Status</th>
                        <th style="width: 140px; text-align: center;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($settings as $setting)
                    <tr>
                        <td>
                            @if($setting->logo_image)
                            <img src="{{ asset($setting->logo_image) }}" alt="Logo" class="logo-img">
                            @else
                            <div class="logo-img" style="display:flex;align-items:center;justify-content:center;color:#8aab80;"><i class="fa-solid fa-image"></i></div>
                            @endif
                        </td>
                        <td>{{ $setting->company_name }}</td>
                        <td>{{ $setting->address ?? '-' }}</td>
                        <td>
                            <span class="status-pill {{ $setting->status === 'Active' ? 'pill-ready' : 'pill-pend' }}">
                                {{ $setting->status }}
                            </span>
                        </td>
                        <td style="text-align: center;">
                            <a href="{{ route('settings.edit', $setting->id) }}" class="kl-tbl-btn kl-tbl-edit">
                                <i class="fa-solid fa-pen-to-square"></i> Edit
                            </a>
                            <form action="{{ route('settings.destroy', $setting->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Are you sure?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="kl-tbl-btn kl-tbl-del">
                                    <i class="fa-solid fa-trash-can"></i> Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

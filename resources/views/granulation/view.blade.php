@extends('layout.app')

@section('title', 'View Report ' . $report->lot_no . ' | Austro Carbon ERP')
@section('eyebrow', 'Austro Carbon Private Limited')
@section('header_title', 'Granulation Report')

@section('content')
<style>
    .kl-page {
        padding: 22px;
        min-height: calc(100vh - 80px);
        background: linear-gradient(180deg, #f4f8f4 0%, #eaf1ea 100%);
        display: flex;
        flex-direction: column;
        gap: 18px;
    }

    .kl-panel {
        background: #fff;
        border: 1px solid #bbf7d0;
        border-radius: 14px;
        padding: 24px;
        box-shadow: 0 4px 24px rgba(47, 97, 48, 0.07);
    }

    .kl-head {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        align-items: center;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .kl-title {
        font-weight: 900;
        color: #14532d;
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 1.1rem;
    }

    .kl-stripe {
        width: 3px;
        height: 20px;
        border-radius: 4px;
        background: var(--green);
    }

    .kl-btn {
        border: 0;
        border-radius: 10px;
        padding: 9px 16px;
        font-size: 0.78rem;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        cursor: pointer;
        transition: opacity 0.2s, transform 0.15s;
    }

    .kl-btn:hover {
        opacity: 0.88;
        transform: translateY(-1px);
    }

    .kl-btn.primary {
        background: var(--green);
        color: #fff;
    }

    .kl-btn.secondary {
        background: #f0fdf4;
        color: #15803d;
        border: 1px solid #bbf7d0;
    }

    .print-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-bottom: 20px;
    }

    <!-- HOD Approval Section -->
    @php
    $activeRole = strtolower(session('active_role') ?? '');
    $isHodOrAdmin = in_array($activeRole, ['super admin / md', 'super admin', 'hod']);
    @endphp
    @if($isHodOrAdmin)
    <div style="background: #fdfdfd; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; margin-bottom: 24px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
        
        <!-- Header -->
        <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 20px;">
            <div style="background: #14532d; color: #fff; border-radius: 8px; width: 44px; height: 44px; display: flex; align-items: center; justify-content: center; font-size: 1.3rem;">
                <i class="fa-solid fa-shield-halved"></i>
            </div>
            <div>
                <h4 style="margin: 0; font-size: 1.1rem; font-weight: 900; color: #14532d; letter-spacing: 0.02em;">HOD APPROVAL</h4>
                <p style="margin: 4px 0 0 0; font-size: 0.8rem; color: #64748b; font-weight: 500;">Please review all reports, verification summary and bag details before approving or rejecting this lot.</p>
            </div>
        </div>

        <!-- 3 Columns -->
        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px; margin-bottom: 16px;">
            
            <!-- Col 1: VERIFICATION OVERVIEW -->
            <div style="background: #fff; border: 1px solid #eef2f0; border-radius: 8px; padding: 16px;">
                <p style="margin: 0 0 16px 0; font-size: 0.7rem; font-weight: 800; color: #14532d; text-transform: uppercase; letter-spacing: 0.05em;"><i class="fa-regular fa-circle-check" style="color: #166534; margin-right: 4px;"></i> Verification Overview</p>
                <div style="font-size: 0.8rem; font-weight: 600; color: #475569; display: flex; flex-direction: column; gap: 14px;">
                    @php
                        $stats = $report->getBagVerificationStats();
                        $verified = $stats['verified'];
                        $total = $stats['total'];
                        $percent = $total > 0 ? ($verified / $total) * 100 : 0;
                    @endphp
                    <div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 6px;">
                            <span style="display: flex; align-items: center; gap: 8px;"><i class="fa-regular fa-circle-check" style="color: #166534;"></i> Verification Progress</span>
                            <span style="color: #166534; font-weight: 800;">{{ $verified }} / {{ $total }} Verified</span>
                        </div>
                        <div style="height: 3px; background: #e2e8f0; border-radius: 2px; overflow: hidden;">
                            <div style="height: 100%; background: #166534; width: {{ $percent }}%;"></div>
                        </div>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span style="display: flex; align-items: center; gap: 8px;"><i class="fa-regular fa-user" style="color: #166534;"></i> Verified By</span>
                        <span style="color: #0f172a; font-weight: 700;">{{ $report->supervisor ?? 'N/A' }} (Incharge)</span>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span style="display: flex; align-items: center; gap: 8px;"><i class="fa-regular fa-calendar" style="color: #166534;"></i> Verified Date</span>
                        <span style="color: #0f172a; font-weight: 700;">{{ $verified > 0 ? date('d.m.Y h:i A') : '-' }}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span style="display: flex; align-items: center; gap: 8px;"><i class="fa-solid fa-flask" style="color: #166534;"></i> Lab Report Status</span>
                        <span style="background: #ecfdf5; color: #059669; padding: 2px 8px; border-radius: 12px; font-size: 0.7rem; border: 1px solid #a7f3d0; font-weight: 700;">{{ $report->labReportAvailable() ? 'Available' : 'Pending' }}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span style="display: flex; align-items: center; gap: 8px;"><i class="fa-regular fa-file-lines" style="color: #166534;"></i> Raw Material Report</span>
                        <span style="background: #ecfdf5; color: #059669; padding: 2px 8px; border-radius: 12px; font-size: 0.7rem; border: 1px solid #a7f3d0; font-weight: 700;">Available</span>
                    </div>
                </div>
            </div>

            @php
                $bagCount = count(json_decode($report->bags_data, true) ?? []);
            @endphp
            <!-- Col 2: LOT SUMMARY -->
            <div style="background: #fff; border: 1px solid #eef2f0; border-radius: 8px; padding: 16px;">
                <p style="margin: 0 0 16px 0; font-size: 0.7rem; font-weight: 800; color: #14532d; text-transform: uppercase; letter-spacing: 0.05em;"><i class="fa-solid fa-box" style="color: #166534; margin-right: 4px;"></i> Lot Summary</p>
                <div style="font-size: 0.8rem; font-weight: 600; color: #475569; display: flex; flex-direction: column; gap: 14px;">
                    <div style="display: flex; justify-content: space-between; padding-bottom: 8px; border-bottom: 1px solid #f1f5f9;">
                        <span>Total Bags</span>
                        <span style="color: #0f172a; font-weight: 700;">{{ $bagCount }}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding-bottom: 8px; border-bottom: 1px solid #f1f5f9;">
                        <span>Total Weight</span>
                        <span style="color: #0f172a; font-weight: 700;">{{ number_format($report->total_weight_kg, 1) }} kg</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding-bottom: 8px; border-bottom: 1px solid #f1f5f9;">
                        <span>Average Bag Weight</span>
                        <span style="color: #0f172a; font-weight: 700;">{{ $bagCount > 0 ? number_format($report->total_weight_kg / $bagCount, 2) : 0 }} kg</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding-bottom: 8px; border-bottom: 1px solid #f1f5f9;">
                        <span>Shift</span>
                        <span style="color: #0f172a; font-weight: 700;">{{ $report->shift ?? 'A' }}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span>Lot Date</span>
                        <span style="color: #0f172a; font-weight: 700;">{{ $report->date ? \Carbon\Carbon::parse($report->date)->format('d.m.Y') : date('d.m.Y') }}</span>
                    </div>
                </div>
            </div>

            <!-- Col 3: HOD ACTION -->
            <div style="background: #fff; border: 1px solid #eef2f0; border-radius: 8px; padding: 16px;">
                <p style="margin: 0 0 4px 0; font-size: 0.7rem; font-weight: 800; color: #14532d; text-transform: uppercase; letter-spacing: 0.05em;"><i class="fa-solid fa-gavel" style="color: #166534; margin-right: 4px;"></i> HOD Action</p>
                <p style="margin: 0 0 16px 0; font-size: 0.75rem; color: #64748b;">Select your decision for this lot.</p>
                
                @if($report->status == 'approved' || $report->status == 'rejected')
                    <div style="padding: 12px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 0.8rem; color: #475569; font-weight: 600;">
                        Lot already {{ $report->status }}.
                    </div>
                @elseif($report->allBagsVerified() && $report->labReportAvailable())
                    <form action="{{ route('granulation.update-status', $report->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <label style="font-size: 0.75rem; color: #475569; font-weight: 600; display: block; margin-bottom: 6px;">Remarks (optional)</label>
                        <textarea name="hod_remarks" rows="2" style="width: 100%; border: 1px solid #cbd5e1; border-radius: 6px; padding: 8px; font-size: 0.8rem; margin-bottom: 12px; color: #334155; font-family: inherit;" placeholder="Enter your remarks here..."></textarea>
                        <div style="display: flex; gap: 10px;">
                            <button type="submit" name="status" value="approved" style="flex: 1; background: #0f3d1b; color: #fff; border: none; padding: 10px; border-radius: 6px; font-weight: 800; font-size: 0.8rem; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 6px;"><i class="fa-solid fa-check"></i> Approve Lot</button>
                            <button type="submit" name="status" value="rejected" style="flex: 1; background: #fff; color: #ef4444; border: 1px solid #fca5a5; padding: 10px; border-radius: 6px; font-weight: 800; font-size: 0.8rem; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 6px;"><i class="fa-solid fa-xmark"></i> Reject Lot</button>
                        </div>
                    </form>
                @else
                    <div style="padding: 12px; background: #fffbeb; border: 1px solid #fde68a; border-radius: 6px; font-size: 0.8rem; color: #d97706; font-weight: 600;">
                        <i class="fa-solid fa-circle-info"></i> Cannot approve until all bags are verified and lab report is available.
                    </div>
                @endif
            </div>
        </div>
        
        <!-- Status Bar -->
        @if($report->status == 'approved')
        <div style="background: #f0fdf4; padding: 12px 20px; border-radius: 6px; border: 1px solid #bbf7d0; font-size: 0.8rem; color: #166534; font-weight: 700; display: flex; justify-content: space-between;">
            <div><i class="fa-solid fa-check-circle"></i> Approved by {{ $report->hod_approved_by }} on {{ $report->hod_approved_at ? \Carbon\Carbon::parse($report->hod_approved_at)->format('d.M.Y h:i A') : '' }}</div>
            <div>Remarks: {{ $report->hod_remarks ?? 'None' }}</div>
        </div>
        @elseif($report->status == 'rejected')
        <div style="background: #fef2f2; padding: 12px 20px; border-radius: 6px; border: 1px solid #fecaca; font-size: 0.8rem; color: #991b1b; font-weight: 700; display: flex; justify-content: space-between;">
            <div><i class="fa-solid fa-xmark-circle"></i> Rejected by {{ $report->hod_approved_by }} on {{ $report->hod_approved_at ? \Carbon\Carbon::parse($report->hod_approved_at)->format('d.M.Y h:i A') : '' }}</div>
            <div>Remarks: {{ $report->hod_remarks ?? 'None' }}</div>
        </div>
        @else
        <div style="background: #f0fdf4; padding: 12px 16px; border: 1px solid #bbf7d0; border-radius: 6px; font-size: 0.8rem; color: #166534; font-weight: 600;">
            <i class="fa-solid fa-circle-info" style="margin-right: 6px;"></i> After approval, this lot will be marked as "Approved" and will be available for further process.
        </div>
        @endif
    </div>
    @else
        @if($report->status == 'approved')
            <div style="background: #f0fdf4; padding: 12px 20px; border-radius: 8px; border: 1px solid #bbf7d0; font-size: 0.9rem; color: #166534; font-weight: 700; margin-bottom: 24px; display: flex; align-items: center;">
                <i class="fa-solid fa-check-circle" style="margin-right: 8px; font-size: 1.1rem;"></i> Lot {{ $report->lot_no }} is approved by HOD ({{ $report->hod_approved_by ?? 'Name Not Set' }})
            </div>
        @elseif($report->status == 'rejected')
            <div style="background: #fef2f2; padding: 12px 20px; border-radius: 8px; border: 1px solid #fecaca; font-size: 0.9rem; color: #991b1b; font-weight: 700; margin-bottom: 24px; display: flex; align-items: center;">
                <i class="fa-solid fa-xmark-circle" style="margin-right: 8px; font-size: 1.1rem;"></i> Lot {{ $report->lot_no }} is rejected by HOD ({{ $report->hod_approved_by ?? 'Name Not Set' }})
            </div>
        @endif
    @endif

    .kl-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }

    .kl-grid-item {
        background: #f8faf7;
        border: 1px solid #e5f0e0;
        border-radius: 10px;
        padding: 12px 14px;
    }

    .kl-grid-label {
        font-size: 0.6rem;
        font-weight: 800;
        color: #9aba91;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        margin-bottom: 4px;
    }

    .kl-grid-value {
        font-size: 0.92rem;
        font-weight: 700;
        color: #0f2018;
    }

    .kl-table-title {
        text-align: center;
        font-weight: 900;
        background: var(--green);
        color: #fff;
        padding: 10px;
        border-radius: 8px 8px 0 0;
        font-size: 0.9rem;
        letter-spacing: 0.1em;
    }

    .kl-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.82rem;
    }

    .kl-table th,
    .kl-table td {
        border: 1px solid #2e8b4a;
        padding: 7px 10px;
        text-align: center;
    }

    .kl-table th {
        background: var(--green);
        color: #fff;
        text-transform: uppercase;
        font-size: 0.7rem;
        letter-spacing: 0.06em;
    }

    .kl-table tbody tr:nth-child(odd) {
        background: #f8faf7;
    }

    .kl-table tbody tr:hover {
        background: #ecf5e9;
    }

    .kl-table tfoot td {
        background: #e8f5e9;
        font-weight: 900;
        color: var(--green);
    }
</style>

<div class="kl-page">
    <div style="display:flex;gap:10px;">
        <a href="{{ route('granulation.index') }}" class="kl-btn secondary"><i class="fa-solid fa-arrow-left"></i> Back to List</a>
        <a href="{{ route('qc.raw-material-test.report', ['lot_no' => $report->lot_no]) }}" class="kl-btn secondary" style="color:#4338ca; border-color:#c7d2fe;"><i class="fa-solid fa-flask"></i> View Lab Report</a>
        <a href="{{ route('granulation.print', $report->id) }}" class="kl-btn primary" target="_blank"><i class="fa-solid fa-print"></i> Print Report</a>
    </div>

    <div class="kl-panel">
        <div class="kl-head">
            <div class="kl-title">
                <div class="kl-stripe"></div>
                <i class="fa-solid fa-flask" style="color:var(--green);"></i>
                Granulation Report — {{ $report->lot_no }}
            </div>
            <div style="font-size:0.7rem;color:#9aba91;font-weight:700;">
                Created {{ $report->created_at->format('d M Y, h:i A') }}
            </div>
        </div>

        <div class="kl-grid">
            <div class="kl-grid-item">
                <div class="kl-grid-label">Lot Number</div>
                <div class="kl-grid-value" style="color:var(--green);">{{ $report->lot_no }}</div>
            </div>
            <div class="kl-grid-item">
                <div class="kl-grid-label">Date</div>
                <div class="kl-grid-value">{{ $report->date->format('d M Y') }}</div>
            </div>
            <div class="kl-grid-item">
                <div class="kl-grid-label">Shift</div>
                <div class="kl-grid-value">{{ $report->shift }}</div>
            </div>
            <div class="kl-grid-item">
                <div class="kl-grid-label">Supervisor</div>
                <div class="kl-grid-value">{{ $report->supervisor ?? '—' }}</div>
            </div>
            <div class="kl-grid-item">
                <div class="kl-grid-label">Vehicle No</div>
                <div class="kl-grid-value">{{ $report->vehicle_no ?? '—' }}</div>
            </div>
            <div class="kl-grid-item">
                <div class="kl-grid-label">Total Bags / Weight</div>
                <div class="kl-grid-value">{{ $report->total_bags }} bags · {{ number_format($report->total_weight_kg, 1) }} kg</div>
            </div>
        </div>

        <div class="kl-table-title">GRANULATION OUTPUT</div>
        <table class="kl-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Date</th>
                    <th>Shift</th>
                    <th>Bag No</th>
                    <th>Bag Wt (kg)</th>
                    <th>Moisture Wt (kg)</th>
                    <th>Sample Bag No</th>
                    <th>Sample Time</th>
                    <th>QC Signature</th>
                    @if(Auth::user() && Auth::user()->hasRole('incharge'))
                        <th>Status</th>
                        <th>Action</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @if($report->bags_data)
                @foreach($report->bags_data as $idx => $bag)
                @php
                    $moistureWeight = isset($bag['moisture_weight']) && $bag['moisture_weight'] !== '' ? $bag['moisture_weight'] : '';
                    if ($moistureWeight === '') {
                        $rm = \App\Models\OwnMaterial::where('lot_no', $report->lot_no)->first() 
                           ?? \App\Models\DomesticSupplier::where('lot_no', $report->lot_no)->first() 
                           ?? \App\Models\InternationalSupplier::where('lot_no', $report->lot_no)->first();
                        
                        if ($rm && isset($rm->bag_weights)) {
                            $rmBags = is_array($rm->bag_weights) ? $rm->bag_weights : json_decode($rm->bag_weights, true) ?? [];
                            $isLegacy = count($rmBags) > 0 && !isset($rmBags[0]['shift_code']);
                            if ($isLegacy) {
                                foreach ($rmBags as $rmIdx => $rmBag) {
                                    $bagNo = is_array($rmBag) ? ($rmBag['bag_no'] ?? ($rmIdx + 1)) : ($rmIdx + 1);
                                    if ((string)$bagNo === (string)($bag['bag_no'] ?? '')) {
                                        if (is_array($rmBag) && isset($rmBag['moisture_weight']) && $rmBag['moisture_weight'] !== '') {
                                            $moistureWeight = $rmBag['moisture_weight'];
                                        }
                                    }
                                }
                            } else {
                                foreach ($rmBags as $shift) {
                                    if (isset($shift['bags']) && is_array($shift['bags'])) {
                                        foreach ($shift['bags'] as $rmBag) {
                                            if ((string)($rmBag['bag_no'] ?? '') === (string)($bag['bag_no'] ?? '')) {
                                                if (isset($rmBag['moisture_weight']) && $rmBag['moisture_weight'] !== '') {
                                                    $moistureWeight = $rmBag['moisture_weight'];
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }
                @endphp
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td>{{ $bag['date'] ?? $report->date->format('Y-m-d') }}</td>
                    <td>{{ $bag['shift'] ?? $report->shift }}</td>
                    <td style="font-weight:800;color:var(--green);">{{ $bag['bag_no'] ?? '—' }}</td>
                    <td style="font-weight:800;">{{ $bag['weight'] ?? 0 }}</td>
                    <td style="font-weight:900;color:#063f1d;">{{ $moistureWeight !== '' ? number_format((float) $moistureWeight, 2) : '—' }}</td>
                    <td>{{ $bag['sample_bag_no'] ?? '—' }}</td>
                    <td>{{ $bag['sample_time'] ?? '—' }}</td>
                    <td>{{ $bag['qc_signature'] ?? '—' }}</td>
                    @if(Auth::user() && Auth::user()->hasRole('incharge'))
                        @php
                            $bagStatus = $bag['status'] ?? 'Pending';
                        @endphp
                        <td id="bag-status-{{ $bag['bag_no'] }}">
                            @if(($bag['is_verified'] ?? false) || ($bag['status'] ?? '') == 'Verified')
                                <span class="kl-badge" style="background:#dcfce7;color:#15803d;padding:2px 6px;font-size:0.65rem;"><i class="fa-solid fa-check"></i> Verified</span>
                            @else
                                @if(Auth::user() && Auth::user()->hasRole('incharge'))
                                    <button class="kl-btn btn-verify-bag" data-bag-no="{{ $bag['bag_no'] }}" style="padding:2px 8px;font-size:0.65rem;background:#cbd5e1;color:#334155;"><i class="fa-solid fa-check"></i> Verify</button>
                                @else
                                    <span class="kl-badge" style="background:#fef3c7;color:#d97706;padding:2px 6px;font-size:0.65rem;">Pending</span>
                                @endif
                            @endif
                        </td>
                        <td>
                            @if($bagStatus !== 'Verified' && $report->status !== 'Authorized')
                                <button type="button" class="tbl-btn btn-verify-bag" data-bag-no="{{ $bag['bag_no'] }}" style="background:#0284c7;color:#fff;">Verify</button>
                            @endif
                        </td>
                    @endif
                </tr>
                @endforeach
                @endif
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="4" style="text-align:right;font-size:0.78rem;">TOTAL</td>
                    <td>{{ number_format($report->total_weight_kg, 1) }}</td>
                    @if(Auth::user() && Auth::user()->hasRole('incharge'))
                        <td colspan="6"></td>
                    @else
                        <td colspan="4"></td>
                    @endif
                </tr>
            </tfoot>
        </table>

        @if(Auth::user() && Auth::user()->hasRole('incharge') && $report->status !== 'Authorized')
            <div style="margin-top: 30px; border-top: 2px dashed #dcfce7; padding-top: 20px;">
                <div class="kl-title" style="margin-bottom: 16px;"><i class="fa-solid fa-list-check"></i> Verification Checklist</div>
                
                <div style="display:grid; grid-template-columns: repeat(2, 1fr); gap: 12px; margin-bottom: 24px; background: #f0fdf4; padding: 16px; border-radius: 8px;">
                    <label style="display:flex; align-items:center; gap: 8px; cursor: pointer; font-weight: 600; color:#14532d;">
                        <input type="checkbox" class="chk-verify" data-field="bag_numbers_verified" {{ $report->bag_numbers_verified ? 'checked' : '' }} style="width:16px;height:16px;"> Bag Numbers Verified
                    </label>
                    <label style="display:flex; align-items:center; gap: 8px; cursor: pointer; font-weight: 600; color:#14532d;">
                        <input type="checkbox" class="chk-verify" data-field="weight_entries_verified" {{ $report->weight_entries_verified ? 'checked' : '' }} style="width:16px;height:16px;"> Weight Entries Verified
                    </label>
                    <label style="display:flex; align-items:center; gap: 8px; cursor: pointer; font-weight: 600; color:#14532d;">
                        <input type="checkbox" class="chk-verify" data-field="shift_entries_verified" {{ $report->shift_entries_verified ? 'checked' : '' }} style="width:16px;height:16px;"> Shift Entries Verified
                    </label>
                    <label style="display:flex; align-items:center; gap: 8px; cursor: pointer; font-weight: 600; color:#14532d;">
                        <input type="checkbox" class="chk-verify" data-field="raw_material_report_verified" {{ $report->raw_material_report_verified ? 'checked' : '' }} style="width:16px;height:16px;"> Raw Material Report Verified
                    </label>
                    <label style="display:flex; align-items:center; gap: 8px; cursor: pointer; font-weight: 600; color:#14532d;">
                        <input type="checkbox" class="chk-verify" data-field="lab_report_verified" {{ $report->lab_report_verified ? 'checked' : '' }} style="width:16px;height:16px;"> Lab Report Verified
                    </label>
                    <label style="display:flex; align-items:center; gap: 8px; cursor: pointer; font-weight: 600; color:#14532d;">
                        <input type="checkbox" class="chk-verify" data-field="production_loss_verified" {{ $report->production_loss_verified ? 'checked' : '' }} style="width:16px;height:16px;"> Production Loss Verified
                    </label>
                    <label style="display:flex; align-items:center; gap: 8px; cursor: pointer; font-weight: 600; color:#14532d;">
                        <input type="checkbox" class="chk-verify" data-field="qc_results_verified" {{ $report->qc_results_verified ? 'checked' : '' }} style="width:16px;height:16px;"> QC Results Verified
                    </label>
                </div>

                <form action="{{ route('granulation.authorize', $report->id) }}" method="POST" id="form-authorize" style="background:#fff; border: 1px solid #e2e8f0; padding: 16px; border-radius: 8px;">
                    @csrf
                    <div style="margin-bottom: 12px;">
                        <label style="font-size:0.8rem;font-weight:700;color:#334155;display:block;margin-bottom:4px;">Incharge Remarks</label>
                        <textarea name="incharge_remarks" rows="3" style="width:100%; border:1px solid #cbd5e1; border-radius:6px; padding:8px; font-family:inherit; font-size:0.85rem;" placeholder="Add remarks before authorizing..."></textarea>
                    </div>
                    <div style="text-align:right;">
                        <button type="submit" id="btn-authorize" class="kl-btn primary" disabled style="opacity: 0.5; cursor: not-allowed; background: #16a34a; font-size: 0.9rem; padding: 12px 24px;">
                            <i class="fa-solid fa-stamp"></i> Authorize Lot
                        </button>
                    </div>
                </form>
            </div>
        @elseif($report->status === 'Authorized')
            <div style="margin-top: 30px; background: #f0fdf4; border: 1px solid #bbf7d0; padding: 20px; border-radius: 8px;">
                <div style="color: #15803d; font-weight: 900; font-size: 1.1rem; margin-bottom: 8px;"><i class="fa-solid fa-circle-check"></i> Lot Authorized</div>
                <div style="font-size: 0.85rem; color: #166534;">
                    <strong>Authorized By:</strong> {{ $report->authorized_by }}<br>
                    <strong>Authorized At:</strong> {{ $report->authorized_at ? \Carbon\Carbon::parse($report->authorized_at)->format('d M Y, h:i A') : '' }}<br>
                    @if($report->incharge_remarks)
                        <strong>Remarks:</strong> {{ $report->incharge_remarks }}
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    @if(Auth::user() && Auth::user()->hasRole('incharge') && $report->status !== 'Authorized')
        function checkAuthorizationState() {
            let allBagsVerified = true;
            // Check if there are any 'Verify' buttons still visible
            if ($('.btn-verify-bag').length > 0) {
                allBagsVerified = false;
            }

            let allCheckboxesTicked = true;
            $('.chk-verify').each(function() {
                if (!$(this).is(':checked')) {
                    allCheckboxesTicked = false;
                }
            });

            if (allBagsVerified && allCheckboxesTicked) {
                $('#btn-authorize').prop('disabled', false).css({'opacity': '1', 'cursor': 'pointer'});
            } else {
                $('#btn-authorize').prop('disabled', true).css({'opacity': '0.5', 'cursor': 'not-allowed'});
            }
        }

        // Initial check
        checkAuthorizationState();

        $('.btn-verify-bag').click(function() {
            let btn = $(this);
            let bagNo = btn.data('bag-no');
            
            btn.prop('disabled', true).text('...');
            
            $.ajax({
                url: '{{ route('granulation.verify-bag', $report->id) }}',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    bag_no: bagNo
                },
                success: function(res) {
                    if (res.success) {
                        $('#bag-status-' + bagNo).html('<span class="kl-badge" style="background:#dcfce7;color:#15803d;padding:2px 6px;font-size:0.65rem;"><i class="fa-solid fa-check"></i> Verified</span>');
                        btn.remove();
                        checkAuthorizationState();
                    }
                }
            });
        });

        $('.chk-verify').change(function() {
            let data = {
                _token: '{{ csrf_token() }}'
            };
            
            $('.chk-verify').each(function() {
                data[$(this).data('field')] = $(this).is(':checked') ? 1 : 0;
            });

            $.ajax({
                url: '{{ route('granulation.update-checklist', $report->id) }}',
                method: 'POST',
                data: data,
                success: function() {
                    checkAuthorizationState();
                }
            });
        });
    @endif
});
</script>

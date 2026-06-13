{{-- LOT HEADER --}}
<div class="view-section">
    <div class="view-section-title"><i class="fa-solid fa-circle-info" style="margin-right:5px;"></i>Lot Header</div>
    <div class="view-row"><span class="view-label">Lot Number</span><span class="view-value"><span class="lot-badge lot-asp">{{ $lot->lot_no }}</span></span></div>
    <div class="view-row"><span class="view-label">Date</span><span class="view-value">{{ \Carbon\Carbon::parse($lot->date)->format('d M Y') }}</span></div>
    <div class="view-row"><span class="view-label">Shift</span><span class="view-value">{{ $lot->shift }}</span></div>
    <div class="view-row"><span class="view-label">Vehicle No</span><span class="view-value">{{ $lot->vehicle_no ?? '—' }}</span></div>
    <div class="view-row"><span class="view-label">Supervisor</span><span class="view-value">{{ $lot->supervisor }}</span></div>
    <div class="view-row"><span class="view-label">Status</span><span class="view-value"><span class="status-badge {{ $lot->status === 'approved' ? 'status-approved' : 'status-pending' }}">{{ ucfirst($lot->status) }}</span></span></div>
</div>

{{-- SUPPLIER --}}
<div class="view-section">
    <div class="view-section-title"><i class="fa-solid fa-truck" style="margin-right:5px;"></i>Supplier Information</div>
    <div class="view-row"><span class="view-label">Supplier Name</span><span class="view-value">{{ $lot->supplier_name }}</span></div>
    <div class="view-row"><span class="view-label">Region</span><span class="view-value">{{ $lot->supplier_region }}</span></div>
    <div class="view-row"><span class="view-label">Invoice No</span><span class="view-value">{{ $lot->invoice_no ?? '—' }}</span></div>
    <div class="view-row"><span class="view-label">Invoice Date</span><span class="view-value">{{ $lot->invoice_date ? \Carbon\Carbon::parse($lot->invoice_date)->format('d M Y') : '—' }}</span></div>
    <div class="view-row"><span class="view-label">Purchase Rate</span><span class="view-value">{{ $lot->purchase_rate ? '₹' . number_format($lot->purchase_rate, 2) . '/kg' : '—' }}</span></div>
</div>

{{-- QC & WEIGHTS --}}
<div class="view-section">
    <div class="view-section-title"><i class="fa-solid fa-flask" style="margin-right:5px;"></i>QC &amp; Weight</div>
    <div class="view-row"><span class="view-label">Gross Weight</span><span class="view-value">{{ number_format($lot->raw_weight, 2) }} kg</span></div>
    <div class="view-row"><span class="view-label">Waste / Stone Loss</span><span class="view-value" style="color:#b74949;">{{ number_format($lot->waste_weight, 2) }} kg</span></div>
    <div class="view-row" style="border-top:1px solid #e5f0e0;padding-top:8px;margin-top:4px;">
        <span class="view-label">Net Usable Weight</span>
        <span class="view-value net-val" style="font-size:1rem;">{{ number_format($lot->net_weight, 2) }} kg</span>
    </div>
    <div class="view-row"><span class="view-label">Carry-forward</span><span class="view-value">{{ ($lot->carry_forward ?? 'no') === 'yes' ? 'Yes — ' . number_format($lot->carry_forward_kg ?? 0, 2) . ' kg' : 'No' }}</span></div>
    <div class="view-row"><span class="view-label">Carry-forward Reason</span><span class="view-value">{{ ($lot->carry_forward ?? 'no') === 'yes' ? ucwords(str_replace('_', ' ', $lot->carry_forward_reason ?? 'other')) : '—' }}</span></div>
    <div class="view-row"><span class="view-label">Available for Kiln</span><span class="view-value net-val">{{ number_format(($lot->available_for_kiln ?? 0) > 0 ? $lot->available_for_kiln : ($lot->bag_total_kg ?? $lot->net_weight), 2) }} kg</span></div>
    @if($lot->qc_notes)
    <div style="margin-top:10px;font-size:0.72rem;color:#4a7c52;background:#f0f8ed;padding:8px 10px;border-radius:8px;border:1px solid #d0e8c9;">
        <strong>QC Notes:</strong> {{ $lot->qc_notes }}
    </div>
    @endif
</div>

{{-- QR CODE --}}
@if($lot->qr_code)
<div class="view-section" style="text-align:center;">
    <div class="view-section-title"><i class="fa-solid fa-qrcode" style="margin-right:5px;"></i>QR Code</div>
    <div class="qr-box">{!! $lot->qr_code !!}</div>
    <div style="font-size:0.65rem;color:#9aba91;margin-top:8px;font-weight:700;">Scan to open lot record</div>
</div>
@endif

{{-- BAG WEIGHTS --}}
@if($lot->bag_weights && count($lot->bag_weights))
<div class="view-section view-wide">
    <div class="view-section-title"><i class="fa-solid fa-tag" style="margin-right:5px;"></i>Granulation Bag Weights — {{ $lot->total_bags }} bags · Total {{ number_format($lot->bag_total_kg, 2) }} kg</div>
    <div class="view-bags-grid">
        @foreach($lot->bag_weights as $idx => $bag)
        <span class="view-bag-chip">Bag {{ is_array($bag) ? $bag['bag_no'] : ($idx + 1) }}: {{ number_format(is_array($bag) ? $bag['weight'] : $bag, 2) }} kg</span>
        @endforeach
    </div>
</div>
@endif

</div>
</div>

@if(strtolower(session('active_role')) === 'incharge')
<div style="background:#fff; border:1px solid #e0ede2; border-radius:10px; padding:20px; margin: 24px 0; box-shadow:0 2px 10px rgba(0,0,0,0.03);">
    <h3 style="margin:0 0 16px 0; font-size:1.1rem; color:#0b5e2b;"><i class="fa-solid fa-clipboard-check"></i> Incharge Verification & Authorization</h3>

    @if($lot->auth_status == 'Authorized')
    <div style="padding:12px; background:#dcfce7; color:#166534; border-radius:6px; font-weight:700;">
        <i class="fa-solid fa-check-circle"></i> This lot has been successfully authorized by Incharge.
    </div>
    @else
    <form action="{{ route('grn.domestic.update-checklist', $lot->id) }}" method="POST" style="margin-bottom: 20px;">
        @csrf
        @method('PATCH')
        <div class="print-actions" style="display: flex; justify-content: flex-end; gap: 10px; margin-bottom: 20px;"></div>
        <div style="display:flex; gap:20px; flex-wrap:wrap; margin-bottom:16px;">
            <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
                <input type="checkbox" name="checklist_bags_verified" value="1" {{ $lot->checklist_bags_verified ? 'checked' : '' }} onchange="this.form.submit()">
                <span style="font-weight:600; color:#334155;">Bag Numbers & Weights Verified</span>
            </label>
            <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
                <input type="checkbox" name="checklist_qc_verified" value="1" {{ $lot->checklist_qc_verified ? 'checked' : '' }} onchange="this.form.submit()">
                <span style="font-weight:600; color:#334155;">QC Lab Report Verified</span>
            </label>
            <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
                <input type="checkbox" name="checklist_shifts_verified" value="1" {{ $lot->checklist_shifts_verified ? 'checked' : '' }} onchange="this.form.submit()">
                <span style="font-weight:600; color:#334155;">Shift Entries Verified</span>
            </label>
        </div>
    </form>

    <div style="border-top:1px solid #e2e8f0; padding-top:16px;">
        <form action="{{ route('grn.domestic.authorize', $lot->id) }}" method="POST">
            @csrf
            @method('PATCH')
            <button type="submit" class="grn-submit-btn" {{ $lot->auth_status != 'Ready For Authorization' ? 'disabled' : '' }} style="{{ $lot->auth_status != 'Ready For Authorization' ? 'opacity:0.6; cursor:not-allowed;' : 'background:#16a34a; color:#fff; border:none;' }}">
                <i class="fa-solid fa-lock"></i> Authorize Lot
            </button>
            @if($lot->auth_status != 'Ready For Authorization')
            <span style="font-size:0.8rem; color:#dc2626; margin-left:12px; font-weight:600;"><i class="fa-solid fa-circle-info"></i> Please complete the verification checklist to enable authorization.</span>
            @else
            <span style="font-size:0.8rem; color:#16a34a; margin-left:12px; font-weight:600;"><i class="fa-solid fa-check"></i> Ready to Authorize.</span>
            @endif
        </form>
    </div>
    @endif
</div>
@endif

{{-- FOOTER --}}
<div class="grn-footer">
    <div class="grn-footer-left">
        <i class="fa-solid fa-circle-dot" style="color:#1d4ed8;font-size:0.55rem;"></i>
        Raw Material Handling — Stage 1 <span>/ {{ $lot->lot_no }}</span>
    </div>
    <div class="grn-footer-right">Austro Carbon Private Limited · ERP v1.0</div>
</div>

@endsection
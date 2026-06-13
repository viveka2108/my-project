@extends('layout.app')

@section('title', 'Process Flow')
@section('header_title', 'Project Flow & Documentation')

@section('content')
<section class="hero-card">
    <div class="hero-head">
        <div class="hero-copy">
            <h2>Full project flow based on the uploaded Austro Carbon ERP document</h2>
            <p>
                This page turns the document into a website-ready blueprint: roles, modules, process stages, tables to replace manual entries,
                and the exact sequence from coconut shell receipt to customer dispatch.
            </p>
        </div>
        <div class="badge"><i class="fa-solid fa-book-open"></i> Documentation to UI</div>
    </div>
</section>

<section class="content-card" style="margin-top: 24px;">
    <div class="section-head">
        <div>
            <h3>Production Workflow</h3>
            <p>Mapped directly from the plant floor process you described.</p>
        </div>
    </div>
    <div class="flow-grid">
        @foreach($workflow as $item)
            <div class="flow-step">
                <div class="step-no">{{ $item['step'] }}</div>
                <h4>{{ $item['title'] }}</h4>
                <p class="helper-text" style="margin-top: 8px;">{{ $item['detail'] }}</p>
            </div>
        @endforeach
    </div>
</section>

<section class="split-grid">
    <div class="table-card">
        <div class="section-head">
            <div>
                <h3>User Roles</h3>
                <p>Styled to match the green table format from your uploaded reference image.</p>
            </div>
        </div>
        <div class="table-shell">
            <table id="workflowTable">
                <thead>
                    <tr>
                        <th>Role</th>
                        <th>Responsibilities</th>
                        <th>Key Modules</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($roles as $row)
                        <tr>
                            <td><strong>{{ $row['role'] }}</strong></td>
                            <td>{{ $row['responsibilities'] }}</td>
                            <td>{{ $row['modules'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="table-card">
        <div class="section-head">
            <div>
                <h3>Module Architecture</h3>
                <p>Menus and modules created for the ERP website.</p>
            </div>
        </div>
        <div class="mini-list">
            @foreach($modules as $module)
                <div class="mini-item">
                    <div>
                        <strong>{{ $module['name'] }}</strong>
                        <span class="helper-text">{{ $module['description'] }}</span>
                    </div>
                    <div class="badge">{{ $module['menu'] }}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="cards-grid" style="margin-top: 24px;">
    <div class="table-card">
        <h3>GRN Logic</h3>
        <p class="helper-text" style="margin-top: 10px;">Bag-wise table entry, auto lot number, supplier and vehicle mapping, carry-forward balance, approval status.</p>
    </div>
    <div class="table-card">
        <h3>Kiln & Lab Logic</h3>
        <p class="helper-text" style="margin-top: 10px;">Shift-wise process parameters, feed and discharge details, MBD, CTC, moisture, ash and chemist approval.</p>
    </div>
    <div class="table-card">
        <h3>Sales & Dispatch Logic</h3>
        <p class="helper-text" style="margin-top: 10px;">Grade assignment, barcode generation, stock reservation, container planning, CoA and packing list readiness.</p>
    </div>
</section>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    $('#workflowTable').DataTable({
        responsive: true,
        paging: true,
        autoWidth: false,
        searching: true,
        ordering: true,
        info: true,
        lengthChange: true,
        dom: '<"kl-dt-top"lf>rt<"kl-dt-bottom"ip>',
    });
});
</script>
@endsection

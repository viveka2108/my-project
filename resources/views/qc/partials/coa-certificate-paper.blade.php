@php
    $bags = array_values($entry['bag_results'] ?? []);
    $phRowspans = [];
    $lastPh = null;
    $startIndex = 0;
    $count = 0;

    foreach ($bags as $index => $bag) {
        $currentPh = $bag['ph'] ?? null;
        if ($index === 0) {
            $lastPh = $currentPh;
            $startIndex = 0;
            $count = 1;
            continue;
        }

        if ((string) $currentPh === (string) $lastPh) {
            $count++;
            continue;
        }

        $phRowspans[$startIndex] = $count;
        $lastPh = $currentPh;
        $startIndex = $index;
        $count = 1;
    }

    if (count($bags) > 0) {
        $phRowspans[$startIndex] = $count;
    }
@endphp

<div class="coa-paper">
    <div class="coa-header">
        <div class="coa-logo-wrap">
            <img class="coa-logo" src="{{ $companyProfile['logo'] }}" alt="Company Logo">
            <div class="coa-logo-word">AUSBON</div>
        </div>
        <div class="coa-brand">
            <div class="coa-brand-line"></div>
            <h2 class="coa-brand-name">AUSTRO CARBON PRIVATE LIMITED</h2>
            <div class="coa-brand-sub">A Manufacturer And Exporter Of Coconut Activated Carbon</div>
        </div>
    </div>

    <div class="coa-cert-title">Certificate Of Analysis</div>

    <table class="coa-meta">
        <tbody>
            <tr><td class="label">Product Name</td><td class="colon">:</td><td class="value">{{ $entry['product_name'] }}</td></tr>
            <tr><td class="label">Product Description</td><td class="colon">:</td><td class="value">{{ $entry['product_description'] }}</td></tr>
            <tr><td class="label">Mesh Size</td><td class="colon">:</td><td class="value">{{ $entry['mesh_size'] }}</td></tr>
            <tr><td class="label">Method</td><td class="colon">:</td><td class="value">{{ $entry['method'] }}</td></tr>
            <tr><td style="white-space: nowrap;" class="label">Lot No</td><td class="colon">:</td><td class="value">{{ $entry['lot_no'] }}</td></tr>
            <tr><td class="label">Analysis Date</td><td class="colon">:</td><td class="value">{{ \Carbon\Carbon::parse($entry['analysis_date'])->format('d.m.Y') }}</td></tr>
            <tr><td class="label">Analysed By</td><td class="colon">:</td><td class="value">{{ rtrim($entry['analysed_by'], '.') }}.</td></tr>
        </tbody>
    </table>

    <table class="coa-result-table">
        <thead>
            <tr>
                <th class="bag-col">Bag No</th>
                <th>&gt; 10<br>(%)</th>
                <th>10X20<br>(%)</th>
                <th>&lt; 20<br>(%)</th>
                <th>Moisture<br>(%)</th>
                <th>AD<br>(g/L)</th>
                <th>IODINE<br>(mg/g)</th>
                <th>ASH<br>(%)</th>
                <th class="ph-col">pH</th>
            </tr>
            <tr>
                <th>Test Method</th>
                <th>{{ $entry['spec_plus_10'] }}</th>
                <th>{{ $entry['method'] }}<br>D2862</th>
                <th>{{ $entry['spec_minus_20'] }}</th>
                <th>{{ $entry['method'] }}<br>D2867</th>
                <th>{{ $entry['method'] }}<br>D2854</th>
                <th>{{ $entry['method'] }}<br>D4607</th>
                <th>{{ $entry['method'] }}<br>D2866</th>
                <th>{{ $entry['method'] }}<br>D3838</th>
            </tr>
        </thead>
        <tbody>
            @forelse($bags as $index => $bag)
                <tr>
                    <td>{{ $bag['bag_no'] }}</td>
                    <td>{{ number_format((float) $bag['gt10_pct'], 2) }}</td>
                    <td>{{ number_format((float) $bag['mesh_10x20_pct'], 2) }}</td>
                    <td>{{ number_format((float) $bag['lt20_pct'], 2) }}</td>
                    <td>{{ number_format((float) $bag['moisture_pct'], 2) }}</td>
                    <td>{{ number_format((float) $bag['ad_gl'], 0) }}</td>
                    <td>{{ number_format((float) $bag['iodine_mg'], 0) }}</td>
                    <td>{{ number_format((float) $bag['ash_pct'], 2) }}</td>
                    @if(isset($phRowspans[$index]))
                        <td rowspan="{{ $phRowspans[$index] }}">{{ number_format((float) $bag['ph'], 2) }}</td>
                    @endif
                </tr>
            @empty
                <tr><td colspan="9" class="coa-empty">No bag rows available for this COA.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="coa-signs">
        <div class="coa-sign"><div class="coa-sign-label">Analysed By,</div></div>
        <div class="coa-sign"><div class="coa-sign-label">Authorised</div></div>
    </div>

    <div class="coa-footer">
        <div class="coa-footer-line">Austro Carbon Private Limited, No.4/126, Nattathi to Meenakshipatty Road, Nattathi P.O,</div>
        <div class="coa-footer-line">Kattalangulam Village, Sawyerpuram, Thoothukudi - 628 751.</div>
        <div class="coa-footer-line">Visit us: <a href="#">{{ $companyProfile['website'] }}</a>, E-mail: md@austrocarbon.net, imd@austrocarbon.net.</div>
        <div class="coa-footer-line">{{ $companyProfile['contact_details'] }}</div>
    </div>
</div>

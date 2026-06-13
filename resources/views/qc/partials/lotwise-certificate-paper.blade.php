<div class="lotwise-header">
    <div>
        <img class="lotwise-logo" src="{{ $companyProfile['logo'] }}" alt="Company Logo">
    </div>
    <div class="lotwise-brand">
        <div class="lotwise-brand-top">AUSBON</div>
        <h2 class="lotwise-brand-name">{{ $companyProfile['name'] }}</h2>
        <div class="lotwise-brand-sub">A Manufacturer And Exporter Of Coconut Activated Carbon</div>
    </div>
</div>

<div class="lotwise-info">
    <strong>Lot No: {{ $entry['lot_no'] }}</strong>
    <strong>Quantity: {{ $entry['quantity_mt'] }}MT</strong>
</div>
<div class="lotwise-container">Container Number: {{ $entry['container_number'] }}</div>

@php
    $rows = [
        ['main' => 'Particle Size Distribution', 'sub' => '+10', 'spec' => $entry['spec_plus_10'], 'unit' => '%', 'result' => number_format((float) $entry['result_plus_10'], 2)],
        ['main' => 'Particle Size Distribution', 'sub' => '10X20', 'spec' => $entry['spec_10x20'], 'unit' => '%', 'result' => number_format((float) $entry['result_10x20'], 2)],
        ['main' => 'Particle Size Distribution', 'sub' => '-20', 'spec' => $entry['spec_minus_20'], 'unit' => '%', 'result' => number_format((float) $entry['result_minus_20'], 2)],
        ['main' => 'Moisture', 'sub' => '', 'spec' => $entry['spec_moisture'], 'unit' => '%', 'result' => number_format((float) $entry['result_moisture'], 2)],
        ['main' => 'Apparent Density', 'sub' => '', 'spec' => $entry['spec_ad'], 'unit' => 'g/L', 'result' => number_format((float) $entry['result_ad'], 0)],
        ['main' => 'Iodine Number', 'sub' => '', 'spec' => $entry['spec_iodine'], 'unit' => 'mg/g', 'result' => number_format((float) $entry['result_iodine'], 0)],
        ['main' => 'Ash', 'sub' => '', 'spec' => $entry['spec_ash'], 'unit' => '%', 'result' => number_format((float) $entry['result_ash'], 2)],
        ['main' => 'pH', 'sub' => '', 'spec' => $entry['spec_ph'], 'unit' => '', 'result' => number_format((float) $entry['result_ph'], 2)],
    ];
@endphp

<table class="lotwise-table">
    <thead>
        <tr>
            <th colspan="2">Parameters</th>
            <th>Specification</th>
            <th>Unit</th>
            <th>Result</th>
        </tr>
    </thead>
    <tbody>
        @foreach($rows as $index => $row)
            <tr>
                @if($index === 0)
                    <td class="param-main" rowspan="3">Particle Size<br>Distribution</td>
                @elseif($index > 2)
                    <td class="param-main" colspan="2">{{ strtoupper($row['main']) }}</td>
                @endif

                @if($index < 3)
                    <td class="param-sub">{{ $row['sub'] }}</td>
                @endif

                <td>{{ $row['spec'] }}</td>
                <td>{{ $row['unit'] }}</td>
                <td class="result">{{ $row['result'] }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<div class="lotwise-signs">
    <div class="lotwise-sign">
        <div class="lotwise-sign-label">Analysed By,</div>
        <div class="lotwise-sign-name">{{ $entry['analysed_by'] }}</div>
    </div>
    <div class="lotwise-sign">
        <div class="lotwise-sign-label" style="text-align:center;">Authorised</div>
        <div class="lotwise-sign-name">{{ $entry['authorised_by'] }}</div>
    </div>
</div>

<div class="lotwise-footer">
    <div>Austro Carbon Private Limited, No.4/126, Nattathi to Meenakshipatty Road, Nattathi P.O,</div>
    <div>Kattalangulam Village, Sawyerpuram, Thoothukudi - 628 751.</div>
    <div>Visit us: https://url.com, E-mail: md@austrocarbon.net, imd@austrocarbon.net.</div>
    <div>dfkmdsnfk</div>
</div>

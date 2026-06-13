@extends('layout.app')

@section('title', 'Print QC Certificates')

@section('content')


@php
    $entry = $coaRows->firstWhere('id', $focusId) ?? $coaRows->first();
    $lotwiseEntry = $entry ? $lotwiseRows->firstWhere('lot_no', $entry['lot_no']) : null;
@endphp

<div class="print-page">
    <div class="print-toolbar">
        <a class="print-btn" href="{{ route('qc.index', ['tab' => 'coa']) }}">Back To COA</a>
        <a class="print-btn" href="#" onclick="window.print(); return false;">Print</a>
    </div>
    <div class="print-stack">
        @if($entry)
            @include('qc.partials.coa-certificate-paper', ['entry' => $entry, 'companyProfile' => $companyProfile])

            @if($lotwiseEntry)
                <div class="lotwise-paper lotwise-page-break">
                    @include('qc.partials.lotwise-certificate-paper', ['entry' => $lotwiseEntry, 'companyProfile' => $companyProfile])
                </div>
            @else
                <div class="lotwise-paper lotwise-page-break">
                    <div class="coa-empty">No lotwise lab test certificate found for lot {{ $entry['lot_no'] }}.</div>
                </div>
            @endif
        @else
            <div class="coa-paper">
                <div class="coa-empty">No certificate of analysis entry found.</div>
            </div>
        @endif
    </div>
</div>
@endsection

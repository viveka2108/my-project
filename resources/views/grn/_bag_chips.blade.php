@php
    $bags = $lot->bag_weights ?? [];
    $tagTitle = $tagTitle ?? 'Granulation Bag Tag';
    $date = \Carbon\Carbon::parse($lot->date)->format('Y-m-d');
@endphp

@if($bags && count($bags))
    <div class="bag-details-cell">
        @foreach($bags as $idx => $bag)
            @php
                $rawBagNo = is_array($bag) ? ($bag['bag_no'] ?? $idx + 1) : $idx + 1;
                $rawBagWt = is_array($bag) ? ($bag['weight'] ?? 0) : $bag;
                $bagNo = (string) $rawBagNo;
                $bagWt = rtrim(rtrim(number_format((float) $rawBagWt, 2, '.', ''), '0'), '.');
            @endphp
            <span class="bag-chip">
                <span>{{ $bagNo }}: {{ $bagWt }}kg</span>
                <button
                    type="button"
                    class="bag-qr-btn"
                    title="View QR bag tag"
                    aria-label="View QR bag tag for {{ $bagNo }}"
                    onclick="showBagTag({
                        date: @js($date),
                        lotNo: @js($lot->lot_no),
                        bagNo: @js($bagNo),
                        bagWt: @js($bagWt),
                        title: @js($tagTitle)
                    })">
                    <i class="fa-solid fa-qrcode"></i>
                </button>
            </span>
        @endforeach
    </div>
@else
    <span class="empty-bag-cell">-</span>
@endif

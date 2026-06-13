@extends('layout.app')

@section('title', 'Master Menu | Austro Carbon ERP')
@section('eyebrow', 'Austro Carbon Private Limited')
@section('header_title', 'Master Menu Configuration')

@section('content')
<section class="cards-grid">
    @foreach($masters as $master)
        <article class="content-card" style="padding: 0; overflow: hidden;">
            <div style="display: flex; align-items: center; gap: 14px; padding: 20px 22px; background: linear-gradient(135deg, {{ $master['color'] }}, #f9fbf7); border-bottom: 1px solid var(--line);">
                <div style="width: 46px; height: 46px; border-radius: 14px; display: inline-flex; align-items: center; justify-content: center; background: {{ $master['color'] }}; color: {{ $master['icolor'] }};">
                    <i class="fa-solid {{ $master['icon'] }}"></i>
                </div>
                <div style="flex: 1;">
                    <h3 style="font-size: 1.05rem;">{{ $master['name'] }}</h3>
                    <div class="eyebrow" style="margin-top: 4px;">{{ $master['tag'] }}</div>
                </div>
                <div class="status-ready">{{ $master['count'] }} records</div>
            </div>
            <div style="padding: 18px 22px 22px;">
                <div class="nav-label" style="margin: 0 0 10px 0;">Primary Fields</div>
                <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                    @foreach($master['fields'] as $field)
                        <span class="status-ready" style="font-weight: 700;">{{ $field }}</span>
                    @endforeach
                </div>
                <a href="{{ route('masters.view', $master['key']) }}" class="btn" style="margin-top: 18px;">
                    <i class="fa-solid fa-gear"></i> Configure
                </a>
            </div>
        </article>
    @endforeach
</section>
@endsection

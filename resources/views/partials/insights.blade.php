<style>
.insight-list{display:flex;flex-direction:column;gap:10px}
.insight{display:flex;gap:12px;align-items:center;padding:12px 16px;border-radius:12px;font-size:14px;border:1px solid var(--card-border);border-left-width:4px;background:var(--table-hover);transition:.2s}
.insight:hover{transform:translateX(4px)}
.insight-danger{border-left-color:#ef4444}.insight-warning{border-left-color:#f59e0b}.insight-info{border-left-color:#3b82f6}
.mini-bar{height:8px;background:var(--progress-bg);border-radius:10px;overflow:hidden;margin-top:8px}
.mini-bar>i{display:block;height:100%;border-radius:10px}
</style>

<div class="grid-2">
    <div class="panel">
        <div class="panel-title"><span class="dot dot-blue"></span> 🧠 Smart Insights</div>
        <div class="insight-list" style="margin-top:14px">
            @forelse ($insights as $i)
                <a href="{{ $i['url'] }}" class="insight insight-{{ $i['type'] }}">
                    <span>{{ ['danger' => '🚨', 'warning' => '⚠️', 'info' => '💡'][$i['type']] }}</span>
                    <span>{{ $i['text'] }}</span>
                </a>
            @empty
                <p class="empty-msg">✅ Everything looks good. No action needed.</p>
            @endforelse
        </div>
    </div>

    <div class="panel">
        <div class="panel-title"><span class="dot dot-green"></span> 💰 Maintenance Budget ({{ now()->format('F') }})</div>

        @if ($budget['monthly'] > 0)
            @php
                $pct = $budget['percentMonth'] ?? 0;
                $color = $pct >= 100 ? '#ef4444' : ($pct >= 80 ? '#f59e0b' : '#10b981');
            @endphp

            <div style="display:flex;justify-content:space-between;margin-top:14px;font-size:14px">
                <span>Spent: <b>৳ {{ number_format($budget['spentMonth'], 0) }}</b></span>
                <span>Budget: <b>৳ {{ number_format($budget['monthly'], 0) }}</b></span>
            </div>

            <div class="mini-bar"><i @style(['width: ' . min(100, $pct) . '%', 'background: ' . $color])></i></div>

            <p style="margin-top:12px;font-size:20px;font-weight:700">
                ৳ {{ number_format($budget['remainingMonth'], 0) }}
                <span style="font-size:13px;font-weight:400;color:var(--text-muted)">remaining ({{ $pct }}% used)</span>
            </p>

            <a href="{{ route('budget.index') }}" class="btn btn-outline" style="margin-top:14px;padding:7px 14px;font-size:13px">Open Budget →</a>
        @else
            <p class="empty-msg">No budget set for {{ $budget['year'] }}.</p>
            <a href="{{ route('budget.index') }}" class="btn btn-outline" style="padding:7px 14px;font-size:13px">Set Budget →</a>
        @endif
    </div>
</div>
@extends('layouts.nav')
@section('title','Rapports & Statistiques')
@section('page-title','Rapports & Statistiques')

@push('styles')
<style>
    .year-filter{background:#fff;border:1px solid var(--bordure);border-radius:12px;padding:0.9rem 1.2rem;
        display:flex;align-items:center;gap:12px;margin-bottom:1.4rem;}
    .year-filter label{font-size:0.72rem;font-weight:600;color:var(--muted);text-transform:uppercase;letter-spacing:0.06em;}
    .year-filter select{height:36px;border:1.5px solid var(--bordure);border-radius:8px;padding:0 12px;
        font-size:0.87rem;font-family:'Source Sans 3',sans-serif;background:var(--creme);outline:none;color:var(--texte);}
    .year-filter select:focus{border-color:var(--vert);}
    .btn{height:36px;padding:0 16px;border-radius:8px;font-size:0.82rem;font-weight:600;
        font-family:'Source Sans 3',sans-serif;cursor:pointer;border:none;display:inline-flex;align-items:center;gap:6px;}
    .btn-primary{background:var(--vert);color:#fff;} .btn-primary:hover{background:var(--vert-hover);}

    .stats-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:1.4rem;}
    .stat-card{background:#fff;border:1px solid var(--bordure);border-radius:12px;padding:1.1rem 1.3rem;position:relative;overflow:hidden;}
    .stat-card::before{content:'';position:absolute;top:0;left:0;width:4px;height:100%;background:var(--accent,#ccc);}
    .stat-label{font-size:0.7rem;font-weight:600;color:var(--muted);text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.4rem;}
    .stat-value{font-size:2rem;font-weight:600;line-height:1;}
    .stat-pct{font-size:0.72rem;color:var(--muted);margin-top:0.3rem;}

    .grid-2{display:grid;grid-template-columns:2fr 1fr;gap:14px;margin-bottom:1.4rem;}
    .card{background:#fff;border:1px solid var(--bordure);border-radius:12px;padding:1.2rem 1.4rem;}
    .card-title{font-size:0.8rem;font-weight:600;color:var(--texte);margin-bottom:1rem;}

    .chart-wrap{position:relative;height:220px;}

    /* Table services */
    table{width:100%;border-collapse:collapse;font-size:0.78rem;}
    thead th{text-align:left;padding:0.5rem 0.7rem;color:var(--muted);font-weight:600;font-size:0.65rem;
        text-transform:uppercase;border-bottom:1px solid var(--bordure);}
    tbody tr{border-bottom:1px solid #f5f2ec;}
    tbody td{padding:0.55rem 0.7rem;vertical-align:middle;}
    tbody tr:hover{background:#faf9f7;}
    .mini-bar{height:6px;border-radius:3px;background:var(--vert);min-width:2px;}

    /* Origines */
    .origine-rows{display:flex;flex-direction:column;gap:8px;}
    .orig-row{display:flex;flex-direction:column;gap:3px;}
    .orig-head{display:flex;justify-content:space-between;font-size:0.78rem;}
    .orig-name{color:var(--texte);} .orig-val{font-weight:600;}
    .orig-bar{height:5px;background:#f0ece4;border-radius:3px;overflow:hidden;}
    .orig-fill{height:100%;background:var(--orange);border-radius:3px;}
</style>
@endpush

@section('content')

{{-- Filtre année --}}
<div class="year-filter">
    <label>Année</label>
    <form method="GET" style="display:flex;gap:10px;align-items:center;">
        <select name="annee" onchange="this.form.submit()">
            @foreach($annees as $a)
                <option value="{{ $a }}" {{ $annee==$a?'selected':'' }}>{{ $a }}</option>
            @endforeach
        </select>
    </form>
    <span style="font-size:0.8rem;color:var(--muted);">Bilan pour l'année {{ $annee }}</span>
</div>

{{-- Stats globales --}}
<div class="stats-grid">
    <div class="stat-card" style="--accent:#1a4a1a;">
        <div class="stat-label">Total courriers</div>
        <div class="stat-value">{{ $stats['total'] }}</div>
        <div class="stat-pct">Entrants + sortants</div>
    </div>
    <div class="stat-card" style="--accent:#1565c0;">
        <div class="stat-label">Entrants</div>
        <div class="stat-value">{{ $stats['entrants'] }}</div>
        <div class="stat-pct">{{ $stats['total'] > 0 ? round($stats['entrants']/$stats['total']*100) : 0 }}% du total</div>
    </div>
    <div class="stat-card" style="--accent:#d4640a;">
        <div class="stat-label">Sortants</div>
        <div class="stat-value">{{ $stats['sortants'] }}</div>
        <div class="stat-pct">{{ $stats['total'] > 0 ? round($stats['sortants']/$stats['total']*100) : 0 }}% du total</div>
    </div>
    <div class="stat-card" style="--accent:#2e7d32;">
        <div class="stat-label">Traités</div>
        <div class="stat-value">{{ $stats['traites'] }}</div>
        <div class="stat-pct">{{ $stats['total'] > 0 ? round($stats['traites']/$stats['total']*100) : 0 }}% traités</div>
    </div>
    <div class="stat-card" style="--accent:#e65100;">
        <div class="stat-label">Non traités</div>
        <div class="stat-value">{{ $stats['non_traites'] }}</div>
        <div class="stat-pct">En attente d'imputation</div>
    </div>
    <div class="stat-card" style="--accent:#1565c0;">
        <div class="stat-label">En attente</div>
        <div class="stat-value">{{ $stats['en_attente'] }}</div>
        <div class="stat-pct">Imputés, non encore traités</div>
    </div>
</div>

<div class="grid-2">
    {{-- Graphique mensuel --}}
    <div class="card">
        <div class="card-title">Évolution mensuelle {{ $annee }}</div>
        <div class="chart-wrap">
            <canvas id="chartMensuel"></canvas>
        </div>
    </div>

    {{-- Par origine --}}
    <div class="card">
        <div class="card-title">Courriers entrants par origine</div>
        @php $totalOrigine = $par_origine->sum('total'); @endphp
        <div class="origine-rows">
            @forelse($par_origine as $o)
            <div class="orig-row">
                <div class="orig-head">
                    <span class="orig-name">{{ str_replace('_',' ',$o->origine_courrier ?? 'Non défini') }}</span>
                    <span class="orig-val">{{ $o->total }}</span>
                </div>
                <div class="orig-bar">
                    <div class="orig-fill" style="width:{{ $totalOrigine > 0 ? round($o->total/$totalOrigine*100) : 0 }}%;"></div>
                </div>
            </div>
            @empty
            <p style="color:var(--muted);font-size:0.8rem;">Aucune donnée</p>
            @endforelse
        </div>
    </div>
</div>

{{-- Par service --}}
<div class="card">
    <div class="card-title">Courriers reçus par service — {{ $annee }}</div>
    @php $maxService = $par_service->max('total_annee') ?: 1; @endphp
    <table>
        <thead>
            <tr><th>Service</th><th>Type</th><th>Total reçus</th><th>Traités</th><th>En attente</th><th>Progression</th></tr>
        </thead>
        <tbody>
            @forelse($par_service as $sv)
            <tr>
                <td style="font-weight:500;">{{ $sv->intitule }}</td>
                <td style="font-size:0.7rem;color:var(--muted);">{{ str_replace('_',' ',$sv->type_service) }}</td>
                <td style="font-weight:600;color:var(--vert);">{{ $sv->total_annee }}</td>
                <td style="color:#2e7d32;">{{ $sv->traites }}</td>
                <td style="color:#1565c0;">{{ $sv->en_attente }}</td>
                <td style="width:120px;">
                    <div style="height:6px;background:#f0ece4;border-radius:3px;overflow:hidden;">
                        <div class="mini-bar" style="width:{{ round($sv->total_annee/$maxService*100) }}%;"></div>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align:center;color:var(--muted);padding:1.5rem;">Aucune donnée pour {{ $annee }}</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>
<script>
const labels   = @json(array_column($par_mois, 'label'));
const entrants = @json(array_column($par_mois, 'entrants'));
const sortants = @json(array_column($par_mois, 'sortants'));

new Chart(document.getElementById('chartMensuel'), {
    type: 'bar',
    data: {
        labels,
        datasets: [
            { label: 'Entrants', data: entrants, backgroundColor: '#1a4a1a', borderRadius: 4, borderSkipped: false },
            { label: 'Sortants', data: sortants, backgroundColor: '#d4640a', borderRadius: 4, borderSkipped: false },
        ]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom', labels: { font: { size: 11 }, boxWidth: 12 } } },
        scales: {
            x: { grid: { display: false }, ticks: { font: { size: 10 } } },
            y: { beginAtZero: true, grid: { color: '#f0ece4' }, ticks: { font: { size: 10 }, stepSize: 1 } }
        }
    }
});
</script>
@endpush

@endsection
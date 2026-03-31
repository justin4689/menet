@extends('layouts.nav')
@section('title','Tableau de bord — MENET-FP')
@section('page-title','Tableau de bord')

@push('styles')
<style>
    .stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:1.8rem;}
    .stat-card{background:#fff;border:1px solid var(--bordure);border-radius:12px;padding:1.1rem 1.2rem;position:relative;overflow:hidden;}
    .stat-card::before{content:'';position:absolute;top:0;left:0;width:4px;height:100%;background:var(--accent,#ccc);}
    .stat-label{font-size:0.72rem;font-weight:600;color:var(--muted);text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.5rem;}
    .stat-value{font-size:2rem;font-weight:600;color:var(--texte);line-height:1;}
    .stat-sub{font-size:0.72rem;color:var(--muted);margin-top:0.4rem;}
    .stat-icon{position:absolute;right:1rem;top:50%;transform:translateY(-50%);opacity:0.08;}
    .stat-icon svg{width:48px;height:48px;}

    .section-title{font-size:0.8rem;font-weight:600;color:var(--muted);text-transform:uppercase;
        letter-spacing:0.08em;margin-bottom:1rem;}

    .grid-2{display:grid;grid-template-columns:2fr 1fr;gap:14px;margin-bottom:1.8rem;}

    .card{background:#fff;border:1px solid var(--bordure);border-radius:12px;padding:1.2rem 1.4rem;}
    .card-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:1rem;}
    .card-head h3{font-size:0.88rem;font-weight:600;color:var(--texte);}
    .card-head a{font-size:0.75rem;color:var(--vert);text-decoration:none;font-weight:500;}

    /* Table courriers */
    .table-wrap{overflow-x:auto;}
    table{width:100%;border-collapse:collapse;font-size:0.8rem;}
    thead th{text-align:left;padding:0.5rem 0.75rem;color:var(--muted);font-weight:600;
        font-size:0.7rem;text-transform:uppercase;letter-spacing:0.06em;
        border-bottom:1px solid var(--bordure);}
    tbody tr{border-bottom:1px solid #f5f2ec;}
    tbody tr:hover{background:#faf9f7;}
    tbody td{padding:0.6rem 0.75rem;color:var(--texte);vertical-align:middle;}
    .num-badge{font-family:monospace;font-size:0.75rem;font-weight:600;color:var(--vert);
        background:var(--vert-clair);padding:2px 8px;border-radius:4px;}

    /* Badges statut */
    .statut{display:inline-block;padding:2px 10px;border-radius:20px;font-size:0.68rem;font-weight:600;}
    .statut-non_traite {background:#fff3e0;color:#e65100;}
    .statut-en_attente {background:#e3f2fd;color:#1565c0;}
    .statut-en_cours   {background:#fff8e1;color:#f57f17;}
    .statut-traite     {background:#e8f5e9;color:#2e7d32;}
    .statut-archive    {background:#f3e5f5;color:#6a1b9a;}

    /* Type courrier */
    .type-e{color:#1565c0;font-weight:600;font-size:0.7rem;}
    .type-s{color:#e65100;font-weight:600;font-size:0.7rem;}

    /* Répartition statuts */
    .repartition{display:flex;flex-direction:column;gap:10px;}
    .rep-row{display:flex;flex-direction:column;gap:4px;}
    .rep-label{display:flex;justify-content:space-between;align-items:center;}
    .rep-name{font-size:0.78rem;color:var(--texte);}
    .rep-count{font-size:0.78rem;font-weight:600;color:var(--texte);}
    .rep-bar-wrap{height:6px;background:#f0ece4;border-radius:3px;overflow:hidden;}
    .rep-bar{height:100%;border-radius:3px;transition:width 0.6s;}

    /* Actions rapides */
    .actions-grid{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:1.8rem;}
    .action-btn{
        display:flex;align-items:center;gap:10px;
        background:#fff;border:1px solid var(--bordure);border-radius:10px;
        padding:0.9rem 1rem;text-decoration:none;color:var(--texte);
        font-size:0.82rem;font-weight:500;transition:all 0.15s;
    }
    .action-btn:hover{border-color:var(--vert);background:var(--vert-clair);color:var(--vert);}
    .action-icon{width:36px;height:36px;border-radius:8px;display:flex;align-items:center;
        justify-content:center;flex-shrink:0;}
    .action-icon svg{width:18px;height:18px;}
</style>
@endpush

@section('content')

{{-- Cartes stats --}}
<div class="stats-grid">
    <div class="stat-card" style="--accent:#1a4a1a;">
        <div class="stat-label">Courriers entrants</div>
        <div class="stat-value">{{ $stats['total_entrants'] }}</div>
        <div class="stat-sub">{{ $stats['aujourd_hui'] }} aujourd'hui</div>
        <div class="stat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="#000" stroke-width="1.5"><path d="M16 16l-4-4-4 4m8-8l-4-4-4 4"/></svg></div>
    </div>
    <div class="stat-card" style="--accent:#d4640a;">
        <div class="stat-label">Courriers sortants</div>
        <div class="stat-value">{{ $stats['total_sortants'] }}</div>
        <div class="stat-sub">Total enregistrés</div>
        <div class="stat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="#000" stroke-width="1.5"><path d="M8 16l4-4 4 4M8 8l4 4 4-4"/></svg></div>
    </div>
    <div class="stat-card" style="--accent:#e65100;">
        <div class="stat-label">Non traités</div>
        <div class="stat-value">{{ $stats['non_traites'] }}</div>
        <div class="stat-sub">En attente d'imputation</div>
        <div class="stat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="#000" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg></div>
    </div>
    <div class="stat-card" style="--accent:#2e7d32;">
        <div class="stat-label">Traités</div>
        <div class="stat-value">{{ $stats['traites'] }}</div>
        <div class="stat-sub">Ce mois : {{ $stats['ce_mois'] }}</div>
        <div class="stat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="#000" stroke-width="1.5"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
    </div>
</div>

{{-- Actions rapides --}}
@if(!auth()->guard('utilisateur')->user()->isAgentService())
<div class="section-title">Actions rapides</div>
<div class="actions-grid" style="grid-template-columns:repeat(3,1fr);margin-bottom:1.8rem;">
    <a href="{{ route('courriers.entrants.create') }}" class="action-btn">
        <div class="action-icon" style="background:#e8f0e8;">
            <svg viewBox="0 0 24 24" fill="none" stroke="#1a4a1a" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
        </div>
        Enregistrer un courrier
    </a>
    <a href="{{ route('courriers.recherche') }}" class="action-btn">
        <div class="action-icon" style="background:#fff3e0;">
            <svg viewBox="0 0 24 24" fill="none" stroke="#d4640a" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
        </div>
        Rechercher un courrier
    </a>
    <a href="{{ route('rapports.index') }}" class="action-btn">
        <div class="action-icon" style="background:#e3f2fd;">
            <svg viewBox="0 0 24 24" fill="none" stroke="#1565c0" stroke-width="2"><path d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        </div>
        Voir les rapports
    </a>
</div>
@endif

{{-- Table + Répartition --}}
<div class="grid-2">
    {{-- Derniers courriers --}}
    <div class="card">
        <div class="card-head">
            <h3>Derniers courriers enregistrés</h3>
            <a href="{{ route('courriers.entrants.index') }}">Voir tout →</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>N°</th>
                        <th>Type</th>
                        <th>Objet</th>
                        <th>Service</th>
                        <th>Statut</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($derniers_courriers as $c)
                    <tr>
                        <td><span class="num-badge">{{ $c->num_courrier }}</span></td>
                        <td>
                            @if($c->type_courrier === 'Entrant')
                                <span class="type-e">↓ ENT</span>
                            @else
                                <span class="type-s">↑ SOR</span>
                            @endif
                        </td>
                        <td style="max-width:160px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                            {{ $c->objet }}
                        </td>
                        <td>{{ $c->service?->intitule ?? '—' }}</td>
                        <td>
                            <span class="statut statut-{{ strtolower(str_replace(' ','_',$c->statut)) }}">
                                {{ str_replace('_',' ',$c->statut) }}
                            </span>
                        </td>
                        <td>{{ $c->date_creation?->format('d/m/Y') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="6" style="text-align:center;color:var(--muted);padding:2rem;">Aucun courrier enregistré</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Répartition statuts --}}
    <div class="card">
        <div class="card-head"><h3>Répartition par statut</h3></div>
        @php
            $total_all = max(1, $stats['total_entrants'] + $stats['total_sortants']);
            $reps = [
                ['Non traité',  $stats['non_traites'], '#e65100'],
                ['En attente',  $stats['en_attente'],  '#1565c0'],
                ['En cours',    $stats['en_cours'],    '#f57f17'],
                ['Traité',      $stats['traites'],     '#2e7d32'],
            ];
        @endphp
        <div class="repartition">
            @foreach($reps as $r)
            <div class="rep-row">
                <div class="rep-label">
                    <span class="rep-name">{{ $r[0] }}</span>
                    <span class="rep-count">{{ $r[1] }}</span>
                </div>
                <div class="rep-bar-wrap">
                    <div class="rep-bar" style="width:{{ round($r[1]/$total_all*100) }}%;background:{{ $r[2] }};"></div>
                </div>
            </div>
            @endforeach
        </div>

        <div style="margin-top:1.5rem;padding-top:1rem;border-top:1px solid var(--bordure);">
            <div class="rep-label" style="margin-bottom:4px;">
                <span class="rep-name" style="font-weight:600;">Total courriers</span>
                <span class="rep-count">{{ $stats['total_entrants'] + $stats['total_sortants'] }}</span>
            </div>
            <div class="rep-label">
                <span class="rep-name">Ce mois</span>
                <span class="rep-count">{{ $stats['ce_mois'] }}</span>
            </div>
        </div>
    </div>
</div>

@endsection
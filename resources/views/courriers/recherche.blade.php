{{-- resources/views/courriers/recherche.blade.php --}}
@extends('layouts.nav')
@section('title','Recherche de courriers')
@section('page-title','Recherche de courriers')

@push('styles')
<style>
    .search-card{background:#fff;border:1px solid var(--bordure);border-radius:12px;padding:1.6rem;margin-bottom:1.4rem;}
    .search-title{font-size:0.72rem;font-weight:700;color:var(--vert);text-transform:uppercase;letter-spacing:0.1em;margin-bottom:1.2rem;}
    .search-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:1rem;margin-bottom:1rem;}
    .f-group{display:flex;flex-direction:column;gap:5px;}
    .f-group label{font-size:0.72rem;font-weight:600;color:#444;text-transform:uppercase;letter-spacing:0.06em;}
    .f-group input,.f-group select{height:40px;border:1.5px solid var(--bordure);border-radius:8px;padding:0 12px;font-size:0.87rem;font-family:'Source Sans 3',sans-serif;color:var(--texte);background:var(--creme);outline:none;width:100%;}
    .f-group input:focus,.f-group select:focus{border-color:var(--vert);background:#fff;}
    .search-actions{display:flex;gap:10px;}
    .btn{height:40px;padding:0 20px;border-radius:8px;font-size:0.85rem;font-weight:600;font-family:'Source Sans 3',sans-serif;cursor:pointer;border:none;display:inline-flex;align-items:center;gap:8px;text-decoration:none;}
    .btn-primary{background:var(--vert);color:#fff;} .btn-primary:hover{background:var(--vert-hover);}
    .btn-outline{background:#fff;border:1.5px solid var(--bordure);color:var(--texte);} .btn-outline:hover{border-color:var(--vert);color:var(--vert);}
    .btn svg{width:16px;height:16px;}
    .table-card{background:#fff;border:1px solid var(--bordure);border-radius:12px;overflow:hidden;}
    table{width:100%;border-collapse:collapse;font-size:0.8rem;}
    thead th{text-align:left;padding:0.65rem 0.9rem;color:var(--muted);font-weight:600;font-size:0.68rem;text-transform:uppercase;letter-spacing:0.06em;border-bottom:1px solid var(--bordure);background:#faf9f7;}
    tbody tr{border-bottom:1px solid #f5f2ec;} tbody tr:hover{background:#faf9f7;}
    tbody td{padding:0.65rem 0.9rem;vertical-align:middle;}
    .num-badge{font-family:monospace;font-size:0.75rem;font-weight:700;color:var(--vert);background:var(--vert-clair);padding:3px 8px;border-radius:4px;}
    .type-e{color:#1565c0;font-weight:600;font-size:0.7rem;} .type-s{color:#e65100;font-weight:600;font-size:0.7rem;}
    .statut{display:inline-block;padding:2px 10px;border-radius:20px;font-size:0.68rem;font-weight:600;}
    .statut-non_traite{background:#fff3e0;color:#e65100;} .statut-en_attente{background:#e3f2fd;color:#1565c0;}
    .statut-en_cours{background:#fff8e1;color:#f57f17;} .statut-traite{background:#e8f5e9;color:#2e7d32;} .statut-archive{background:#f3e5f5;color:#6a1b9a;}
    .icon-btn{width:28px;height:28px;border-radius:6px;border:1px solid var(--bordure);background:#fff;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;color:var(--muted);text-decoration:none;}
    .icon-btn:hover{border-color:var(--vert);color:var(--vert);} .icon-btn svg{width:13px;height:13px;}
    .empty-state{text-align:center;padding:3rem;color:var(--muted);}
    .result-info{font-size:0.8rem;color:var(--muted);margin-bottom:1rem;}
</style>
@endpush

@section('content')
<div class="search-card">
    <div class="search-title">Critères de recherche</div>
    <form method="GET" action="{{ route('courriers.recherche') }}">
        <div class="search-grid">
            <div class="f-group">
                <label>N° de courrier</label>
                <input type="text" name="num" value="{{ request('num') }}" placeholder="Ex: CR-2026-0001"/>
            </div>
            <div class="f-group">
                <label>Nom / Prénom (usager)</label>
                <input type="text" name="nom" value="{{ request('nom') }}" placeholder="Nom de l'usager"/>
            </div>
            <div class="f-group">
                <label>Objet</label>
                <input type="text" name="objet" value="{{ request('objet') }}" placeholder="Mot-clé dans l'objet"/>
            </div>
            <div class="f-group">
                <label>Type</label>
                <select name="type">
                    <option value="">Tous</option>
                    <option value="Entrant" {{ request('type')==='Entrant'?'selected':'' }}>Entrant</option>
                    <option value="Sortant" {{ request('type')==='Sortant'?'selected':'' }}>Sortant</option>
                </select>
            </div>
            <div class="f-group">
                <label>Statut</label>
                <select name="statut">
                    <option value="">Tous</option>
                    @foreach(['Non_traite','En_attente','En_cours','Traite','Archive'] as $s)
                        <option value="{{ $s }}" {{ request('statut')===$s?'selected':'' }}>{{ str_replace('_',' ',$s) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="f-group">
                <label>Date</label>
                <input type="date" name="date" value="{{ request('date') }}"/>
            </div>
        </div>
        <div class="search-actions">
            <button type="submit" class="btn btn-primary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
                Rechercher
            </button>
            <a href="{{ route('courriers.recherche') }}" class="btn btn-outline">Effacer</a>
        </div>
    </form>
</div>

@isset($courriers)
<div class="result-info">{{ $courriers->total() }} résultat(s) trouvé(s)</div>
<div class="table-card">
    <table>
        <thead>
            <tr><th>N° Courrier</th><th>Type</th><th>Date</th><th>Provenance / Destinataire</th><th>Objet</th><th>Service</th><th>Statut</th><th></th></tr>
        </thead>
        <tbody>
            @forelse($courriers as $c)
            <tr>
                <td><span class="num-badge">{{ $c->num_courrier }}</span></td>
                <td>@if($c->type_courrier==='Entrant')<span class="type-e">↓ ENT</span>@else<span class="type-s">↑ SOR</span>@endif</td>
                <td>{{ ($c->type_courrier==='Entrant'?$c->date_arrivee:$c->date_depart)?->format('d/m/Y') ?? '—' }}</td>
                <td>{{ $c->type_courrier==='Entrant' ? ($c->usager?->nomComplet() ?? '—') : $c->destinataire }}</td>
                <td style="max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $c->objet }}</td>
                <td>{{ $c->service?->intitule ?? '—' }}</td>
                <td><span class="statut statut-{{ strtolower($c->statut) }}">{{ str_replace('_',' ',$c->statut) }}</span></td>
                <td>
                    @if($c->type_courrier==='Entrant')
                        <a href="{{ route('courriers.entrants.show',$c->idcourrier) }}" class="icon-btn"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg></a>
                    @else
                        <a href="{{ route('courriers.sortants.show',$c->idcourrier) }}" class="icon-btn"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg></a>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="8"><div class="empty-state">Aucun courrier correspondant aux critères</div></td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@else
<div class="empty-state" style="color:var(--muted);text-align:center;padding:3rem;">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="width:48px;height:48px;margin:0 auto 1rem;display:block;opacity:0.3;"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
    Saisissez vos critères et cliquez sur Rechercher
</div>
@endisset
@endsection
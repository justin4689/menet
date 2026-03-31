@extends('layouts.nav')
@section('title','Courriers entrants')
@section('page-title','Courriers entrants')

@push('styles')
<style>
    .filters{background:#fff;border:1px solid var(--bordure);border-radius:12px;padding:1rem 1.2rem;margin-bottom:1.4rem;}
    .filters form{display:flex;flex-wrap:wrap;gap:10px;align-items:flex-end;}
    .f-group{display:flex;flex-direction:column;gap:4px;}
    .f-group label{font-size:0.7rem;font-weight:600;color:var(--muted);text-transform:uppercase;letter-spacing:0.06em;}
    .f-group input,.f-group select{height:36px;border:1px solid var(--bordure);border-radius:8px;
        padding:0 10px;font-size:0.82rem;font-family:'Source Sans 3',sans-serif;
        background:var(--creme);outline:none;color:var(--texte);}
    .f-group input:focus,.f-group select:focus{border-color:var(--vert);}
    .f-group input[type=text]{width:180px;}
    .btn{height:36px;padding:0 16px;border-radius:8px;font-size:0.82rem;font-weight:600;
        font-family:'Source Sans 3',sans-serif;cursor:pointer;border:none;display:inline-flex;align-items:center;gap:6px;}
    .btn-primary{background:var(--vert);color:#fff;}
    .btn-primary:hover{background:var(--vert-hover);}
    .btn-outline{background:#fff;border:1px solid var(--bordure);color:var(--texte);}
    .btn-outline:hover{border-color:var(--vert);color:var(--vert);}
    .btn-sm{height:30px;padding:0 12px;font-size:0.75rem;}
    .btn svg{width:14px;height:14px;}

    .toolbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;}
    .result-count{font-size:0.8rem;color:var(--muted);}

    .table-card{background:#fff;border:1px solid var(--bordure);border-radius:12px;overflow:hidden;}
    table{width:100%;border-collapse:collapse;font-size:0.8rem;}
    thead th{text-align:left;padding:0.65rem 0.9rem;color:var(--muted);font-weight:600;
        font-size:0.68rem;text-transform:uppercase;letter-spacing:0.06em;
        border-bottom:1px solid var(--bordure);background:#faf9f7;}
    tbody tr{border-bottom:1px solid #f5f2ec;}
    tbody tr:hover{background:#faf9f7;}
    tbody td{padding:0.65rem 0.9rem;vertical-align:middle;}

    .num-badge{font-family:monospace;font-size:0.75rem;font-weight:700;color:var(--vert);
        background:var(--vert-clair);padding:3px 8px;border-radius:4px;white-space:nowrap;}
    .origine-pill{font-size:0.65rem;font-weight:600;padding:2px 8px;border-radius:20px;
        background:#f0ece4;color:#666;white-space:nowrap;}
    .statut{display:inline-block;padding:2px 10px;border-radius:20px;font-size:0.68rem;font-weight:600;white-space:nowrap;}
    .statut-non_traite{background:#fff3e0;color:#e65100;}
    .statut-en_attente{background:#e3f2fd;color:#1565c0;}
    .statut-en_cours  {background:#fff8e1;color:#f57f17;}
    .statut-traite    {background:#e8f5e9;color:#2e7d32;}
    .statut-archive   {background:#f3e5f5;color:#6a1b9a;}

    .actions-cell{display:flex;gap:6px;}
    .icon-btn{width:28px;height:28px;border-radius:6px;border:1px solid var(--bordure);
        background:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center;color:var(--muted);}
    .icon-btn:hover{border-color:var(--vert);color:var(--vert);}
    .icon-btn svg{width:13px;height:13px;}

    .pagination-wrap{padding:0.9rem 1.2rem;border-top:1px solid var(--bordure);display:flex;
        justify-content:space-between;align-items:center;font-size:0.78rem;color:var(--muted);}
    .pagination-wrap nav{display:flex;gap:4px;}
    .page-link{height:28px;min-width:28px;border-radius:6px;border:1px solid var(--bordure);
        background:#fff;font-size:0.75rem;display:flex;align-items:center;justify-content:center;
        padding:0 8px;color:var(--texte);text-decoration:none;}
    .page-link:hover{border-color:var(--vert);color:var(--vert);}
    .page-link.active{background:var(--vert);color:#fff;border-color:var(--vert);}

    .empty-state{text-align:center;padding:3rem 1rem;color:var(--muted);}
    .empty-state svg{width:48px;height:48px;margin-bottom:1rem;opacity:0.3;}
</style>
@endpush

@section('content')

{{-- Filtres --}}
<div class="filters">
    <form method="GET" action="{{ route('courriers.entrants.index') }}">
        <div class="f-group">
            <label>Recherche</label>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="N°, objet, nom..."/>
        </div>
        <div class="f-group">
            <label>Statut</label>
            <select name="statut">
                <option value="">Tous</option>
                @foreach(['Non_traite','En_attente','En_cours','Traite','Archive'] as $s)
                    <option value="{{ $s }}" {{ request('statut')===$s ? 'selected' : '' }}>{{ str_replace('_',' ',$s) }}</option>
                @endforeach
            </select>
        </div>
        <div class="f-group">
            <label>Origine</label>
            <select name="origine">
                <option value="">Toutes</option>
                @foreach(['Cabinet','Direction_centrale','DREN','Particulier','Structure'] as $o)
                    <option value="{{ $o }}" {{ request('origine')===$o ? 'selected' : '' }}>{{ str_replace('_',' ',$o) }}</option>
                @endforeach
            </select>
        </div>
        <div class="f-group">
            <label>Service</label>
            <select name="service">
                <option value="">Tous</option>
                @foreach($services as $sv)
                    <option value="{{ $sv->idservice }}" {{ request('service')==$sv->idservice ? 'selected' : '' }}>{{ $sv->intitule }}</option>
                @endforeach
            </select>
        </div>
        <div class="f-group">
            <label>Du</label>
            <input type="date" name="date_debut" value="{{ request('date_debut') }}"/>
        </div>
        <div class="f-group">
            <label>Au</label>
            <input type="date" name="date_fin" value="{{ request('date_fin') }}"/>
        </div>
        <button type="submit" class="btn btn-primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
            Filtrer
        </button>
        <a href="{{ route('courriers.entrants.index') }}" class="btn btn-outline">Réinitialiser</a>
    </form>
</div>

<div class="toolbar">
    <span class="result-count">{{ $courriers->total() }} courrier(s) trouvé(s)</span>
    @if(!auth()->guard('utilisateur')->user()->isAgentService())
    <a href="{{ route('courriers.entrants.create') }}" class="btn btn-primary">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
        Nouveau courrier
    </a>
    @endif
</div>

<div class="table-card">
    <table>
        <thead>
            <tr>
                <th>N° Courrier</th>
                <th>Date arrivée</th>
                <th>Provenance</th>
                <th>Origine</th>
                <th>Objet</th>
                <th>Service imputé</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($courriers as $c)
            <tr>
                <td><span class="num-badge">{{ $c->num_courrier }}</span></td>
                <td>{{ $c->date_arrivee?->format('d/m/Y') ?? '—' }}</td>
                <td>
                    <div style="font-size:0.8rem;font-weight:500;">{{ $c->usager?->nomComplet() ?? '—' }}</div>
                    @if($c->usager?->structure)
                        <div style="font-size:0.7rem;color:var(--muted);">{{ $c->usager->structure }}</div>
                    @endif
                </td>
                <td><span class="origine-pill">{{ str_replace('_',' ',$c->origine_courrier) }}</span></td>
                <td style="max-width:200px;">
                    <div style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $c->objet }}</div>
                </td>
                <td>{{ $c->service?->intitule ?? '<span style="color:var(--muted);font-style:italic;">Non imputé</span>' }}</td>
                <td>
                    <span class="statut statut-{{ strtolower($c->statut) }}">
                        {{ str_replace('_',' ',$c->statut) }}
                    </span>
                </td>
                <td>
                    <div class="actions-cell">
                        <a href="{{ route('courriers.entrants.show', $c->idcourrier) }}" class="icon-btn" title="Voir">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </a>
                        @if(!auth()->guard('utilisateur')->user()->isAgentService())
                        <a href="{{ route('courriers.entrants.edit', $c->idcourrier) }}" class="icon-btn" title="Modifier">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                        </a>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8">
                    <div class="empty-state">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <div>Aucun courrier trouvé</div>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="pagination-wrap">
        <span>Page {{ $courriers->currentPage() }} / {{ $courriers->lastPage() }}</span>
        {{ $courriers->links('pagination::simple-tailwind') }}
    </div>
</div>

@endsection
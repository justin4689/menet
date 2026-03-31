{{-- ============================================================ --}}
{{-- resources/views/courriers/sortants/index.blade.php          --}}
{{-- ============================================================ --}}
@extends('layouts.nav')
@section('title','Courriers sortants')
@section('page-title','Courriers sortants')

@push('styles')
<style>
    .filters{background:#fff;border:1px solid var(--bordure);border-radius:12px;padding:1rem 1.2rem;margin-bottom:1.4rem;}
    .filters form{display:flex;flex-wrap:wrap;gap:10px;align-items:flex-end;}
    .f-group{display:flex;flex-direction:column;gap:4px;}
    .f-group label{font-size:0.7rem;font-weight:600;color:var(--muted);text-transform:uppercase;letter-spacing:0.06em;}
    .f-group input,.f-group select{height:36px;border:1px solid var(--bordure);border-radius:8px;padding:0 10px;font-size:0.82rem;font-family:'Source Sans 3',sans-serif;background:var(--creme);outline:none;color:var(--texte);}
    .f-group input:focus,.f-group select:focus{border-color:var(--vert);}
    .f-group input[type=text]{width:200px;}
    .btn{height:36px;padding:0 16px;border-radius:8px;font-size:0.82rem;font-weight:600;font-family:'Source Sans 3',sans-serif;cursor:pointer;border:none;display:inline-flex;align-items:center;gap:6px;text-decoration:none;}
    .btn-primary{background:var(--vert);color:#fff;} .btn-primary:hover{background:var(--vert-hover);}
    .btn-outline{background:#fff;border:1px solid var(--bordure);color:var(--texte);} .btn-outline:hover{border-color:var(--vert);color:var(--vert);}
    .btn svg{width:14px;height:14px;}
    .toolbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;}
    .result-count{font-size:0.8rem;color:var(--muted);}
    .table-card{background:#fff;border:1px solid var(--bordure);border-radius:12px;overflow:hidden;}
    table{width:100%;border-collapse:collapse;font-size:0.8rem;}
    thead th{text-align:left;padding:0.65rem 0.9rem;color:var(--muted);font-weight:600;font-size:0.68rem;text-transform:uppercase;letter-spacing:0.06em;border-bottom:1px solid var(--bordure);background:#faf9f7;}
    tbody tr{border-bottom:1px solid #f5f2ec;} tbody tr:hover{background:#faf9f7;}
    tbody td{padding:0.65rem 0.9rem;vertical-align:middle;}
    .num-badge{font-family:monospace;font-size:0.75rem;font-weight:700;color:#e65100;background:#fff3e0;padding:3px 8px;border-radius:4px;white-space:nowrap;}
    .statut{display:inline-block;padding:2px 10px;border-radius:20px;font-size:0.68rem;font-weight:600;}
    .statut-en_cours{background:#fff8e1;color:#f57f17;} .statut-traite{background:#e8f5e9;color:#2e7d32;} .statut-archive{background:#f3e5f5;color:#6a1b9a;}
    .icon-btn{width:28px;height:28px;border-radius:6px;border:1px solid var(--bordure);background:#fff;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;color:var(--muted);text-decoration:none;}
    .icon-btn:hover{border-color:var(--vert);color:var(--vert);}
    .icon-btn svg{width:13px;height:13px;}
    .pagination-wrap{padding:0.9rem 1.2rem;border-top:1px solid var(--bordure);display:flex;justify-content:space-between;align-items:center;font-size:0.78rem;color:var(--muted);}
</style>
@endpush

@section('content')
<div class="filters">
    <form method="GET">
        <div class="f-group">
            <label>Recherche</label>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="N°, objet, destinataire..."/>
        </div>
        <div class="f-group">
            <label>Statut</label>
            <select name="statut">
                <option value="">Tous</option>
                @foreach(['En_cours','Traite','Archive'] as $s)
                    <option value="{{ $s }}" {{ request('statut')===$s?'selected':'' }}>{{ str_replace('_',' ',$s) }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg> Filtrer
        </button>
        <a href="{{ route('courriers.sortants.index') }}" class="btn btn-outline">Réinitialiser</a>
    </form>
</div>

<div class="toolbar">
    <span class="result-count">{{ $courriers->total() }} courrier(s)</span>
    <a href="{{ route('courriers.sortants.create') }}" class="btn btn-primary">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
        Nouveau courrier sortant
    </a>
</div>

<div class="table-card">
    <table>
        <thead>
            <tr><th>N° Courrier</th><th>Date départ</th><th>Destinataire</th><th>Objet</th><th>Statut</th><th>Actions</th></tr>
        </thead>
        <tbody>
            @forelse($courriers as $c)
            <tr>
                <td><span class="num-badge">{{ $c->num_courrier }}</span></td>
                <td>{{ $c->date_depart?->format('d/m/Y') ?? '—' }}</td>
                <td style="font-weight:500;">{{ $c->destinataire }}</td>
                <td style="max-width:220px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $c->objet }}</td>
                <td><span class="statut statut-{{ strtolower($c->statut) }}">{{ str_replace('_',' ',$c->statut) }}</span></td>
                <td style="display:flex;gap:6px;">
                    <a href="{{ route('courriers.sortants.show',$c->idcourrier) }}" class="icon-btn">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    </a>
                    <a href="{{ route('courriers.sortants.edit',$c->idcourrier) }}" class="icon-btn">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                    </a>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align:center;color:var(--muted);padding:2.5rem;">Aucun courrier sortant</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="pagination-wrap">
        <span>Page {{ $courriers->currentPage() }} / {{ $courriers->lastPage() }}</span>
        {{ $courriers->links('pagination::simple-tailwind') }}
    </div>
</div>
@endsection
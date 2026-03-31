@extends('layouts.nav')
@section('title','Gestion des services')
@section('page-title','Gestion des services')

@push('styles')
<style>
    .toolbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;}
    .btn{height:36px;padding:0 16px;border-radius:8px;font-size:0.82rem;font-weight:600;font-family:'Source Sans 3',sans-serif;cursor:pointer;border:none;display:inline-flex;align-items:center;gap:6px;text-decoration:none;}
    .btn-primary{background:var(--vert);color:#fff;} .btn-primary:hover{background:var(--vert-hover);}
    .btn-outline{background:#fff;border:1px solid var(--bordure);color:var(--texte);} .btn-outline:hover{border-color:var(--vert);color:var(--vert);}
    .btn-sm{height:28px;padding:0 10px;font-size:0.72rem;}
    .btn-danger{background:#fff;border:1px solid #f5c5c5;color:#c0392b;} .btn-danger:hover{background:#fff5f5;}
    .btn svg{width:13px;height:13px;}
    .services-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:12px;}
    .service-card{background:#fff;border:1px solid var(--bordure);border-radius:12px;padding:1.2rem 1.4rem;}
    .service-card-head{display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:0.8rem;}
    .service-name{font-size:0.9rem;font-weight:600;color:var(--texte);}
    .type-pill{font-size:0.62rem;font-weight:600;padding:2px 8px;border-radius:20px;white-space:nowrap;}
    .type-DRH{background:#e3f2fd;color:#1565c0;}
    .type-Sous_direction{background:#e8f5e9;color:#2e7d32;}
    .type-Service_rattache{background:#fff3e0;color:#e65100;}
    .service-meta{font-size:0.75rem;color:var(--muted);display:flex;flex-direction:column;gap:3px;margin-bottom:0.9rem;}
    .service-meta span{display:flex;align-items:center;gap:5px;}
    .service-meta svg{width:12px;height:12px;}
    .service-stat{font-size:0.75rem;font-weight:600;color:var(--vert);background:var(--vert-clair);display:inline-block;padding:2px 10px;border-radius:20px;}
    .card-actions{display:flex;gap:6px;margin-top:0.9rem;padding-top:0.8rem;border-top:1px solid #f5f2ec;}
</style>
@endpush

@section('content')
<div class="toolbar">
    <span style="font-size:0.8rem;color:var(--muted);">{{ $services->count() }} service(s) enregistré(s)</span>
    <a href="{{ route('admin.services.create') }}" class="btn btn-primary">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
        Nouveau service
    </a>
</div>

<div class="services-grid">
    @forelse($services as $sv)
    <div class="service-card">
        <div class="service-card-head">
            <div class="service-name">{{ $sv->intitule }}</div>
            <span class="type-pill type-{{ $sv->type_service }}">{{ str_replace('_',' ',$sv->type_service) }}</span>
        </div>
        <div class="service-meta">
            @if($sv->localisation)
            <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>{{ $sv->localisation }}</span>
            @endif
            @if($sv->chef_service)
            <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>{{ $sv->chef_service }}</span>
            @endif
        </div>
        <span class="service-stat">{{ $sv->courriers_count }} courrier(s)</span>
        <div class="card-actions">
            <a href="{{ route('admin.services.edit',$sv->idservice) }}" class="btn btn-outline btn-sm">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                Modifier
            </a>
            <form action="{{ route('admin.services.destroy',$sv->idservice) }}" method="POST" onsubmit="return confirm('Supprimer ce service ?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
            </form>
        </div>
    </div>
    @empty
    <div style="color:var(--muted);font-size:0.85rem;grid-column:1/-1;text-align:center;padding:2rem;">Aucun service enregistré</div>
    @endforelse
</div>
@endsection
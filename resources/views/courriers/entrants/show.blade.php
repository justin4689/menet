@extends('layouts.nav')
@section('title','Courrier '.$courrier->num_courrier)
@section('page-title','Détail du courrier')

@push('styles')
<style>
    .show-grid{display:grid;grid-template-columns:2fr 1fr;gap:14px;}
    .card{background:#fff;border:1px solid var(--bordure);border-radius:12px;padding:1.4rem 1.6rem;margin-bottom:14px;}
    .card-title{font-size:0.72rem;font-weight:700;color:var(--vert);text-transform:uppercase;
        letter-spacing:0.1em;margin-bottom:1rem;padding-bottom:0.6rem;border-bottom:2px solid var(--vert-clair);}
    .info-row{display:flex;padding:0.55rem 0;border-bottom:1px solid #f5f2ec;}
    .info-row:last-child{border-bottom:none;}
    .info-label{font-size:0.75rem;font-weight:600;color:var(--muted);width:160px;flex-shrink:0;padding-top:1px;}
    .info-val{font-size:0.85rem;color:var(--texte);flex:1;}

    .num-badge{font-family:monospace;font-size:1rem;font-weight:700;color:var(--vert);
        background:var(--vert-clair);padding:4px 12px;border-radius:6px;display:inline-block;}
    .statut{display:inline-block;padding:3px 14px;border-radius:20px;font-size:0.75rem;font-weight:600;}
    .statut-non_traite{background:#fff3e0;color:#e65100;}
    .statut-en_attente{background:#e3f2fd;color:#1565c0;}
    .statut-en_cours  {background:#fff8e1;color:#f57f17;}
    .statut-traite    {background:#e8f5e9;color:#2e7d32;}
    .statut-archive   {background:#f3e5f5;color:#6a1b9a;}

    .btn{height:38px;padding:0 16px;border-radius:8px;font-size:0.82rem;font-weight:600;
        font-family:'Source Sans 3',sans-serif;cursor:pointer;border:none;
        display:inline-flex;align-items:center;gap:7px;text-decoration:none;}
    .btn-primary{background:var(--vert);color:#fff;}
    .btn-primary:hover{background:var(--vert-hover);}
    .btn-outline{background:#fff;border:1.5px solid var(--bordure);color:var(--texte);}
    .btn-outline:hover{border-color:var(--vert);color:var(--vert);}
    .btn-danger{background:#fff;border:1.5px solid #f5c5c5;color:#c0392b;}
    .btn-danger:hover{background:#fff5f5;}
    .btn svg{width:14px;height:14px;}

    /* Sélect imputation rapide */
    .imputer-form{display:flex;gap:8px;align-items:center;margin-top:0.8rem;}
    .imputer-form select{flex:1;height:36px;border:1.5px solid var(--bordure);border-radius:8px;
        padding:0 10px;font-size:0.82rem;font-family:'Source Sans 3',sans-serif;
        background:var(--creme);outline:none;}
    .imputer-form select:focus{border-color:var(--vert);}

    /* Statut update */
    .statut-form{display:flex;gap:8px;align-items:center;margin-top:0.8rem;}
    .statut-form select{flex:1;height:36px;border:1.5px solid var(--bordure);border-radius:8px;
        padding:0 10px;font-size:0.82rem;font-family:'Source Sans 3',sans-serif;background:var(--creme);outline:none;}

    .actions-bar{display:flex;gap:8px;margin-bottom:1.4rem;flex-wrap:wrap;}

    .pdf-link{display:inline-flex;align-items:center;gap:6px;font-size:0.82rem;color:var(--vert);
        text-decoration:none;font-weight:500;padding:6px 12px;border:1px solid var(--bordure);
        border-radius:8px;background:#fff;}
    .pdf-link:hover{border-color:var(--vert);}
    .pdf-link svg{width:14px;height:14px;}
</style>
@endpush

@section('content')

<div class="actions-bar">
    <a href="{{ route('courriers.entrants.index') }}" class="btn btn-outline">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 5l-7 7 7 7"/></svg>
        Retour à la liste
    </a>
    @if(!auth()->guard('utilisateur')->user()->isAgentService())
    <a href="{{ route('courriers.entrants.edit', $courrier->idcourrier) }}" class="btn btn-primary">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
        Modifier
    </a>
    <form action="{{ route('courriers.entrants.destroy', $courrier->idcourrier) }}" method="POST" onsubmit="return confirm('Confirmer la suppression ?')">
        @csrf @method('DELETE')
        <button type="submit" class="btn btn-danger">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6M14 11v6"/></svg>
            Supprimer
        </button>
    </form>
    @endif
</div>

<div class="show-grid">
    {{-- Colonne gauche --}}
    <div>
        <div class="card">
            <div class="card-title">Identification du courrier</div>
            <div class="info-row">
                <span class="info-label">N° Courrier</span>
                <span class="info-val"><span class="num-badge">{{ $courrier->num_courrier }}</span></span>
            </div>
            <div class="info-row">
                <span class="info-label">Type</span>
                <span class="info-val">Courrier entrant</span>
            </div>
            <div class="info-row">
                <span class="info-label">Origine</span>
                <span class="info-val">{{ str_replace('_',' ',$courrier->origine_courrier) }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Date d'arrivée</span>
                <span class="info-val">{{ $courrier->date_arrivee?->format('d/m/Y') ?? '—' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Objet</span>
                <span class="info-val" style="font-weight:500;">{{ $courrier->objet }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Statut</span>
                <span class="info-val">
                    <span class="statut statut-{{ strtolower($courrier->statut) }}">{{ str_replace('_',' ',$courrier->statut) }}</span>
                </span>
            </div>
            @if($courrier->chemin_pdf)
            <div class="info-row">
                <span class="info-label">Document scanné</span>
                <span class="info-val">
                    <a href="{{ asset('storage/'.$courrier->chemin_pdf) }}" target="_blank" class="pdf-link">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                        Voir le PDF
                    </a>
                </span>
            </div>
            @endif
            @if($courrier->reponse_courrier)
            <div class="info-row">
                <span class="info-label">Réponse / Décision</span>
                <span class="info-val">{{ $courrier->reponse_courrier }}</span>
            </div>
            @endif
        </div>

        <div class="card">
            <div class="card-title">Provenance / Usager</div>
            @if($courrier->usager)
            <div class="info-row"><span class="info-label">Nom complet</span><span class="info-val">{{ $courrier->usager->nomComplet() }}</span></div>
            <div class="info-row"><span class="info-label">Type</span><span class="info-val">{{ str_replace('_',' ',$courrier->usager->type_usager) }}</span></div>
            @if($courrier->usager->structure)
            <div class="info-row"><span class="info-label">Structure</span><span class="info-val">{{ $courrier->usager->structure }}</span></div>
            @endif
            @if($courrier->usager->contact)
            <div class="info-row"><span class="info-label">Contact</span><span class="info-val">{{ $courrier->usager->contact }}</span></div>
            @endif
            @else
            <p style="color:var(--muted);font-size:0.82rem;">Aucune information usager</p>
            @endif
        </div>
    </div>

    {{-- Colonne droite --}}
    <div>
        <div class="card">
            <div class="card-title">Imputation</div>
            @if($courrier->service)
                <div class="info-row"><span class="info-label">Service</span><span class="info-val" style="font-weight:500;">{{ $courrier->service->intitule }}</span></div>
                @if($courrier->service->localisation)
                <div class="info-row"><span class="info-label">Localisation</span><span class="info-val">{{ $courrier->service->localisation }}</span></div>
                @endif
            @else
                <p style="color:var(--muted);font-size:0.82rem;font-style:italic;">Non imputé</p>
            @endif

            @if(!auth()->guard('utilisateur')->user()->isAgentService())
            <div class="imputer-form">
                <select id="select-service">
                    <option value="">— Choisir un service —</option>
                    @foreach(\App\Models\Service::orderBy('intitule')->get() as $sv)
                        <option value="{{ $sv->idservice }}" {{ $courrier->idservice == $sv->idservice ? 'selected' : '' }}>{{ $sv->intitule }}</option>
                    @endforeach
                </select>
                <button class="btn btn-primary" onclick="imputer()" style="height:36px;padding:0 12px;font-size:0.78rem;">
                    Imputer
                </button>
            </div>
            @endif
        </div>

        <div class="card">
            <div class="card-title">Mise à jour du statut</div>
            <form action="{{ route('courriers.entrants.update', $courrier->idcourrier) }}" method="POST">
                @csrf @method('PUT')
                <input type="hidden" name="objet" value="{{ $courrier->objet }}"/>
                <input type="hidden" name="idservice" value="{{ $courrier->idservice }}"/>
                <div class="statut-form">
                    <select name="statut">
                        @foreach(['Non_traite','En_attente','En_cours','Traite','Archive'] as $s)
                            <option value="{{ $s }}" {{ $courrier->statut===$s ? 'selected' : '' }}>{{ str_replace('_',' ',$s) }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-primary" style="height:36px;padding:0 12px;font-size:0.78rem;">OK</button>
                </div>
                <div style="margin-top:10px;">
                    <textarea name="reponse_courrier" placeholder="Réponse / décision (optionnel)..." style="width:100%;height:70px;border:1.5px solid var(--bordure);border-radius:8px;padding:8px 10px;font-size:0.82rem;font-family:'Source Sans 3',sans-serif;outline:none;resize:vertical;">{{ $courrier->reponse_courrier }}</textarea>
                </div>
            </form>
        </div>

        <div class="card">
            <div class="card-title">Traçabilité</div>
            <div class="info-row"><span class="info-label">Enregistré par</span><span class="info-val">{{ $courrier->utilisateur?->nomComplet() ?? '—' }}</span></div>
            <div class="info-row"><span class="info-label">Date création</span><span class="info-val">{{ $courrier->date_creation?->format('d/m/Y H:i') }}</span></div>
            @if($courrier->date_modification)
            <div class="info-row"><span class="info-label">Dernière modif.</span><span class="info-val">{{ $courrier->date_modification->format('d/m/Y H:i') }}</span></div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
function imputer() {
    const idservice = document.getElementById('select-service').value;
    if (!idservice) { alert('Veuillez sélectionner un service.'); return; }
    fetch('{{ route('courriers.entrants.imputer', $courrier->idcourrier) }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
        body: JSON.stringify({ idservice })
    })
    .then(r => r.json())
    .then(d => { if (d.success) location.reload(); })
    .catch(() => alert('Erreur lors de l\'imputation.'));
}
</script>
@endpush

@endsection
{{-- ============================================================ --}}
{{-- resources/views/courriers/sortants/create.blade.php         --}}
{{-- ============================================================ --}}
@extends('layouts.nav')
@section('title','Nouveau courrier sortant')
@section('page-title','Nouveau courrier sortant')

@push('styles')
<style>
    .form-card{background:#fff;border:1px solid var(--bordure);border-radius:12px;padding:1.6rem 1.8rem;}
    .form-section-title{font-size:0.72rem;font-weight:700;color:var(--vert);text-transform:uppercase;letter-spacing:0.1em;margin-bottom:1rem;padding-bottom:0.5rem;border-bottom:2px solid var(--vert-clair);}
    .form-grid{display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1.2rem;}
    .form-group{display:flex;flex-direction:column;gap:5px;}
    .form-group.full{grid-column:1/-1;}
    label{font-size:0.72rem;font-weight:600;color:#444;text-transform:uppercase;letter-spacing:0.06em;}
    label .req{color:var(--orange);}
    input,select,textarea{height:40px;border:1.5px solid var(--bordure);border-radius:8px;padding:0 12px;font-size:0.87rem;font-family:'Source Sans 3',sans-serif;color:var(--texte);background:var(--creme);outline:none;width:100%;}
    textarea{height:80px;padding:10px 12px;resize:vertical;}
    input:focus,select:focus,textarea:focus{border-color:var(--vert);background:#fff;}
    .error{font-size:0.72rem;color:#e74c3c;margin-top:2px;}
    .form-actions{display:flex;gap:10px;margin-top:1.4rem;padding-top:1.2rem;border-top:1px solid var(--bordure);}
    .btn{height:40px;padding:0 20px;border-radius:8px;font-size:0.85rem;font-weight:600;font-family:'Source Sans 3',sans-serif;cursor:pointer;border:none;display:inline-flex;align-items:center;gap:8px;text-decoration:none;}
    .btn-primary{background:var(--vert);color:#fff;} .btn-primary:hover{background:var(--vert-hover);}
    .btn-outline{background:#fff;border:1.5px solid var(--bordure);color:var(--texte);} .btn-outline:hover{border-color:var(--vert);color:var(--vert);}
</style>
@endpush

@section('content')
<div class="form-card">
    <div class="form-section-title" style="margin-bottom:1.4rem;">Informations du courrier sortant</div>
    <form action="{{ route('courriers.sortants.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-grid">
            <div class="form-group full">
                <label>Destinataire <span class="req">*</span></label>
                <input type="text" name="destinataire" value="{{ old('destinataire') }}" placeholder="Ministère, organisme ou personne destinataire"/>
                @error('destinataire')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group full">
                <label>Objet <span class="req">*</span></label>
                <input type="text" name="objet" value="{{ old('objet') }}" placeholder="Objet du courrier"/>
                @error('objet')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Service émetteur</label>
                <select name="idservice">
                    <option value="">— Sélectionner —</option>
                    @foreach($services as $sv)
                        <option value="{{ $sv->idservice }}" {{ old('idservice')==$sv->idservice?'selected':'' }}>{{ $sv->intitule }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Document (PDF)</label>
                <input type="file" name="scan_pdf" accept=".pdf" style="height:auto;padding:8px;"/>
            </div>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:16px;height:16px;"><path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v14a2 2 0 01-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/></svg>
                Enregistrer
            </button>
            <a href="{{ route('courriers.sortants.index') }}" class="btn btn-outline">Annuler</a>
        </div>
    </form>
</div>
@endsection
@extends('layouts.nav')
@section('title','Enregistrer un courrier entrant')
@section('page-title','Nouveau courrier entrant')

@push('styles')
<style>
    .form-card{background:#fff;border:1px solid var(--bordure);border-radius:12px;padding:1.6rem 1.8rem;}
    .form-section{margin-bottom:1.6rem;}
    .form-section-title{font-size:0.72rem;font-weight:700;color:var(--vert);text-transform:uppercase;
        letter-spacing:0.1em;margin-bottom:1rem;padding-bottom:0.5rem;border-bottom:2px solid var(--vert-clair);}
    .form-grid{display:grid;grid-template-columns:1fr 1fr;gap:1rem;}
    .form-grid.cols-3{grid-template-columns:1fr 1fr 1fr;}
    .form-group{display:flex;flex-direction:column;gap:5px;}
    .form-group.full{grid-column:1/-1;}
    label{font-size:0.72rem;font-weight:600;color:#444;text-transform:uppercase;letter-spacing:0.06em;}
    label .req{color:var(--orange);}
    input[type=text],input[type=date],input[type=email],select,textarea{
        height:40px;border:1.5px solid var(--bordure);border-radius:8px;
        padding:0 12px;font-size:0.87rem;font-family:'Source Sans 3',sans-serif;
        color:var(--texte);background:var(--creme);outline:none;
        transition:border-color 0.2s,background 0.2s;width:100%;
    }
    textarea{height:80px;padding:10px 12px;resize:vertical;}
    input:focus,select:focus,textarea:focus{border-color:var(--vert);background:#fff;}
    input.is-invalid,select.is-invalid{border-color:#e74c3c;}
    .error{font-size:0.72rem;color:#e74c3c;margin-top:2px;}

    .file-input-wrap{position:relative;}
    .file-input-wrap input[type=file]{height:auto;padding:8px;cursor:pointer;}

    .form-actions{display:flex;gap:10px;margin-top:1.6rem;padding-top:1.2rem;border-top:1px solid var(--bordure);}
    .btn{height:40px;padding:0 20px;border-radius:8px;font-size:0.85rem;font-weight:600;
        font-family:'Source Sans 3',sans-serif;cursor:pointer;border:none;
        display:inline-flex;align-items:center;gap:8px;}
    .btn-primary{background:var(--vert);color:#fff;}
    .btn-primary:hover{background:var(--vert-hover);}
    .btn-outline{background:#fff;border:1.5px solid var(--bordure);color:var(--texte);}
    .btn-outline:hover{border-color:var(--vert);color:var(--vert);}
    .btn svg{width:16px;height:16px;}

    .info-box{background:#eff6ff;border:1px solid #bfdbfe;border-radius:8px;
        padding:10px 14px;font-size:0.78rem;color:#1e40af;margin-bottom:1rem;
        display:flex;gap:8px;align-items:flex-start;}
    .info-box svg{width:16px;height:16px;flex-shrink:0;margin-top:1px;}
</style>
@endpush

@section('content')
<div class="form-card">

    <div class="info-box">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
        Le numéro chronologique sera attribué automatiquement. L'imputation peut être définie maintenant ou ultérieurement.
    </div>

    <form action="{{ route('courriers.entrants.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Section 1 : Usager --}}
        <div class="form-section">
            <div class="form-section-title">Informations de l'usager / provenance</div>
            <div class="form-grid cols-3">
                <div class="form-group">
                    <label>Nom <span class="req">*</span></label>
                    <input type="text" name="nom_usager" value="{{ old('nom_usager') }}" placeholder="Nom ou raison sociale" class="{{ $errors->has('nom_usager') ? 'is-invalid' : '' }}"/>
                    @error('nom_usager')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label>Prénom</label>
                    <input type="text" name="prenom_usager" value="{{ old('prenom_usager') }}" placeholder="Prénom (si particulier)"/>
                </div>
                <div class="form-group">
                    <label>Contact</label>
                    <input type="text" name="contact_usager" value="{{ old('contact_usager') }}" placeholder="Téléphone ou email"/>
                </div>
                <div class="form-group">
                    <label>Type d'usager <span class="req">*</span></label>
                    <select name="type_usager" class="{{ $errors->has('type_usager') ? 'is-invalid' : '' }}">
                        <option value="">— Sélectionner —</option>
                        @foreach(['Particulier','Direction_regionale','Structure','Cabinet'] as $t)
                            <option value="{{ $t }}" {{ old('type_usager')===$t ? 'selected' : '' }}>{{ str_replace('_',' ',$t) }}</option>
                        @endforeach
                    </select>
                    @error('type_usager')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group full" style="grid-column:2/-1;">
                    <label>Structure / Organisation</label>
                    <input type="text" name="structure_usager" value="{{ old('structure_usager') }}" placeholder="Nom de la structure ou direction"/>
                </div>
            </div>
        </div>

        {{-- Section 2 : Courrier --}}
        <div class="form-section">
            <div class="form-section-title">Détails du courrier</div>
            <div class="form-grid">
                <div class="form-group">
                    <label>Origine du courrier <span class="req">*</span></label>
                    <select name="origine_courrier" class="{{ $errors->has('origine_courrier') ? 'is-invalid' : '' }}">
                        <option value="">— Sélectionner —</option>
                        @foreach(['Cabinet','Direction_centrale','DREN','Particulier','Structure'] as $o)
                            <option value="{{ $o }}" {{ old('origine_courrier')===$o ? 'selected' : '' }}>{{ str_replace('_',' ',$o) }}</option>
                        @endforeach
                    </select>
                    @error('origine_courrier')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label>Date d'arrivée <span class="req">*</span></label>
                    <input type="date" name="date_arrivee" value="{{ old('date_arrivee', date('Y-m-d')) }}" class="{{ $errors->has('date_arrivee') ? 'is-invalid' : '' }}"/>
                    @error('date_arrivee')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group full">
                    <label>Objet du courrier <span class="req">*</span></label>
                    <input type="text" name="objet" value="{{ old('objet') }}" placeholder="Décrivez brièvement l'objet du courrier" class="{{ $errors->has('objet') ? 'is-invalid' : '' }}"/>
                    @error('objet')<div class="error">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        {{-- Section 3 : Imputation --}}
        <div class="form-section">
            <div class="form-section-title">Imputation (optionnelle)</div>
            <div class="form-grid">
                <div class="form-group">
                    <label>Service destinataire</label>
                    <select name="idservice">
                        <option value="">— Non imputé pour l'instant —</option>
                        @foreach($services as $sv)
                            <option value="{{ $sv->idservice }}" {{ old('idservice')==$sv->idservice ? 'selected' : '' }}>{{ $sv->intitule }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Scan / PDF du courrier</label>
                    <div class="file-input-wrap">
                        <input type="file" name="scan_pdf" accept=".pdf"/>
                    </div>
                    @error('scan_pdf')<div class="error">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v14a2 2 0 01-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                Enregistrer le courrier
            </button>
            <a href="{{ route('courriers.entrants.index') }}" class="btn btn-outline">Annuler</a>
        </div>
    </form>
</div>
@endsection
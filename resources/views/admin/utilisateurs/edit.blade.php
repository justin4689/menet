@extends('layouts.nav')
@section('title', isset($utilisateur) ? 'Modifier '.$utilisateur->nomComplet() : 'Nouvel utilisateur')
@section('page-title', isset($utilisateur) ? 'Modifier un utilisateur' : 'Nouvel utilisateur')

@push('styles')
<style>
    .form-card{background:#fff;border:1px solid var(--bordure);border-radius:12px;padding:1.6rem 1.8rem;max-width:680px;}
    .form-section-title{font-size:0.72rem;font-weight:700;color:var(--vert);text-transform:uppercase;letter-spacing:0.1em;margin-bottom:1rem;padding-bottom:0.5rem;border-bottom:2px solid var(--vert-clair);margin-top:1.4rem;}
    .form-section-title:first-child{margin-top:0;}
    .form-grid{display:grid;grid-template-columns:1fr 1fr;gap:1rem;}
    .form-group{display:flex;flex-direction:column;gap:5px;}
    .form-group.full{grid-column:1/-1;}
    label{font-size:0.72rem;font-weight:600;color:#444;text-transform:uppercase;letter-spacing:0.06em;}
    label .req{color:var(--orange);}
    input,select{height:40px;border:1.5px solid var(--bordure);border-radius:8px;padding:0 12px;font-size:0.87rem;font-family:'Source Sans 3',sans-serif;color:var(--texte);background:var(--creme);outline:none;width:100%;}
    input:focus,select:focus{border-color:var(--vert);background:#fff;}
    input.is-invalid,select.is-invalid{border-color:#e74c3c;}
    .error{font-size:0.72rem;color:#e74c3c;margin-top:2px;}
    .hint{font-size:0.7rem;color:var(--muted);margin-top:2px;}
    .toggle-wrap{display:flex;align-items:center;gap:10px;margin-top:4px;}
    .toggle-wrap input[type=checkbox]{width:auto;height:auto;}
    .form-actions{display:flex;gap:10px;margin-top:1.6rem;padding-top:1.2rem;border-top:1px solid var(--bordure);}
    .btn{height:40px;padding:0 20px;border-radius:8px;font-size:0.85rem;font-weight:600;font-family:'Source Sans 3',sans-serif;cursor:pointer;border:none;display:inline-flex;align-items:center;gap:8px;text-decoration:none;}
    .btn-primary{background:var(--vert);color:#fff;} .btn-primary:hover{background:var(--vert-hover);}
    .btn-outline{background:#fff;border:1.5px solid var(--bordure);color:var(--texte);} .btn-outline:hover{border-color:var(--vert);color:var(--vert);}
    .btn svg{width:16px;height:16px;}
</style>
@endpush

@section('content')
<div class="form-card">
    @php $isEdit = isset($utilisateur); @endphp
    <form action="{{ $isEdit ? route('admin.utilisateurs.update',$utilisateur->idutilisateur) : route('admin.utilisateurs.store') }}" method="POST">
        @csrf
        @if($isEdit) @method('PUT') @endif

        <div class="form-section-title">Informations personnelles</div>
        <div class="form-grid">
            <div class="form-group">
                <label>Nom <span class="req">*</span></label>
                <input type="text" name="nom" value="{{ old('nom', $utilisateur->nom ?? '') }}" placeholder="Nom de famille" class="{{ $errors->has('nom')?'is-invalid':'' }}"/>
                @error('nom')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Prénom <span class="req">*</span></label>
                <input type="text" name="prenom" value="{{ old('prenom', $utilisateur->prenom ?? '') }}" placeholder="Prénom" class="{{ $errors->has('prenom')?'is-invalid':'' }}"/>
                @error('prenom')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Contact <span class="req">*</span></label>
                <input type="text" name="contact" value="{{ old('contact', $utilisateur->contact ?? '') }}" placeholder="Téléphone ou email"/>
                @error('contact')<div class="error">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="form-section-title">Accès et rôle</div>
        <div class="form-grid">
            <div class="form-group">
                <label>Login <span class="req">*</span></label>
                <input type="text" name="login" value="{{ old('login', $utilisateur->login ?? '') }}" placeholder="identifiant_unique" class="{{ $errors->has('login')?'is-invalid':'' }}"/>
                @error('login')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Rôle <span class="req">*</span></label>
                <select name="role" class="{{ $errors->has('role')?'is-invalid':'' }}">
                    <option value="">— Sélectionner —</option>
                    @foreach(['Admin','Agent_courrier','Agent_service'] as $r)
                        <option value="{{ $r }}" {{ old('role',$utilisateur->role??'')===$r?'selected':'' }}>{{ str_replace('_',' ',$r) }}</option>
                    @endforeach
                </select>
                @error('role')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group full">
                <label>Service d'affectation <span class="req">*</span></label>
                <select name="service_aff">
                    <option value="">— Sélectionner —</option>
                    @foreach($services as $sv)
                        <option value="{{ $sv->intitule }}" {{ old('service_aff',$utilisateur->service_aff??'')===$sv->intitule?'selected':'' }}>{{ $sv->intitule }}</option>
                    @endforeach
                </select>
                @error('service_aff')<div class="error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label>Mot de passe {{ $isEdit ? '' : '*' }}</label>
                <input type="password" name="mdp" placeholder="{{ $isEdit ? 'Laisser vide pour ne pas changer' : 'Minimum 6 caractères' }}" class="{{ $errors->has('mdp')?'is-invalid':'' }}"/>
                @error('mdp')<div class="error">{{ $message }}</div>@enderror
                @if($isEdit)<div class="hint">Laisser vide pour conserver le mot de passe actuel.</div>@endif
            </div>
            <div class="form-group">
                <label>Confirmer le mot de passe</label>
                <input type="password" name="mdp_confirmation" placeholder="Répéter le mot de passe"/>
            </div>

            @if($isEdit)
            <div class="form-group full">
                <label>Statut du compte</label>
                <div class="toggle-wrap">
                    <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active',$utilisateur->is_active)?'checked':'' }}/>
                    <label for="is_active" style="text-transform:none;font-size:0.85rem;font-weight:400;letter-spacing:0;">Compte actif</label>
                </div>
            </div>
            @endif
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v14a2 2 0 01-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/></svg>
                {{ $isEdit ? 'Enregistrer les modifications' : 'Créer le compte' }}
            </button>
            <a href="{{ route('admin.utilisateurs.index') }}" class="btn btn-outline">Annuler</a>
        </div>
    </form>
</div>
@endsection
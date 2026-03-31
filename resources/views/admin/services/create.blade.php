@extends('layouts.nav')
@section('title', isset($service) ? 'Modifier '.$service->intitule : 'Nouveau service')
@section('page-title', isset($service) ? 'Modifier un service' : 'Nouveau service')

@push('styles')
<style>
    .form-card{background:#fff;border:1px solid var(--bordure);border-radius:12px;padding:1.6rem 1.8rem;max-width:560px;}
    .form-grid{display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1rem;}
    .form-group{display:flex;flex-direction:column;gap:5px;}
    .form-group.full{grid-column:1/-1;}
    label{font-size:0.72rem;font-weight:600;color:#444;text-transform:uppercase;letter-spacing:0.06em;}
    label .req{color:var(--orange);}
    input,select{height:40px;border:1.5px solid var(--bordure);border-radius:8px;padding:0 12px;font-size:0.87rem;font-family:'Source Sans 3',sans-serif;color:var(--texte);background:var(--creme);outline:none;width:100%;}
    input:focus,select:focus{border-color:var(--vert);background:#fff;}
    .error{font-size:0.72rem;color:#e74c3c;margin-top:2px;}
    .form-actions{display:flex;gap:10px;margin-top:1.4rem;padding-top:1.2rem;border-top:1px solid var(--bordure);}
    .btn{height:40px;padding:0 20px;border-radius:8px;font-size:0.85rem;font-weight:600;font-family:'Source Sans 3',sans-serif;cursor:pointer;border:none;display:inline-flex;align-items:center;gap:8px;text-decoration:none;}
    .btn-primary{background:var(--vert);color:#fff;} .btn-primary:hover{background:var(--vert-hover);}
    .btn-outline{background:#fff;border:1.5px solid var(--bordure);color:var(--texte);} .btn-outline:hover{border-color:var(--vert);color:var(--vert);}
</style>
@endpush

@section('content')
<div class="form-card">
    @php $isEdit = isset($service); @endphp
    <form action="{{ $isEdit ? route('admin.services.update',$service->idservice) : route('admin.services.store') }}" method="POST">
        @csrf
        @if($isEdit) @method('PUT') @endif

        <div class="form-grid">
            <div class="form-group full">
                <label>Intitulé du service <span class="req">*</span></label>
                <input type="text" name="intitule" value="{{ old('intitule',$service->intitule??'') }}" placeholder="Ex : SDPAA, Service courrier DRH..." class="{{ $errors->has('intitule')?'is-invalid':'' }}"/>
                @error('intitule')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Type <span class="req">*</span></label>
                <select name="type_service" class="{{ $errors->has('type_service')?'is-invalid':'' }}">
                    <option value="">— Sélectionner —</option>
                    @foreach(['DRH','Sous_direction','Service_rattache'] as $t)
                        <option value="{{ $t }}" {{ old('type_service',$service->type_service??'')===$t?'selected':'' }}>{{ str_replace('_',' ',$t) }}</option>
                    @endforeach
                </select>
                @error('type_service')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Localisation</label>
                <input type="text" name="localisation" value="{{ old('localisation',$service->localisation??'') }}" placeholder="Ex : Porte 17"/>
            </div>
            <div class="form-group full">
                <label>Chef du service</label>
                <input type="text" name="chef_service" value="{{ old('chef_service',$service->chef_service??'') }}" placeholder="Nom et prénom du responsable"/>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:16px;height:16px;"><path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v14a2 2 0 01-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/></svg>
                {{ $isEdit ? 'Enregistrer' : 'Créer le service' }}
            </button>
            <a href="{{ route('admin.services.index') }}" class="btn btn-outline">Annuler</a>
        </div>
    </form>
</div>
@endsection
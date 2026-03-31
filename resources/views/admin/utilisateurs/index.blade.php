@extends('layouts.nav')
@section('title','Gestion des utilisateurs')
@section('page-title','Gestion des utilisateurs')

@push('styles')
<style>
    .toolbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;flex-wrap:wrap;gap:10px;}
    .filters{background:#fff;border:1px solid var(--bordure);border-radius:12px;padding:1rem 1.2rem;margin-bottom:1.2rem;}
    .filters form{display:flex;flex-wrap:wrap;gap:10px;align-items:flex-end;}
    .f-group{display:flex;flex-direction:column;gap:4px;}
    .f-group label{font-size:0.7rem;font-weight:600;color:var(--muted);text-transform:uppercase;letter-spacing:0.06em;}
    .f-group input,.f-group select{height:36px;border:1px solid var(--bordure);border-radius:8px;padding:0 10px;font-size:0.82rem;font-family:'Source Sans 3',sans-serif;background:var(--creme);outline:none;color:var(--texte);}
    .f-group input[type=text]{width:200px;}
    .f-group input:focus,.f-group select:focus{border-color:var(--vert);}
    .btn{height:36px;padding:0 16px;border-radius:8px;font-size:0.82rem;font-weight:600;font-family:'Source Sans 3',sans-serif;cursor:pointer;border:none;display:inline-flex;align-items:center;gap:6px;text-decoration:none;}
    .btn-primary{background:var(--vert);color:#fff;} .btn-primary:hover{background:var(--vert-hover);}
    .btn-outline{background:#fff;border:1px solid var(--bordure);color:var(--texte);} .btn-outline:hover{border-color:var(--vert);color:var(--vert);}
    .btn-sm{height:28px;padding:0 10px;font-size:0.72rem;}
    .btn-danger{background:#fff;border:1px solid #f5c5c5;color:#c0392b;} .btn-danger:hover{background:#fff5f5;}
    .btn-success{background:#fff;border:1px solid #bbf7d0;color:#166534;} .btn-success:hover{background:#f0fdf4;}
    .btn svg{width:13px;height:13px;}
    .table-card{background:#fff;border:1px solid var(--bordure);border-radius:12px;overflow:hidden;}
    table{width:100%;border-collapse:collapse;font-size:0.8rem;}
    thead th{text-align:left;padding:0.65rem 0.9rem;color:var(--muted);font-weight:600;font-size:0.68rem;text-transform:uppercase;letter-spacing:0.06em;border-bottom:1px solid var(--bordure);background:#faf9f7;}
    tbody tr{border-bottom:1px solid #f5f2ec;} tbody tr:hover{background:#faf9f7;}
    tbody td{padding:0.65rem 0.9rem;vertical-align:middle;}
    .avatar{width:32px;height:32px;border-radius:50%;background:var(--vert);display:inline-flex;align-items:center;justify-content:center;font-size:0.7rem;font-weight:700;color:#fff;flex-shrink:0;}
    .user-cell{display:flex;align-items:center;gap:10px;}
    .user-info .name{font-weight:500;font-size:0.82rem;} .user-info .login{font-size:0.72rem;color:var(--muted);}
    .role-pill{font-size:0.65rem;font-weight:600;padding:2px 10px;border-radius:20px;}
    .role-Admin{background:#e3f2fd;color:#1565c0;}
    .role-Agent_courrier{background:#e8f5e9;color:#2e7d32;}
    .role-Agent_service{background:#fff3e0;color:#e65100;}
    .active-dot{width:8px;height:8px;border-radius:50%;display:inline-block;margin-right:5px;}
    .dot-on{background:#22c55e;} .dot-off{background:#ef4444;}
    .actions-cell{display:flex;gap:6px;}
    .pagination-wrap{padding:0.9rem 1.2rem;border-top:1px solid var(--bordure);display:flex;justify-content:space-between;align-items:center;font-size:0.78rem;color:var(--muted);}
</style>
@endpush

@section('content')
<div class="filters">
    <form method="GET">
        <div class="f-group">
            <label>Recherche</label>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Nom, prénom, login..."/>
        </div>
        <div class="f-group">
            <label>Rôle</label>
            <select name="role">
                <option value="">Tous</option>
                @foreach(['Admin','Agent_courrier','Agent_service'] as $r)
                    <option value="{{ $r }}" {{ request('role')===$r?'selected':'' }}>{{ str_replace('_',' ',$r) }}</option>
                @endforeach
            </select>
        </div>
        <div class="f-group">
            <label>Statut</label>
            <select name="statut">
                <option value="">Tous</option>
                <option value="1" {{ request('statut')==='1'?'selected':'' }}>Actif</option>
                <option value="0" {{ request('statut')==='0'?'selected':'' }}>Inactif</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg> Filtrer
        </button>
        <a href="{{ route('admin.utilisateurs.index') }}" class="btn btn-outline">Réinitialiser</a>
    </form>
</div>

<div class="toolbar">
    <span style="font-size:0.8rem;color:var(--muted);">{{ $utilisateurs->total() }} utilisateur(s)</span>
    <a href="{{ route('admin.utilisateurs.create') }}" class="btn btn-primary">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
        Nouvel utilisateur
    </a>
</div>

<div class="table-card">
    <table>
        <thead>
            <tr><th>Utilisateur</th><th>Contact</th><th>Rôle</th><th>Service</th><th>Statut</th><th>Actions</th></tr>
        </thead>
        <tbody>
            @forelse($utilisateurs as $u)
            <tr>
                <td>
                    <div class="user-cell">
                        <div class="avatar">{{ strtoupper(substr($u->prenom,0,1).substr($u->nom,0,1)) }}</div>
                        <div class="user-info">
                            <div class="name">{{ $u->prenom }} {{ $u->nom }}</div>
                            <div class="login">{{ $u->login }}</div>
                        </div>
                    </div>
                </td>
                <td>{{ $u->contact }}</td>
                <td><span class="role-pill role-{{ $u->role }}">{{ str_replace('_',' ',$u->role) }}</span></td>
                <td style="font-size:0.78rem;">{{ $u->service_aff }}</td>
                <td>
                    <span class="active-dot {{ $u->is_active ? 'dot-on' : 'dot-off' }}"></span>
                    {{ $u->is_active ? 'Actif' : 'Inactif' }}
                </td>
                <td>
                    <div class="actions-cell">
                        <a href="{{ route('admin.utilisateurs.edit',$u->id) }}" class="btn btn-outline btn-sm">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                            Modifier
                        </a>
                        <form action="{{ route('admin.utilisateurs.toggle',$u->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-sm {{ $u->is_active ? 'btn-danger' : 'btn-success' }}">
                                {{ $u->is_active ? 'Désactiver' : 'Activer' }}
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align:center;color:var(--muted);padding:2rem;">Aucun utilisateur trouvé</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="pagination-wrap">
        <span>Page {{ $utilisateurs->currentPage() }} / {{ $utilisateurs->lastPage() }}</span>
        {{ $utilisateurs->links('pagination::simple-tailwind') }}
    </div>
</div>
@endsection
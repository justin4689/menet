@extends('layouts.app')

@section('title', 'Connexion — MENET-FP Courriers')

@push('styles')
<style>
    .login-root {
        min-height: 100vh;
        display: flex;
    }

    /* ── PANNEAU GAUCHE ── */
    .login-left {
        width: 42%;
        background: var(--vert);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 3rem 2.5rem;
        position: relative;
        overflow: hidden;
    }
    .login-left::before {
        content: '';
        position: absolute;
        top: -80px; left: -80px;
        width: 320px; height: 320px;
        border-radius: 50%;
        border: 40px solid rgba(255,255,255,0.04);
    }
    .login-left::after {
        content: '';
        position: absolute;
        bottom: -60px; right: -60px;
        width: 250px; height: 250px;
        border-radius: 50%;
        border: 30px solid rgba(255,255,255,0.04);
    }

    .logo-wrap {
        background: #fff;
        border-radius: 16px;
        padding: 16px 20px;
        margin-bottom: 2rem;
        display: flex;
        align-items: center;
        gap: 14px;
        position: relative; z-index: 1;
    }
    .logo-wrap img { width: 68px; height: 68px; object-fit: contain; }
    .logo-ministry {
        font-size: 9px; font-weight: 600; color: var(--vert);
        letter-spacing: 0.08em; text-transform: uppercase;
        line-height: 1.4; max-width: 175px;
    }
    .logo-abbrev {
        font-size: 17px; font-weight: 700; color: var(--orange);
        letter-spacing: 0.04em; margin-top: 3px;
    }

    .left-title {
        font-family: 'Playfair Display', serif;
        font-size: 1.65rem; color: #fff;
        text-align: center; line-height: 1.4;
        margin-bottom: 0.6rem; font-weight: 600;
        position: relative; z-index: 1;
    }
    .left-divider {
        width: 48px; height: 3px;
        background: var(--orange); border-radius: 2px;
        margin: 1.2rem auto;
        position: relative; z-index: 1;
    }
    .left-sub {
        font-size: 0.83rem; color: rgba(255,255,255,0.6);
        text-align: center; line-height: 1.6; max-width: 260px;
        position: relative; z-index: 1;
    }

    .left-badges {
        display: flex; flex-direction: column; gap: 10px;
        width: 100%; max-width: 280px; margin-top: 1.8rem;
        position: relative; z-index: 1;
    }
    .badge-row {
        display: flex; align-items: center; gap: 10px;
        background: rgba(255,255,255,0.07);
        border: 1px solid rgba(255,255,255,0.1);
        border-radius: 10px; padding: 10px 14px;
    }
    .badge-icon {
        width: 32px; height: 32px; border-radius: 8px;
        background: rgba(212,100,10,0.25);
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }
    .badge-icon svg { width: 16px; height: 16px; }
    .badge-text { font-size: 0.77rem; color: rgba(255,255,255,0.7); line-height: 1.3; }
    .badge-text strong { color: #fff; font-weight: 600; display: block; font-size: 0.8rem; }

    /* ── PANNEAU DROIT ── */
    .login-right {
        flex: 1;
        display: flex; align-items: center; justify-content: center;
        padding: 3rem 2rem;
    }

    .login-card {
        background: #fff;
        border-radius: 20px;
        padding: 2.8rem 2.5rem;
        width: 100%; max-width: 400px;
        border: 1px solid rgba(0,0,0,0.08);
    }

    .card-tag {
        font-size: 0.73rem; font-weight: 600; color: var(--orange);
        text-transform: uppercase; letter-spacing: 0.12em;
        margin-bottom: 0.4rem;
    }
    .card-title {
        font-family: 'Playfair Display', serif;
        font-size: 1.7rem; font-weight: 700; color: #111;
        margin-bottom: 0.3rem; line-height: 1.2;
    }
    .card-sub {
        font-size: 0.82rem; color: var(--texte-muted);
        margin-bottom: 2rem;
    }

    /* Alertes */
    .alert {
        display: flex; align-items: flex-start; gap: 10px;
        padding: 10px 14px; border-radius: 8px;
        font-size: 0.8rem; margin-bottom: 1.2rem;
    }
    .alert svg { width: 16px; height: 16px; flex-shrink: 0; margin-top: 1px; }
    .alert-error  { background: #fff5f5; border: 1px solid #f5c5c5; color: #c0392b; }
    .alert-success{ background: #f0fdf4; border: 1px solid #bbf7d0; color: #166534; }

    /* Champs */
    .form-group { margin-bottom: 1.25rem; }
    .form-group label {
        display: block; font-size: 0.75rem; font-weight: 600;
        color: #444; text-transform: uppercase; letter-spacing: 0.07em;
        margin-bottom: 0.45rem;
    }
    .input-wrap { position: relative; }
    .input-wrap .input-icon {
        position: absolute; left: 14px; top: 50%;
        transform: translateY(-50%);
        width: 16px; height: 16px; color: #aaa; pointer-events: none;
    }
    .input-wrap input {
        width: 100%; height: 46px;
        border: 1.5px solid var(--bordure); border-radius: 10px;
        padding: 0 14px 0 42px;
        font-size: 0.9rem; font-family: 'Source Sans 3', sans-serif;
        color: var(--texte); background: var(--creme-card);
        transition: border-color 0.2s, background 0.2s;
        outline: none;
    }
    .input-wrap input:focus {
        border-color: var(--vert); background: #fff;
    }
    .input-wrap input.is-invalid { border-color: #e74c3c; }
    .input-wrap input::placeholder { color: #bbb; }
    .error-msg { font-size: 0.75rem; color: #e74c3c; margin-top: 4px; }

    .forgot { text-align: right; margin-top: 6px; }
    .forgot a { font-size: 0.77rem; color: var(--vert); text-decoration: none; font-weight: 500; }
    .forgot a:hover { text-decoration: underline; }

    /* Bouton */
    .btn-login {
        width: 100%; height: 48px;
        background: var(--vert); color: #fff;
        border: none; border-radius: 10px;
        font-size: 0.9rem; font-weight: 600;
        font-family: 'Source Sans 3', sans-serif;
        cursor: pointer; margin-top: 1.5rem;
        letter-spacing: 0.04em;
        display: flex; align-items: center; justify-content: center; gap: 8px;
        transition: background 0.2s;
    }
    .btn-login:hover { background: var(--vert-fonce); }
    .btn-login:active { transform: scale(0.99); }
    .btn-arrow {
        width: 28px; height: 28px;
        background: rgba(255,255,255,0.15); border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        margin-left: 4px;
    }
    .btn-arrow svg { width: 16px; height: 16px; }

    .card-footer {
        text-align: center; margin-top: 2rem;
        font-size: 0.7rem; color: #bbb;
        border-top: 1px solid #f0ece4; padding-top: 1.2rem;
        line-height: 1.6;
    }
    .card-footer strong { color: #999; }

    /* Responsive */
    @media (max-width: 768px) {
        .login-root { flex-direction: column; }
        .login-left { width: 100%; padding: 2.5rem 1.5rem; }
        .left-badges { display: none; }
    }
</style>
@endpush

@section('content')
<div class="login-root">

    {{-- ── PANNEAU GAUCHE ── --}}
    <div class="login-left">
        <div class="logo-wrap">
            <img src="{{ asset('images/menet-logo.jpeg') }}" alt="Logo MENET-FP"/>
            <div>
                <div class="logo-ministry">Ministère de l'Éducation Nationale<br/>Alphabétisation &amp; Formation Prof.</div>
                <div class="logo-abbrev">MENET-FP</div>
            </div>
        </div>

        <div class="left-title">Gestion des Courriers<br/>DRH</div>
        <div class="left-divider"></div>
        <div class="left-sub">Plateforme numérique de suivi et traitement des courriers administratifs</div>

        <div class="left-badges">
            <div class="badge-row">
                <div class="badge-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="#d4640a" stroke-width="2"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div class="badge-text">
                    <strong>Suivi en temps réel</strong>
                    Statut de chaque courrier visible instantanément
                </div>
            </div>
            <div class="badge-row">
                <div class="badge-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="#d4640a" stroke-width="2"><path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                </div>
                <div class="badge-text">
                    <strong>Accès sécurisé</strong>
                    Droits gérés par profil utilisateur (RBAC)
                </div>
            </div>
            <div class="badge-row">
                <div class="badge-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="#d4640a" stroke-width="2"><path d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <div class="badge-text">
                    <strong>Rapports &amp; bilans</strong>
                    Statistiques automatiques annuelles
                </div>
            </div>
        </div>
    </div>

    {{-- ── PANNEAU DROIT ── --}}
    <div class="login-right">
        <div class="login-card">
            <div class="card-tag">Connexion</div>
            <div class="card-title">Bienvenue</div>
            <div class="card-sub">Identifiez-vous pour accéder à la plateforme</div>

            {{-- Message de succès (ex: après déconnexion) --}}
            @if(session('success'))
                <div class="alert alert-success">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            {{-- Erreur d'authentification --}}
            @if($errors->has('auth'))
                <div class="alert alert-error">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    <span>{{ $errors->first('auth') }}</span>
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" novalidate>
                @csrf

                {{-- Login --}}
                <div class="form-group">
                    <label for="login">Identifiant (login)</label>
                    <div class="input-wrap">
                        <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/>
                            <circle cx="12" cy="7" r="4"/>
                        </svg>
                        <input
                            type="text"
                            id="login"
                            name="login"
                            value="{{ old('login') }}"
                            placeholder="Votre identifiant"
                            class="{{ $errors->has('login') ? 'is-invalid' : '' }}"
                            autocomplete="username"
                            required
                        />
                    </div>
                    @error('login')
                        <div class="error-msg">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Mot de passe --}}
                <div class="form-group">
                    <label for="mdp">Mot de passe</label>
                    <div class="input-wrap">
                        <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                            <path d="M7 11V7a5 5 0 0110 0v4"/>
                        </svg>
                        <input
                            type="password"
                            id="mdp"
                            name="mdp"
                            placeholder="••••••••"
                            class="{{ $errors->has('mdp') ? 'is-invalid' : '' }}"
                            autocomplete="current-password"
                            required
                        />
                    </div>
                    @error('mdp')
                        <div class="error-msg">{{ $message }}</div>
                    @enderror
                    <div class="forgot">
                        <a href="#">Mot de passe oublié ?</a>
                    </div>
                </div>

                <button type="submit" class="btn-login">
                    Se connecter
                    <div class="btn-arrow">
                        <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </div>
                </button>
            </form>

            <div class="card-footer">
                <strong>Direction des Ressources Humaines</strong><br/>
                Ministère de l'Éducation Nationale, de l'Alphabétisation,<br/>
                de l'Enseignement Technique et de la Formation Professionnelle
            </div>
        </div>
    </div>

</div>
@endsection

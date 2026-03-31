<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The field used for authentication.
     */
    public function username()
    {
        return 'login';
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nom',
        'prenom',
        'login',
        'mdp',
        'contact',
        'role',
        'service_aff',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'mdp',
        'remember_token',
    ];

    // Laravel auth utilise "password" par défaut — on le redirige vers mdp
    public function getAuthPassword(): string
    {
        return $this->mdp;
    }

    // Scopes utiles
    public function scopeActifs($query)
    {
        return $query->where('is_active', true);
    }

    // Helpers de rôle
    public function isAdmin(): bool          { return $this->role === 'Admin'; }
    public function isAgentCourrier(): bool  { return $this->role === 'Agent_courrier'; }
    public function isAgentService(): bool   { return $this->role === 'Agent_service'; }

    public function nomComplet(): string
    {
        return $this->prenom . ' ' . $this->nom;
    }
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'mdp' => 'hashed',
        ];
    }

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        return \Illuminate\Support\Str::of($this->nom)
            ->explode(' ')
            ->take(2)
            ->map(fn ($word) => \Illuminate\Support\Str::substr($word, 0, 1))
            ->implode('');
    }
}

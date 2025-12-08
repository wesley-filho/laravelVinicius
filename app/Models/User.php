<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    
    public function turmasMinistradas()
    {
        return $this->hasMany(Turma::class, 'professor_id');
    }
    
    public function notas()
    {
        return $this->hasMany(Nota::class, 'aluno_id');
    }
    
    public function isAdmin()
    {
        return $this->role === 'admin';
    }
    
    public function isProfessor()
    {
        return $this->role === 'professor';
    }
    
    public function isAluno()
    {
        return $this->role === 'aluno';
    }
}
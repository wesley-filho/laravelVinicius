<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nota extends Model
{
    use HasFactory;

    protected $fillable = ['valor', 'turma_id', 'aluno_id'];
    
    protected $casts = [
        'valor' => 'decimal:2'
    ];
    
    public function turma()
    {
        return $this->belongsTo(Turma::class);
    }
    
    public function aluno()
    {
        return $this->belongsTo(User::class, 'aluno_id');
    }
}
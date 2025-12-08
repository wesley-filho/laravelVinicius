<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller; // Certifique-se que esta linha existe
use App\Models\Nota;
use App\Models\Turma;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotaController extends Controller
{
    /**
     * Construtor - aplica middleware de autenticação
     */
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    /**
     * Exibe a lista de notas
     */
    public function index()
    {
        if (Auth::user()->isAdmin() || Auth::user()->isProfessor()) {
            $notas = Nota::with(['turma', 'aluno'])->get();
            return view('notas.index', compact('notas'));
        }
        
        $notas = Auth::user()->notas()->with('turma')->get();
        return view('aluno.notas', compact('notas'));
    }
    
    /**
     * Mostra o formulário para criar nova nota
     */
    public function create()
    {
        if (!Auth::user()->isAdmin() && !Auth::user()->isProfessor()) {
            abort(403, 'Acesso não autorizado.');
        }
        
        $turmas = Turma::all();
        $alunos = User::where('role', 'aluno')->get();
        
        return view('notas.create', compact('turmas', 'alunos'));
    }
    
    /**
     * Armazena uma nova nota no banco de dados
     */
    public function store(Request $request)
    {
        if (!Auth::user()->isAdmin() && !Auth::user()->isProfessor()) {
            abort(403, 'Acesso não autorizado.');
        }
        
        $request->validate([
            'valor' => 'required|numeric|min:0|max:100',
            'aluno_id' => 'required|exists:users,id',
            'turma_id' => 'required|exists:turmas,id'
        ]);
        
        Nota::create($request->all());
        
        return redirect()->route('notas.index')
            ->with('success', 'Nota lançada com sucesso!');
    }
    
    /**
     * Mostra o formulário para editar uma nota
     */
    public function edit(Nota $nota)
    {
        if (!Auth::user()->isAdmin() && !Auth::user()->isProfessor()) {
            abort(403, 'Acesso não autorizado.');
        }
        
        $turmas = Turma::all();
        $alunos = User::where('role', 'aluno')->get();
        
        return view('notas.edit', compact('nota', 'turmas', 'alunos'));
    }
    
    /**
     * Atualiza uma nota no banco de dados
     */
    public function update(Request $request, Nota $nota)
    {
        if (!Auth::user()->isAdmin() && !Auth::user()->isProfessor()) {
            abort(403, 'Acesso não autorizado.');
        }
        
        $request->validate([
            'valor' => 'required|numeric|min:0|max:100',
            'aluno_id' => 'required|exists:users,id',
            'turma_id' => 'required|exists:turmas,id'
        ]);
        
        $nota->update($request->all());
        
        return redirect()->route('notas.index')
            ->with('success', 'Nota atualizada com sucesso!');
    }
    
    /**
     * Remove uma nota do banco de dados
     */
    public function destroy(Nota $nota)
    {
        if (!Auth::user()->isAdmin() && !Auth::user()->isProfessor()) {
            abort(403, 'Acesso não autorizado.');
        }
        
        $nota->delete();
        
        return redirect()->route('notas.index')
            ->with('success', 'Nota excluída com sucesso!');
    }
}
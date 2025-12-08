<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller; // Certifique-se que esta linha existe
use App\Models\Turma;
use App\Models\Disciplina;
use App\Models\User;
use Illuminate\Http\Request;

class TurmaController extends Controller
{
    /**
     * Construtor - aplica middleware de admin a todas as ações
     */
    public function __construct()
    {
        $this->middleware('admin');
    }
    
    /**
     * Exibe a lista de turmas
     */
    public function index()
    {
        $turmas = Turma::with(['disciplina', 'professor'])->get();
        return view('admin.turmas.index', compact('turmas'));
    }
    
    /**
     * Mostra o formulário para criar nova turma
     */
    public function create()
    {
        $disciplinas = Disciplina::all();
        $professores = User::where('role', 'professor')->get();
        
        return view('admin.turmas.create', compact('disciplinas', 'professores'));
    }
    
    /**
     * Armazena uma nova turma no banco de dados
     */
    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'disciplina_id' => 'required|exists:disciplinas,id',
            'professor_id' => 'nullable|exists:users,id'
        ]);
        
        Turma::create($request->all());
        
        return redirect()->route('turmas.index')
            ->with('success', 'Turma criada com sucesso!');
    }
    
    /**
     * Mostra os detalhes de uma turma específica
     */
    public function show(Turma $turma)
    {
        return view('admin.turmas.show', compact('turma'));
    }
    
    /**
     * Mostra o formulário para editar uma turma
     */
    public function edit(Turma $turma)
    {
        $disciplinas = Disciplina::all();
        $professores = User::where('role', 'professor')->get();
        
        return view('admin.turmas.edit', compact('turma', 'disciplinas', 'professores'));
    }
    
    /**
     * Atualiza uma turma no banco de dados
     */
    public function update(Request $request, Turma $turma)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'disciplina_id' => 'required|exists:disciplinas,id',
            'professor_id' => 'nullable|exists:users,id'
        ]);
        
        $turma->update($request->all());
        
        return redirect()->route('turmas.index')
            ->with('success', 'Turma atualizada com sucesso!');
    }
    
    /**
     * Remove uma turma do banco de dados
     */
    public function destroy(Turma $turma)
    {
        $turma->delete();
        
        return redirect()->route('turmas.index')
            ->with('success', 'Turma excluída com sucesso!');
    }
}
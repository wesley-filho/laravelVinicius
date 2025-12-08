<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller; // Certifique-se que esta linha existe
use App\Models\Disciplina;
use Illuminate\Http\Request;

class DisciplinaController extends Controller
{
    /**
     * Construtor - aplica middleware de admin a todas as ações
     */
    public function __construct()
    {
        $this->middleware('admin');
    }
    
    /**
     * Exibe a lista de disciplinas
     */
    public function index()
    {
        $disciplinas = Disciplina::all();
        return view('admin.disciplinas.index', compact('disciplinas'));
    }
    
    /**
     * Mostra o formulário para criar nova disciplina
     */
    public function create()
    {
        return view('admin.disciplinas.create');
    }
    
    /**
     * Armazena uma nova disciplina no banco de dados
     */
    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:255|unique:disciplinas',
            'descricao' => 'nullable|string'
        ]);
        
        Disciplina::create($request->all());
        
        return redirect()->route('disciplinas.index')
            ->with('success', 'Disciplina criada com sucesso!');
    }
    
    /**
     * Mostra os detalhes de uma disciplina específica
     */
    public function show(Disciplina $disciplina)
    {
        return view('admin.disciplinas.show', compact('disciplina'));
    }
    
    /**
     * Mostra o formulário para editar uma disciplina
     */
    public function edit(Disciplina $disciplina)
    {
        return view('admin.disciplinas.edit', compact('disciplina'));
    }
    
    /**
     * Atualiza uma disciplina no banco de dados
     */
    public function update(Request $request, Disciplina $disciplina)
    {
        $request->validate([
            'nome' => 'required|string|max:255|unique:disciplinas,nome,' . $disciplina->id,
            'descricao' => 'nullable|string'
        ]);
        
        $disciplina->update($request->all());
        
        return redirect()->route('disciplinas.index')
            ->with('success', 'Disciplina atualizada com sucesso!');
    }
    
    /**
     * Remove uma disciplina do banco de dados
     */
    public function destroy(Disciplina $disciplina)
    {
        $disciplina->delete();
        
        return redirect()->route('disciplinas.index')
            ->with('success', 'Disciplina excluída com sucesso!');
    }
}
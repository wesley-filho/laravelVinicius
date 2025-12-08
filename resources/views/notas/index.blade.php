@extends('layouts.app')

@section('title', 'Notas')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Notas</h1>
    @if(Auth::user()->isAdmin() || Auth::user()->isProfessor())
        <a href="{{ route('notas.create') }}" class="btn btn-primary">Nova Nota</a>
    @endif
</div>

<table class="table table-striped">
    <thead>
        <tr>
            @if(Auth::user()->isAdmin() || Auth::user()->isProfessor())
                <th>Aluno</th>
            @endif
            <th>Turma</th>
            <th>Nota</th>
            <th>Status</th>
            @if(Auth::user()->isAdmin() || Auth::user()->isProfessor())
                <th>Ações</th>
            @endif
        </tr>
    </thead>
    <tbody>
        @foreach($notas as $nota)
        <tr>
            @if(Auth::user()->isAdmin() || Auth::user()->isProfessor())
                <td>{{ $nota->aluno->name }}</td>
            @endif
            <td>{{ $nota->turma->nome }}</td>
            <td>{{ $nota->valor }}</td>
            <td>
                @if($nota->valor >= 60)
                    <span class="badge bg-success">Aprovado</span>
                @elseif($nota->valor >= 40)
                    <span class="badge bg-warning">Recuperação</span>
                @else
                    <span class="badge bg-danger">Reprovado</span>
                @endif
            </td>
            @if(Auth::user()->isAdmin() || Auth::user()->isProfessor())
                <td>
                    <a href="{{ route('notas.edit', $nota) }}" class="btn btn-sm btn-warning">Editar</a>
                    <form action="{{ route('notas.destroy', $nota) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Tem certeza?')">Excluir</button>
                    </form>
                </td>
            @endif
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
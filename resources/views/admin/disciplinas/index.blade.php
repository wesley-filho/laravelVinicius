@extends('layouts.app')

@section('title', 'Disciplinas')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Disciplinas</h1>
    <a href="{{ route('disciplinas.create') }}" class="btn btn-primary">Nova Disciplina</a>
</div>

<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Descrição</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        @foreach($disciplinas as $disciplina)
        <tr>
            <td>{{ $disciplina->id }}</td>
            <td>{{ $disciplina->nome }}</td>
            <td>{{ $disciplina->descricao ? Str::limit($disciplina->descricao, 50) : 'Sem descrição' }}</td>
            <td>
                <a href="{{ route('disciplinas.edit', $disciplina) }}" class="btn btn-sm btn-warning">Editar</a>
                <form action="{{ route('disciplinas.destroy', $disciplina) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Tem certeza?')">Excluir</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
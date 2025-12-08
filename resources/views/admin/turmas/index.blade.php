@extends('layouts.app')

@section('title', 'Turmas')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Turmas</h1>
    <a href="{{ route('turmas.create') }}" class="btn btn-primary">Nova Turma</a>
</div>

<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Disciplina</th>
            <th>Professor</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        @foreach($turmas as $turma)
        <tr>
            <td>{{ $turma->id }}</td>
            <td>{{ $turma->nome }}</td>
            <td>{{ $turma->disciplina->nome }}</td>
            <td>{{ $turma->professor ? $turma->professor->name : 'Sem professor' }}</td>
            <td>
                <a href="{{ route('turmas.edit', $turma) }}" class="btn btn-sm btn-warning">Editar</a>
                <form action="{{ route('turmas.destroy', $turma) }}" method="POST" class="d-inline">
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
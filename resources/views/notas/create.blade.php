@extends('layouts.app')

@section('title', 'Nova Nota')

@section('content')
<h1 class="mb-4">Nova Nota</h1>

<form action="{{ route('notas.store') }}" method="POST">
    @csrf
    
    <div class="mb-3">
        <label for="aluno_id" class="form-label">Aluno *</label>
        <select class="form-control @error('aluno_id') is-invalid @enderror" 
                id="aluno_id" name="aluno_id" required>
            <option value="">Selecione um aluno</option>
            @foreach($alunos as $aluno)
                <option value="{{ $aluno->id }}" {{ old('aluno_id') == $aluno->id ? 'selected' : '' }}>
                    {{ $aluno->name }}
                </option>
            @endforeach
        </select>
        @error('aluno_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    
    <div class="mb-3">
        <label for="turma_id" class="form-label">Turma *</label>
        <select class="form-control @error('turma_id') is-invalid @enderror" 
                id="turma_id" name="turma_id" required>
            <option value="">Selecione uma turma</option>
            @foreach($turmas as $turma)
                <option value="{{ $turma->id }}" {{ old('turma_id') == $turma->id ? 'selected' : '' }}>
                    {{ $turma->nome }} ({{ $turma->disciplina->nome }})
                </option>
            @endforeach
        </select>
        @error('turma_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    
    <div class="mb-3">
        <label for="valor" class="form-label">Nota (0-100) *</label>
        <input type="number" step="0.01" min="0" max="100" 
               class="form-control @error('valor') is-invalid @enderror" 
               id="valor" name="valor" value="{{ old('valor') }}" required>
        @error('valor')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    
    <button type="submit" class="btn btn-primary">Salvar</button>
    <a href="{{ route('notas.index') }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection
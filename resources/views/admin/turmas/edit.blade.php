@extends('layouts.app')

@section('title', 'Editar Turma')

@section('content')
<h1 class="mb-4">Editar Turma</h1>

<form action="{{ route('turmas.update', $turma) }}" method="POST">
    @csrf
    @method('PUT')
    
    <div class="mb-3">
        <label for="nome" class="form-label">Nome *</label>
        <input type="text" class="form-control @error('nome') is-invalid @enderror" 
               id="nome" name="nome" value="{{ old('nome', $turma->nome) }}" required>
        @error('nome')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    
    <div class="mb-3">
        <label for="disciplina_id" class="form-label">Disciplina *</label>
        <select class="form-control @error('disciplina_id') is-invalid @enderror" 
                id="disciplina_id" name="disciplina_id" required>
            @foreach($disciplinas as $disciplina)
                <option value="{{ $disciplina->id }}" {{ $turma->disciplina_id == $disciplina->id ? 'selected' : '' }}>
                    {{ $disciplina->nome }}
                </option>
            @endforeach
        </select>
        @error('disciplina_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    
    <div class="mb-3">
        <label for="professor_id" class="form-label">Professor</label>
        <select class="form-control @error('professor_id') is-invalid @enderror" 
                id="professor_id" name="professor_id">
            <option value="">Sem professor</option>
            @foreach($professores as $professor)
                <option value="{{ $professor->id }}" {{ $turma->professor_id == $professor->id ? 'selected' : '' }}>
                    {{ $professor->name }}
                </option>
            @endforeach
        </select>
        @error('professor_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    
    <button type="submit" class="btn btn-primary">Atualizar</button>
    <a href="{{ route('turmas.index') }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection
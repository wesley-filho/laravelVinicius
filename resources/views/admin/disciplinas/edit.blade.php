@extends('layouts.app')

@section('title', 'Editar Disciplina')

@section('content')
<h1 class="mb-4">Editar Disciplina</h1>

<form action="{{ route('disciplinas.update', $disciplina) }}" method="POST">
    @csrf
    @method('PUT')
    
    <div class="mb-3">
        <label for="nome" class="form-label">Nome *</label>
        <input type="text" class="form-control @error('nome') is-invalid @enderror" 
               id="nome" name="nome" value="{{ old('nome', $disciplina->nome) }}" required>
        @error('nome')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    
    <div class="mb-3">
        <label for="descricao" class="form-label">Descrição</label>
        <textarea class="form-control @error('descricao') is-invalid @enderror" 
                  id="descricao" name="descricao" rows="3">{{ old('descricao', $disciplina->descricao) }}</textarea>
        @error('descricao')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    
    <button type="submit" class="btn btn-primary">Atualizar</button>
    <a href="{{ route('disciplinas.index') }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection
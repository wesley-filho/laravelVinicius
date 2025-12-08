@extends('layouts.app')

@section('title', 'Nova Disciplina')

@section('content')
<h1 class="mb-4">Nova Disciplina</h1>

<form action="{{ route('disciplinas.store') }}" method="POST">
    @csrf
    
    <div class="mb-3">
        <label for="nome" class="form-label">Nome *</label>
        <input type="text" class="form-control @error('nome') is-invalid @enderror" 
               id="nome" name="nome" value="{{ old('nome') }}" required>
        @error('nome')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    
    <div class="mb-3">
        <label for="descricao" class="form-label">Descrição</label>
        <textarea class="form-control @error('descricao') is-invalid @enderror" 
                  id="descricao" name="descricao" rows="3">{{ old('descricao') }}</textarea>
        @error('descricao')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    
    <button type="submit" class="btn btn-primary">Salvar</button>
    <a href="{{ route('disciplinas.index') }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection
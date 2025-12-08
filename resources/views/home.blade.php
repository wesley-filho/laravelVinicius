@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3>Dashboard</h3>
                </div>
                <div class="card-body">
                    <h4>Bem-vindo, {{ Auth::user()->name }}!</h4>
                    <p>Seu perfil: <strong>{{ ucfirst(Auth::user()->role) }}</strong></p>
                    
                    @if(Auth::user()->isAdmin())
                        <div class="alert alert-info">
                            <h5>Funções de Administrador:</h5>
                            <ul>
                                <li>Gerenciar Disciplinas</li>
                                <li>Gerenciar Turmas</li>
                                <li>Lançar Notas</li>
                            </ul>
                        </div>
                    @endif
                    
                    @if(Auth::user()->isProfessor())
                        <div class="alert alert-warning">
                            <h5>Funções de Professor:</h5>
                            <ul>
                                <li>Lançar Notas</li>
                                <li>Visualizar Turmas</li>
                            </ul>
                        </div>
                    @endif
                    
                    @if(Auth::user()->isAluno())
                        <div class="alert alert-success">
                            <h5>Funções de Aluno:</h5>
                            <ul>
                                <li>Visualizar Notas</li>
                                <li>Acompanhar Progresso</li>
                            </ul>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
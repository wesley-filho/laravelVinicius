@extends('layouts.app')

@section('title', 'Minhas Notas')

@section('content')
<div class="container mt-4">
    <div class="card">
        <div class="card-header">
            <h4 class="mb-0">Minhas Notas</h4>
        </div>
        <div class="card-body">
            @if($notas->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>Disciplina</th>
                                <th>Turma</th>
                                <th>Professor</th>
                                <th>Nota</th>
                                <th>Situação</th>
                                <th>Data</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($notas as $nota)
                            <tr>
                                <td>{{ $nota->turma->disciplina->nome }}</td>
                                <td>{{ $nota->turma->nome }}</td>
                                <td>
                                    @if($nota->turma->professor)
                                        {{ $nota->turma->professor->name }}
                                    @else
                                        <span class="text-muted">Sem professor</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-primary fs-6">
                                        {{ number_format($nota->valor, 1) }}
                                    </span>
                                </td>
                                <td>
                                    @if($nota->valor >= 70)
                                        <span class="badge bg-success">Aprovado</span>
                                    @elseif($nota->valor >= 40)
                                        <span class="badge bg-warning">Recuperação</span>
                                    @else
                                        <span class="badge bg-danger">Reprovado</span>
                                    @endif
                                </td>
                                <td>{{ $nota->created_at->format('d/m/Y') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- Estatísticas -->
                <div class="row mt-4">
                    <div class="col-md-4">
                        <div class="card text-white bg-info">
                            <div class="card-body text-center">
                                <h5>Média Geral</h5>
                                <h2>{{ number_format($notas->avg('valor'), 1) }}</h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card text-white bg-success">
                            <div class="card-body text-center">
                                <h5>Maior Nota</h5>
                                <h2>{{ number_format($notas->max('valor'), 1) }}</h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card text-white bg-primary">
                            <div class="card-body text-center">
                                <h5>Total de Disciplinas</h5>
                                <h2>{{ $notas->count() }}</h2>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Gráfico de notas (simples) -->
                <div class="mt-4">
                    <h5>Distribuição das Notas</h5>
                    <div class="progress" style="height: 30px;">
                        @php
                            $aprovados = $notas->where('valor', '>=', 70)->count();
                            $recuperacao = $notas->whereBetween('valor', [40, 69.9])->count();
                            $reprovados = $notas->where('valor', '<', 40)->count();
                            $total = $notas->count();
                        @endphp
                        
                        @if($aprovados > 0)
                        <div class="progress-bar bg-success" 
                             style="width: {{ ($aprovados/$total)*100 }}%"
                             title="Aprovados: {{ $aprovados }}">
                            {{ $aprovados }}
                        </div>
                        @endif
                        
                        @if($recuperacao > 0)
                        <div class="progress-bar bg-warning" 
                             style="width: {{ ($recuperacao/$total)*100 }}%"
                             title="Recuperação: {{ $recuperacao }}">
                            {{ $recuperacao }}
                        </div>
                        @endif
                        
                        @if($reprovados > 0)
                        <div class="progress-bar bg-danger" 
                             style="width: {{ ($reprovados/$total)*100 }}%"
                             title="Reprovados: {{ $reprovados }}">
                            {{ $reprovados }}
                        </div>
                        @endif
                    </div>
                    <div class="d-flex justify-content-between mt-2">
                        <small class="text-success">Aprovados (≥70)</small>
                        <small class="text-warning">Recuperação (40-69)</small>
                        <small class="text-danger">Reprovados (<40)</small>
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <div class="mb-3">
                        <i style="font-size: 4rem;">📚</i>
                    </div>
                    <h4>Nenhuma nota lançada</h4>
                    <p class="text-muted">Você ainda não tem notas cadastradas.</p>
                </div>
            @endif
        </div>
        <div class="card-footer">
            <div class="row">
                <div class="col-md-6">
                    <small class="text-muted">
                        <strong>Aluno:</strong> {{ Auth::user()->name }}
                    </small>
                </div>
                <div class="col-md-6 text-end">
                    <small class="text-muted">
                        Última atualização: {{ now()->format('d/m/Y H:i') }}
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
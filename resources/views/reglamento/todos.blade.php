@extends('reglamento.layout')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1><i class="fas fa-list me-2"></i>Todos los Reglamentos</h1>
            <p class="text-muted">Listado completo de todos los reglamentos publicados</p>
        </div>
        <div class="col-md-4">
            <select class="form-select" onchange="window.location.href=this.value">
                <option value="{{ route('reglamento.todos') }}?orden=recientes">Más Recientes</option>
                <option value="{{ route('reglamento.todos') }}?orden=antiguos" {{ $orden == 'antiguos' ? 'selected' : '' }}>Más Antiguos</option>
                <option value="{{ route('reglamento.todos') }}?orden=populares" {{ $orden == 'populares' ? 'selected' : '' }}>Más Populares</option>
                <option value="{{ route('reglamento.todos') }}?orden=alfabetico" {{ $orden == 'alfabetico' ? 'selected' : '' }}>Alfabético</option>
            </select>
        </div>
    </div>

    <div class="row">
        @forelse($reglamentos as $reglamento)
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card card-hover h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="badge bg-{{ $reglamento->categoria->color }}">{{ $reglamento->codigo }}</span>
                        @if($reglamento->destacado)
                            <i class="fas fa-star text-warning"></i>
                        @endif
                    </div>
                    <h5 class="card-title">{{ $reglamento->titulo }}</h5>
                    <p class="card-text text-muted small">{{ Str::limit($reglamento->resumen, 100) }}</p>
                    <div class="row text-center small text-muted mb-3">
                        <div class="col-6">
                            <i class="fas fa-calendar-alt me-1"></i>
                            {{ $reglamento->fecha_publicacion->format('d/m/Y') }}
                        </div>
                        <div class="col-6">
                            <i class="fas fa-eye me-1"></i>
                            {{ $reglamento->visualizaciones }}
                        </div>
                    </div>
                    <span class="badge bg-light text-dark">{{ $reglamento->categoria->nombre }}</span>
                </div>
                <div class="card-footer bg-transparent border-0">
                    <a href="{{ route('reglamento.show', $reglamento) }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-book-open me-1"></i>Ver Reglamento
                    </a>
                    @if($reglamento->tienePdf())
                    <a href="{{ $reglamento->url_pdf }}" class="btn btn-outline-danger btn-sm float-end" target="_blank">
                        <i class="fas fa-file-pdf"></i>
                    </a>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="alert alert-info text-center">
                <i class="fas fa-info-circle me-2"></i>
                No hay reglamentos publicados.
            </div>
        </div>
        @endforelse
    </div>
</div>
@endsection
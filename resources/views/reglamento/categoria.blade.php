@extends('reglamento.layout')

@section('content')
<div class="container">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('reglamento.index') }}">Inicio</a></li>
            <li class="breadcrumb-item active">{{ $categoria->nombre }}</li>
        </ol>
    </nav>

    <!-- Encabezado de Categoría -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-{{ $categoria->color }} text-white">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h1><i class="{{ $categoria->icono }} me-3"></i>{{ $categoria->nombre }}</h1>
                            <p class="mb-0 lead">{{ $categoria->descripcion }}</p>
                        </div>
                        <div class="col-md-4 text-end">
                            <h3>{{ $reglamentos->count() }} {{ Str::plural('Reglamento', $reglamentos->count()) }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Lista de Reglamentos -->
    <div class="row">
        @forelse($reglamentos as $reglamento)
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card card-hover h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="badge bg-{{ $categoria->color }}">{{ $reglamento->codigo }}</span>
                        @if($reglamento->destacado)
                            <i class="fas fa-star text-warning"></i>
                        @endif
                    </div>
                    <h5 class="card-title">{{ $reglamento->titulo }}</h5>
                    <p class="card-text text-muted">{{ Str::limit($reglamento->resumen, 120) }}</p>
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
                </div>
                <div class="card-footer bg-transparent border-0">
                    <div class="row">
                        <div class="col-8">
                            <a href="{{ route('reglamento.show', $reglamento) }}" class="btn btn-primary">
                                <i class="fas fa-book-open me-1"></i>Ver
                            </a>
                        </div>
                        @if($reglamento->tienePdf())
                        <div class="col-4">
                            <a href="{{ $reglamento->url_pdf }}" class="btn btn-outline-danger btn-sm" target="_blank">
                                <i class="fas fa-file-pdf"></i> PDF
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="alert alert-info text-center">
                <i class="fas fa-info-circle me-2"></i>
                No hay reglamentos publicados en esta categoría.
            </div>
        </div>
        @endforelse
    </div>
</div>
@endsection
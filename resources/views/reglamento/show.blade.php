@extends('reglamento.layout')

@section('content')
<div class="container">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('reglamento.index') }}">Inicio</a></li>
            <li class="breadcrumb-item"><a href="{{ route('reglamento.categoria', $reglamento->categoria) }}">{{ $reglamento->categoria->nombre }}</a></li>
            <li class="breadcrumb-item active">{{ $reglamento->codigo }}</li>
        </ol>
    </nav>

    <!-- Encabezado del Reglamento -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="d-flex align-items-center mb-3">
                                <span class="badge bg-{{ $reglamento->categoria->color }} me-3">{{ $reglamento->codigo }}</span>
                                @if($reglamento->destacado)
                                    <i class="fas fa-star text-warning" title="Reglamento destacado"></i>
                                @endif
                            </div>
                            <h1 class="display-6">{{ $reglamento->titulo }}</h1>
                            <p class="lead text-muted">{{ $reglamento->resumen }}</p>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6 class="card-title">Información</h6>
                                    <ul class="list-unstyled small">
                                        <li><strong>Categoría:</strong> {{ $reglamento->categoria->nombre }}</li>
                                        <li><strong>Versión:</strong> {{ $reglamento->version }}</li>
                                        <li><strong>Estado:</strong> 
                                            <span class="badge bg-success">{{ $reglamento->estado }}</span>
                                        </li>
                                        <li><strong>Publicado:</strong> {{ $reglamento->fecha_publicacion->format('d/m/Y') }}</li>
                                        @if($reglamento->fecha_vigencia)
                                        <li><strong>Vigencia:</strong> {{ $reglamento->fecha_vigencia->format('d/m/Y') }}</li>
                                        @endif
                                        <li><strong>Visualizaciones:</strong> {{ $reglamento->visualizaciones }}</li>
                                    </ul>
                                    @if($reglamento->tienePdf())
                                    <a href="{{ $reglamento->url_pdf }}" class="btn btn-danger btn-sm w-100" target="_blank">
                                        <i class="fas fa-file-pdf me-1"></i>Descargar PDF
                                    </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Contenido del Reglamento -->
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <h3>Contenido General</h3>
                    <div class="content-text">
                        {!! nl2br(e($reglamento->contenido)) !!}
                    </div>
                </div>
            </div>

            <!-- Artículos del Reglamento -->
            @if($articulos->count() > 0)
            <div class="card mt-4">
                <div class="card-body">
                    <h3>Artículos del Reglamento</h3>
                    <div class="row">
                        @foreach($articulos as $articulo)
                        <div class="col-12 mb-4">
                            <div class="card bg-light border-0">
                                <div class="card-body">
                                    <h5 class="card-title text-primary">
                                        {{ $articulo->numero_articulo }} - {{ $articulo->titulo }}
                                    </h5>
                                    <div class="card-text">
                                        {!! nl2br(e($articulo->contenido)) !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="col-md-4">
            <!-- Tags -->
            @if($reglamento->tags)
            <div class="card mb-4">
                <div class="card-body">
                    <h6 class="card-title">Tags</h6>
                    @foreach($reglamento->tags_array as $tag)
                        <span class="badge bg-secondary me-1 mb-1">#{{ trim($tag) }}</span>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Navegación Rápida -->
            @if($articulos->count() > 0)
            <div class="card mb-4">
                <div class="card-body">
                    <h6 class="card-title">Navegación Rápida</h6>
                    <div class="list-group list-group-flush">
                        @foreach($articulos as $articulo)
                        <a href="#articulo-{{ $articulo->id }}" class="list-group-item list-group-item-action py-2 border-0">
                            <small>{{ $articulo->numero_articulo }}</small><br>
                            <small class="text-muted">{{ Str::limit($articulo->titulo, 40) }}</small>
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            <!-- Reglamentos Relacionados -->
            @if($reglamentosRelacionados->count() > 0)
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Reglamentos Relacionados</h6>
                    <div class="list-group list-group-flush">
                        @foreach($reglamentosRelacionados as $relacionado)
                        <a href="{{ route('reglamento.show', $relacionado) }}" class="list-group-item list-group-item-action py-2 border-0">
                            <small class="text-primary">{{ $relacionado->codigo }}</small><br>
                            <small>{{ Str::limit($relacionado->titulo, 45) }}</small>
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Smooth scrolling para la navegación rápida
document.querySelectorAll('a[href^="#articulo-"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth'
            });
        }
    });
});
</script>
@endsection
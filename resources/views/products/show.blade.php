@extends('layouts.app')

@section('title', 'Ver Producto - Control Cambiario')
@section('header', 'Producto: ' . $product->name)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Información del Producto</h6>
                    <div>
                        <a href="{{ route('products.edit', $product) }}" class="btn btn-warning btn-sm">
                            <svg class="me-1" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            Editar
                        </a>
                        <a href="{{ route('products.index') }}" class="btn btn-secondary btn-sm">
                            <svg class="me-1" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                            Volver
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5 class="card-title">{{ $product->name }}</h5>
                            @if($product->description)
                            <p class="text-muted">{{ $product->description }}</p>
                            @endif

                            <div class="mb-3">
                                <strong>Categoría:</strong>
                                <span class="badge bg-primary">{{ $product->category->name }}</span>
                            </div>

                            <div class="mb-3">
                                <strong>Proveedor:</strong>
                                <span class="badge bg-info">{{ $product->supplier->name }}</span>
                            </div>

                            <div class="mb-3">
                                <strong>Estado:</strong>
                                @if($product->is_active)
                                    <span class="badge bg-success">Activo</span>
                                @else
                                    <span class="badge bg-danger">Inactivo</span>
                                @endif
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-6">
                                    <div class="card border-left-primary shadow h-100 py-2">
                                        <div class="card-body">
                                            <div class="row no-gutters align-items-center">
                                                <div class="col mr-2">
                                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                        Costo Base
                                                    </div>
                                                    <div class="h5 mb-0 font-weight-bold text-gray-800">${{ number_format($product->base_cost_usd, 2) }}</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-6">
                                    <div class="card border-left-success shadow h-100 py-2">
                                        <div class="card-body">
                                            <div class="row no-gutters align-items-center">
                                                <div class="col mr-2">
                                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                        Margen
                                                    </div>
                                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($product->profit_margin, 1) }}%</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-6">
                                    <div class="card border-left-warning shadow h-100 py-2">
                                        <div class="card-body">
                                            <div class="row no-gutters align-items-center">
                                                <div class="col mr-2">
                                                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                        Stock Mín
                                                    </div>
                                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $product->min_stock }}</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-6">
                                    <div class="card border-left-info shadow h-100 py-2">
                                        <div class="card-body">
                                            <div class="row no-gutters align-items-center">
                                                <div class="col mr-2">
                                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                        Stock Máx
                                                    </div>
                                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $product->max_stock }}</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Presentaciones -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Presentaciones</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($product->presentations as $presentation)
                        <div class="col-md-6 mb-3">
                            <div class="card border-left-secondary">
                                <div class="card-body">
                                    <h6 class="card-title">{{ $presentation->presentation_name }}</h6>

                                    @if($presentation->unit_weight_grams)
                                    <p class="card-text">
                                        <strong>Peso:</strong> {{ number_format($presentation->unit_weight_grams, 2) }} gramos
                                    </p>
                                    @endif

                                    @if($presentation->unit_volume_ml)
                                    <p class="card-text">
                                        <strong>Volumen:</strong> {{ number_format($presentation->unit_volume_ml, 2) }} ml
                                    </p>
                                    @endif

                                    <div class="row">
                                        <div class="col-6">
                                            <strong>Stock:</strong>
                                            <span class="badge {{ $presentation->stock_quantity <= $product->min_stock ? 'bg-danger' : 'bg-success' }}">
                                                {{ $presentation->stock_quantity }}
                                            </span>
                                        </div>
                                        <div class="col-6">
                                            @if($presentation->currentPrice)
                                            <strong>Precio:</strong>
                                            <span class="text-success fw-bold">
                                                Bs {{ number_format($presentation->currentPrice->sale_price_bs, 2) }}
                                            </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-lg-5">
            <!-- Estadísticas -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Estadísticas</h6>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-12 mb-3">
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $product->presentations->sum('stock_quantity') }}</div>
                            <div class="text-xs font-weight-bold text-uppercase mb-1">Total en Stock</div>
                        </div>

                        <div class="col-6">
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $product->presentations->count() }}</div>
                            <div class="text-xs font-weight-bold text-uppercase mb-1">Presentaciones</div>
                        </div>

                        <div class="col-6">
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $product->presentations->where('stock_quantity', '<=', $product->min_stock)->count() }}
                            </div>
                            <div class="text-xs font-weight-bold text-uppercase mb-1">Stock Bajo</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Acciones Rápidas -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Acciones</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('products.edit', $product) }}" class="btn btn-warning">
                            <svg class="me-2" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            Editar Producto
                        </a>

                        <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar este producto? Esta acción no se puede deshacer.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger w-100">
                                <svg class="me-2" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                                Eliminar Producto
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.border-left-primary {
    border-left: 0.25rem solid #0d6efd !important;
}
.border-left-success {
    border-left: 0.25rem solid #198754 !important;
}
.border-left-warning {
    border-left: 0.25rem solid #ffc107 !important;
}
.border-left-info {
    border-left: 0.25rem solid #0dcaf0 !important;
}
.border-left-secondary {
    border-left: 0.25rem solid #6c757d !important;
}
</style>
@endsection

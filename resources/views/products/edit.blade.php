@extends('layouts.app')

@section('title', 'Editar Producto - Control Cambiario')
@section('header', 'Editar Producto')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-xl-10 col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Editar Producto: {{ $product->name }}</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('products.update', $product) }}" method="POST" id="productForm">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Nombre del Producto <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $product->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="description" class="form-label">Descripción</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3">{{ old('description', $product->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="category_id" class="form-label">Categoría <span class="text-danger">*</span></label>
                                    <select class="form-select @error('category_id') is-invalid @enderror" id="category_id" name="category_id" required>
                                        <option value="">Seleccionar categoría</option>
                                        @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('category_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="supplier_id" class="form-label">Proveedor <span class="text-danger">*</span></label>
                                    <select class="form-select @error('supplier_id') is-invalid @enderror" id="supplier_id" name="supplier_id" required>
                                        <option value="">Seleccionar proveedor</option>
                                        @foreach($suppliers as $supplier)
                                        <option value="{{ $supplier->id }}" {{ old('supplier_id', $product->supplier_id) == $supplier->id ? 'selected' : '' }}>{{ $supplier->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('supplier_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="base_cost_usd" class="form-label">Costo Base (USD) <span class="text-danger">*</span></label>
                                    <input type="number" step="0.01" class="form-control @error('base_cost_usd') is-invalid @enderror" id="base_cost_usd" name="base_cost_usd" value="{{ old('base_cost_usd', $product->base_cost_usd) }}" required>
                                    @error('base_cost_usd')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="profit_margin" class="form-label">Margen de Ganancia (%) <span class="text-danger">*</span></label>
                                    <input type="number" step="0.01" class="form-control @error('profit_margin') is-invalid @enderror" id="profit_margin" name="profit_margin" value="{{ old('profit_margin', $product->profit_margin) }}" required>
                                    @error('profit_margin')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="min_stock" class="form-label">Stock Mínimo <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control @error('min_stock') is-invalid @enderror" id="min_stock" name="min_stock" value="{{ old('min_stock', $product->min_stock) }}" required>
                                    @error('min_stock')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="max_stock" class="form-label">Stock Máximo <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control @error('max_stock') is-invalid @enderror" id="max_stock" name="max_stock" value="{{ old('max_stock', $product->max_stock) }}" required>
                                    @error('max_stock')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">
                                    Producto activo
                                </label>
                            </div>
                        </div>

                        <!-- Presentaciones -->
                        <div class="card border-primary mb-4">
                            <div class="card-header bg-primary text-white">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0">Presentaciones del Producto</h6>
                                    <button type="button" class="btn btn-light btn-sm" id="addPresentation">
                                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                        </svg>
                                        Agregar Presentación
                                    </button>
                                </div>
                            </div>
                            <div class="card-body">
                                <div id="presentationsContainer">
                                    <!-- Presentaciones existentes -->
                                    @foreach($product->presentations as $index => $presentation)
                                    <div class="presentation-item border rounded p-3 mb-3" data-index="{{ $index }}">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <h6 class="mb-0">Presentación {{ $index + 1 }}</h6>
                                            <button type="button" class="btn btn-outline-danger btn-sm remove-presentation" data-index="{{ $index }}">
                                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <label class="form-label">Nombre de Presentación <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="presentations[{{ $index }}][presentation_name]" value="{{ old('presentations.' . $index . '.presentation_name', $presentation->presentation_name) }}" required>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">Peso (gramos)</label>
                                                <input type="number" step="0.01" class="form-control" name="presentations[{{ $index }}][unit_weight_grams]" value="{{ old('presentations.' . $index . '.unit_weight_grams', $presentation->unit_weight_grams) }}">
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">Volumen (ml)</label>
                                                <input type="number" step="0.01" class="form-control" name="presentations[{{ $index }}][unit_volume_ml]" value="{{ old('presentations.' . $index . '.unit_volume_ml', $presentation->unit_volume_ml) }}">
                                            </div>
                                            <div class="col-md-2">
                                                <label class="form-label">Stock <span class="text-danger">*</span></label>
                                                <input type="number" class="form-control" name="presentations[{{ $index }}][stock_quantity]" value="{{ old('presentations.' . $index . '.stock_quantity', $presentation->stock_quantity) }}" required>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('products.index') }}" class="btn btn-secondary">Cancelar</a>
                            <button type="submit" class="btn btn-primary">Actualizar Producto</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let presentationCount = {{ $product->presentations->count() }};

    function addPresentation(presentationData = null) {
        const container = document.getElementById('presentationsContainer');
        const index = presentationCount++;

        const presentationHtml = `
            <div class="presentation-item border rounded p-3 mb-3" data-index="${index}">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="mb-0">Presentación ${index + 1}</h6>
                    <button type="button" class="btn btn-outline-danger btn-sm remove-presentation" data-index="${index}">
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                    </button>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <label class="form-label">Nombre de Presentación <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="presentations[${index}][presentation_name]" value="${presentationData ? presentationData.presentation_name : ''}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Peso (gramos)</label>
                        <input type="number" step="0.01" class="form-control" name="presentations[${index}][unit_weight_grams]" value="${presentationData ? presentationData.unit_weight_grams || '' : ''}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Volumen (ml)</label>
                        <input type="number" step="0.01" class="form-control" name="presentations[${index}][unit_volume_ml]" value="${presentationData ? presentationData.unit_volume_ml || '' : ''}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Stock <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" name="presentations[${index}][stock_quantity]" value="${presentationData ? presentationData.stock_quantity : '0'}" required>
                    </div>
                </div>
            </div>
        `;

        container.insertAdjacentHTML('beforeend', presentationHtml);
    }

    // Event listener para agregar presentaciones
    document.getElementById('addPresentation').addEventListener('click', function() {
        addPresentation();
    });

    // Event delegation para eliminar presentaciones
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-presentation') || e.target.closest('.remove-presentation')) {
            const index = e.target.closest('.remove-presentation').dataset.index;
            const presentationItem = document.querySelector(`.presentation-item[data-index="${index}"]`);
            if (presentationItem) {
                presentationItem.remove();
            }
        }
    });
});
</script>
@endsection

@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Detalles de la Categoría</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-3">
                            <strong>ID:</strong>
                        </div>
                        <div class="col-sm-9">
                            {{ $category->id }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-3">
                            <strong>Nombre:</strong>
                        </div>
                        <div class="col-sm-9">
                            {{ $category->name }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-3">
                            <strong>Slug:</strong>
                        </div>
                        <div class="col-sm-9">
                            {{ $category->slug }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-3">
                            <strong>Descripción:</strong>
                        </div>
                        <div class="col-sm-9">
                            {{ $category->description }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-3">
                            <strong>Creado:</strong>
                        </div>
                        <div class="col-sm-9">
                            {{ $category->created_at }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-3">
                            <strong>Actualizado:</strong>
                        </div>
                        <div class="col-sm-9">
                            {{ $category->updated_at }}
                        </div>
                    </div>
                    <a href="{{ route('categories.index') }}" class="btn btn-secondary">Volver</a>
                    <a href="{{ route('categories.edit', $category) }}" class="btn btn-warning">Editar</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-8">

        <div class="card shadow">

            <div class="card-header bg-warning">
                <h4 class="mb-0">Editar Vehículo</h4>
            </div>

            <div class="card-body">

                <form action="{{ route('vehiculos.update', $vehiculo->id) }}" method="POST">

                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Placa</label>
                        <input type="text"
                               name="placa"
                               class="form-control"
                               value="{{ $vehiculo->placa }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Marca</label>
                        <input type="text"
                               name="marca"
                               class="form-control"
                               value="{{ $vehiculo->marca }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Modelo</label>
                        <input type="text"
                               name="modelo"
                               class="form-control"
                               value="{{ $vehiculo->modelo }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Color</label>
                        <input type="text"
                               name="color"
                               class="form-control"
                               value="{{ $vehiculo->color }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Año</label>
                        <input type="number"
                               name="anio"
                               class="form-control"
                               value="{{ $vehiculo->anio }}">
                    </div>

                    <button type="submit" class="btn btn-success">
                        Actualizar
                    </button>

                    <a href="{{ route('vehiculos.index') }}" class="btn btn-secondary">
                        Volver
                    </a>

                </form>

            </div>
        </div>

    </div>
</div>

@endsection

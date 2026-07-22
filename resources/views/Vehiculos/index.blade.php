@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Lista de Vehículos</h2>

    <a href="{{ route('vehiculos.create') }}" class="btn btn-primary">
        + Nuevo Vehículo
    </a>
</div>

<div class="card shadow">
    <div class="card-body">

        <table class="table table-bordered table-hover">

            <thead class="table-dark">
                <tr>
                    <th>Placa</th>
                    <th>Marca</th>
                    <th>Modelo</th>
                    <th>Color</th>
                    <th>Año</th>
                    <th width="200">Acciones</th>
                </tr>
            </thead>

            <tbody>

                @forelse($vehiculos as $vehiculo)

                <tr>
                    <td>{{ $vehiculo->placa }}</td>
                    <td>{{ $vehiculo->marca }}</td>
                    <td>{{ $vehiculo->modelo }}</td>
                    <td>{{ $vehiculo->color }}</td>
                    <td>{{ $vehiculo->anio }}</td>

                    <td>

                        <a href="{{ route('vehiculos.edit', $vehiculo->id) }}"
                           class="btn btn-warning btn-sm">
                            Editar
                        </a>

                        <form action="{{ route('vehiculos.destroy', $vehiculo->id) }}"
                              method="POST"
                              class="d-inline">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('¿Eliminar vehículo?')">
                                Eliminar
                            </button>

                        </form>

                    </td>
                </tr>

                @empty

                <tr>
                    <td colspan="6" class="text-center">
                        No hay vehículos registrados
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>
</div>

@endsection
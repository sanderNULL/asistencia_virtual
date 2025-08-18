@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Lista de Medicos</h1>

        <a href="{{ route('medicos.create') }}">
            <button type="button" class="btn btn-primary">Agregar</button>
        </a>

        <table class="table table-striped table-hover">
            <thead>
                <th>Id</th>
                <th>Nombre</th>
                <th>Especialidad</th>
                <th>Teléfono</th>
                <th>Email</th>
            </thead>
            @foreach ($medicos as $medicos) {{-- Recorre la colección de médicos --}}
                <tr>
                    <td>{{ $medicos->id }}</td>
                    <td>{{ $medicos->nombre }}</td>
                    <td>{{ $medicos->especialidad }}</td>
                    <td>{{ $medicos->telefono }}</td>
                    <td>{{ $medicos->email }}</td>
                    <td>
                        <a href="{{ route('medicos.show', $medicos->id) }}" class="btn btn-info btn-sm">Ver</a>
                        <a href="{{ route('medicos.edit', $medicos->id) }}" class="btn btn-warning btn-sm">Editar</a>
                        <form action="{{ route('medicos.destroy', $medicos->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro que deseas eliminar este material?')">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
@endsection
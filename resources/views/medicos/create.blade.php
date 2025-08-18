@extends('layouts.app')

@section('content')
    <div class="container">

        <div class="card">
            <form action="{{ route('medicos.store') }}" method="POST">
                @csrf
                <div class="card-header">
                    <h5 class="card-title">Agregar nuevo médico</h5>
                </div>
                <div class="card-body">

                    <div class="mb-3 row">
                        <label for="inputNombre" class="col-sm-2 col-form-label">Nombre</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="inputNombre" name="nombre">
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="inputEspecialidad" class="col-sm-2 col-form-label">Especialidad</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="inputEspecialidad" name="especialidad">
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="inputTelefono" class="col-sm-2 col-form-label">Teléfono</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="inputTelefono" name="telefono">
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="inputEmail" class="col-sm-2 col-form-label">Email</label>
                        <div class="col-sm-10">
                            <input type="email" class="form-control" id="inputEmail" name="email">
                        </div>
                    </div>

                </div>
                <div class="card-footer text-end">
                    <a href="{{ route('medicos.index') }}" class="btn btn-primary">Lista</a>
                    <button class="btn btn-primary" type="submit">Guardar</button>
                </div>
          </form>
        </div>

    </div>
@endsection
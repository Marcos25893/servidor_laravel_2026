<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <h2>Incidencias</h2>
        <!-- Button trigger modal -->
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#nuevaIncidenciaModal">
            Nueva
        </button>

        <table class="table table-bordered">
            <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Latitud</th>
                <th scope="col">Longitud</th>
                <th scope="col">Ciudad</th>
                <th scope="col">Direccion</th>
                <th scope="col">Estado</th>
                <th scope="col">Descripcion</th>
                <th scope="col">Acciones</th>
            </tr>
            </thead>
            <tbody>
            @foreach($incidencias as $incidencia)
            <tr>
                <td>{{$incidencia->id}}</td>
                <td>{{$incidencia->latitud}}</td>
                <td>{{$incidencia->longitud}}</td>
                <td>{{$incidencia->ciudad}}</td>
                <td>{{$incidencia->direccion}}</td>
                <td>{{$incidencia->estado}}</td>
                <td>{{$incidencia->descripcion}}</td>
                <td>
                    <a href="{{route('incidencias.delete', $incidencia->id)}}" class="btn btn-danger m-1">Eliminar</a>
                    <a href="{{route('incidencias.show', $incidencia->id)}}" class="btn btn-success m-1">Ver</a>
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>

    </div>


<!---------------Modal ----------->
    <!-- Modal -->
    <div class="modal fade" id="nuevaIncidenciaModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Nueva Incidencia</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">

                    <form action="{{route("incidencias.store")}}" method="POST" id="nuevaIncidenciaForm" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Latitud</label>
                            <input type="text" class="form-control" name="latitud" placeholder="101.2565655">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Longitud</label>
                            <input type="text" class="form-control" name="longitud" placeholder="101.2565655">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Ciudad</label>
                            <input type="text" class="form-control" name="ciudad" placeholder="Mojácar">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Dirección</label>
                            <input type="text" class="form-control" name="direccion" placeholder="C/ Luz 13">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Descripción</label>
                            <textarea class="form-control" name="descripcion" rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Imagen</label>
                            <input type="file" class="form-control" name="imagen">
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-primary" form="nuevaIncidenciaForm">Guardar</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

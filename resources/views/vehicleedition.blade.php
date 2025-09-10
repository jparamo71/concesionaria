<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body class="bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] flex p-6 lg:p-8 items-center lg:justify-center min-h-screen flex-col">
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">TOYOTA</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#">Clientes</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/vehicles">Vehiculos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link disabled" href="#">Cotizaciones</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>


    <div class="container">
        <h2 class="mb-3">Modificación de datos de vehículo</h2>
        <form method="post" action="{{ route('vehicle.update', $vehicle->id) }}">
            @csrf
            @method('PUT')
            <div class="row mb-3">
                <div class="col">
                    <label class="form-label">VIN</label>
                    <input type="text" class="form-control" name="vin" value="{{ old('vin', $vehicle->vin) }}" />
                </div>
            </div>
            <div class="row mb-3">
                <div class="col">
                    <label class="form-label">Marca</label>
                    <input type="text" class="form-control" name="marca" value="{{ old('marca', $vehicle->marca) }}" />
                </div>
            </div>
            <div class="row mb-3">
                <div class="col">
                    <label class="form-label">Modelo</label>
                    <input type="text" class="form-control" name="modelo" value="{{ old('modelo', $vehicle->modelo) }}" />
                </div>
            </div>
            <div class="row mb-3">
                <div class="col">
                    <label class="form-label">Año</label>
                    <input type="number" class="form-control" name="anio" value="{{ old('anio', $vehicle->anio) }}" />
                </div>
            </div>
            <div class="d-flex justify-content-evenly">
                <button type="submit" class="btn btn-success">Aplicar cambios</button>
                <button type="button" class="btn btn-secondary">Cancelar</button>
            </div>
        </form>


    </div>
</body>

</html>
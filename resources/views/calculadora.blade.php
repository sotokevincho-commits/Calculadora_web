<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora Web</title>
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body>
    <h2>Calculadora Web Laravel</h2>

<form action="{{ route('calculadora.calcular') }}" method="POST">
    @csrf

    <label for="valor1">Primer número:</label>
    <input type="number" step="any" name="valor1" id="valor1" value="{{ old('valor1', $valor1 ?? '') }}" required>

    <label for="valor2">Segundo número:</label>
    <input type="number" step="any" name="valor2" id="valor2" value="{{ old('valor2', $valor2 ?? '') }}" required>

    <label for="operacion">Operación:</label>
    <select name="operacion" id="operacion" required>
        <option value="">Seleccione...</option>
        <option value="sumar" {{ old('operacion', $operacion ?? '') == 'sumar' ? 'selected' : '' }}>Suma</option>
        <option value="restar" {{ old('operacion', $operacion ?? '') == 'restar' ? 'selected' : '' }}>Resta</option>
        <option value="multiplicar" {{ old('operacion', $operacion ?? '') == 'multiplicar' ? 'selected' : '' }}>Multiplicación</option>
        <option value="dividir" {{ old('operacion', $operacion ?? '') == 'dividir' ? 'selected' : '' }}>División</option>
    </select>

    <button type="submit">Calcular</button>
</form>

@if ($errors->any())
    <div class="alert">
        @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

@if (isset($resultado))
    <div class="resultado">
        Resultado: {{ $resultado }}
    </div>
@endif
</body>
</html>

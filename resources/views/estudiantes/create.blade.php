
<h2>Crear Nuevo Estudiante</h2>

<form action="{{ route('estudiantes.store') }}" method="POST">
    @csrf
    
    @if ($errors->any())
        <div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div>
        <label for="nombre">Nombre:</label>
        <input type="text" name="nombre" id="nombre" value="{{ old('nombre') }}" required>
    </div>
    
    <div>
        <label for="apellido">Apellido:</label>
        <input type="text" name="apellido" id="apellido" value="{{ old('apellido') }}" required>
    </div>
    
    <div>
        <label for="email">Email:</label>
        <input type="email" name="email" id="email" value="{{ old('email') }}" required>
    </div>
    
    <div>
        <label for="codigo_estudiante">Código de Estudiante:</label>
        <input type="text" name="codigo_estudiante" id="codigo_estudiante" value="{{ old('codigo_estudiante') }}" required>
    </div>

    <button type="submit">Guardar Estudiante</button>
    <a href="{{ route('estudiantes.index') }}">Cancelar</a>
</form>
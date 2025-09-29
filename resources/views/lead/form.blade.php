@extends('layouts.app')

@section('title', 'Formulario de Leads - Politécnico')

@section('content')
<div class="container">
    <div class="logo">
        <h1>POLITÉCNICO</h1>
        <p>Formulario de Registro</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <form id="leadForm" action="{{ route('lead.store') }}" method="POST">
        @csrf
        
        <div class="form-group">
            <label for="firstname">Nombre <span class="required">*</span></label>
            <input type="text" class="form-control" id="firstname" name="firstname" 
                   value="{{ old('firstname') }}" placeholder="Ingresa tu nombre" required>
            @error('firstname')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="lastname">Apellido <span class="required">*</span></label>
            <input type="text" class="form-control" id="lastname" name="lastname" 
                   value="{{ old('lastname') }}" placeholder="Ingresa tu apellido" required>
            @error('lastname')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="email">Email <span class="required">*</span></label>
            <input type="email" class="form-control" id="email" name="email" 
                   value="{{ old('email') }}" placeholder="ejemplo@correo.com" required>
            @error('email')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="mobilephone">Número de celular <span class="required">*</span></label>
            <input type="tel" class="form-control" id="mobilephone" name="mobilephone" 
                   value="{{ old('mobilephone') }}" placeholder="3001234567" required>
            @error('mobilephone')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="departamento">Departamento <span class="required">*</span></label>
            <select class="form-control" id="departamento" name="departamento" required>
                <option value="">Selecciona un departamento</option>
                @foreach($departamentos as $departamento)
                    <option value="{{ $departamento['code'] }}" {{ old('departamento') == $departamento['code'] ? 'selected' : '' }}>
                        {{ $departamento['label'] }}
                    </option>
                @endforeach
            </select>
            @error('departamento')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="ciudad">Ciudad <span class="required">*</span></label>
            <select class="form-control" id="ciudad" name="ciudad" required disabled>
                <option value="">Selecciona una ciudad</option>
            </select>
            @error('ciudad')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="tipo_documento">Tipo de documento <span class="required">*</span></label>
            <select class="form-control" id="tipo_documento" name="tipo_documento" required>
                <option value="">Selecciona el tipo de documento</option>
                @foreach($tipos_documento as $tipo)
                    <option value="{{ $tipo['code'] }}" {{ old('tipo_documento') == $tipo['code'] ? 'selected' : '' }}>
                        {{ $tipo['label'] }}
                    </option>
                @endforeach
            </select>
            @error('tipo_documento')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="numero_documento">Número de documento <span class="required">*</span></label>
            <input type="text" class="form-control" id="numero_documento" name="numero_documento" 
                   value="{{ old('numero_documento') }}" placeholder="Número de documento" required>
            @error('numero_documento')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="Tprograma">Tipo de programa <span class="required">*</span></label>
            <select class="form-control" id="Tprograma" name="Tprograma" required>
                <option value="">Selecciona el tipo de programa</option>
                @foreach($tipos_programa as $tipo)
                    <option value="{{ $tipo['code'] }}" {{ old('Tprograma') == $tipo['code'] ? 'selected' : '' }}>
                        {{ $tipo['label'] }}
                    </option>
                @endforeach
            </select>
            @error('Tprograma')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="modalidad">Modalidad <span class="required">*</span></label>
            <select class="form-control" id="modalidad" name="modalidad" required disabled>
                <option value="">Selecciona una modalidad</option>
            </select>
            @error('modalidad')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="sede">Sede <span class="required">*</span></label>
            <select class="form-control" id="sede" name="sede" required>
                <option value="">Selecciona una sede</option>
                @foreach($sedes as $sede)
                    <option value="{{ $sede['code'] }}" {{ old('sede') == $sede['code'] ? 'selected' : '' }}>
                        {{ $sede['label'] }}
                    </option>
                @endforeach
            </select>
            @error('sede')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="programa">Programa <span class="required">*</span></label>
            <select class="form-control" id="programa" name="programa" required>
                <option value="">Selecciona un programa</option>
                @foreach($programas as $programa)
                    <option value="{{ $programa['code'] }}" {{ old('programa') == $programa['code'] ? 'selected' : '' }}>
                        {{ $programa['label'] }}
                    </option>
                @endforeach
            </select>
            @error('programa')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="contacto_preferido">Contacto preferido <span class="required">*</span></label>
            <select class="form-control" id="contacto_preferido" name="contacto_preferido" required>
                <option value="">Selecciona el método de contacto</option>
                <option value="correo_electronico" {{ old('contacto_preferido') == 'correo_electronico' ? 'selected' : '' }}>Correo electrónico</option>
                <option value="cualquiera" {{ old('contacto_preferido') == 'cualquiera' ? 'selected' : '' }}>Cualquiera</option>
                <option value="llamada" {{ old('contacto_preferido') == 'llamada' ? 'selected' : '' }}>Llamada</option>
                <option value="redes_sociales" {{ old('contacto_preferido') == 'redes_sociales' ? 'selected' : '' }}>Redes Sociales</option>
                <option value="whatsapp" {{ old('contacto_preferido') == 'whatsapp' ? 'selected' : '' }}>WhatsApp</option>
            </select>
            @error('contacto_preferido')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="checkbox-group">
            <input type="checkbox" id="tratamiento_datos" name="tratamiento_datos" value="1" 
                   {{ old('tratamiento_datos') ? 'checked' : '' }} required>
            <label for="tratamiento_datos">
                Acepto el <a href="#" target="_blank">tratamiento de datos personales</a> <span class="required">*</span>
            </label>
        </div>
        @error('tratamiento_datos')
            <div class="error-text">{{ $message }}</div>
        @enderror

        <div class="checkbox-group">
            <input type="checkbox" id="acepta_terminos" name="acepta_terminos" value="1" 
                   {{ old('acepta_terminos') ? 'checked' : '' }} required>
            <label for="acepta_terminos">
                Acepto los <a href="#" target="_blank">términos y condiciones</a> <span class="required">*</span>
            </label>
        </div>
        @error('acepta_terminos')
            <div class="error-text">{{ $message }}</div>
        @enderror

        <button type="submit" class="btn" id="submitBtn">
            ENVIAR
        </button>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const departamentoSelect = document.getElementById('departamento');
    const ciudadSelect = document.getElementById('ciudad');
    const tipoProgramaSelect = document.getElementById('Tprograma');
    const modalidadSelect = document.getElementById('modalidad');
    const submitBtn = document.getElementById('submitBtn');
    const form = document.getElementById('leadForm');

    // Función para mostrar loading en select
    function showLoading(select, message = 'Cargando...') {
        select.innerHTML = `<option value="">${message}</option>`;
        select.disabled = true;
    }

    // Función para mostrar error en select
    function showError(select, message = 'Error al cargar datos') {
        select.innerHTML = `<option value="">${message}</option>`;
        select.disabled = true;
    }

    // Manejar cambio de departamento
    departamentoSelect.addEventListener('change', function() {
        const departamento = this.value;
        
        if (!departamento) {
            ciudadSelect.innerHTML = '<option value="">Selecciona una ciudad</option>';
            ciudadSelect.disabled = true;
            return;
        }

        showLoading(ciudadSelect, 'Cargando ciudades...');

        fetch(`{{ route('lead.ciudades') }}?departamento=${departamento}`)
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                ciudadSelect.innerHTML = '<option value="">Selecciona una ciudad</option>';
                
                if (Array.isArray(data) && data.length > 0) {
                    data.forEach(ciudad => {
                        const option = document.createElement('option');
                        option.value = ciudad.code;
                        option.textContent = ciudad.label;
                        if ('{{ old("ciudad") }}' === ciudad.code) {
                            option.selected = true;
                        }
                        ciudadSelect.appendChild(option);
                    });
                    ciudadSelect.disabled = false;
                } else {
                    showError(ciudadSelect, 'No hay ciudades disponibles');
                }
            })
            .catch(error => {
                console.error('Error loading cities:', error);
                showError(ciudadSelect, 'Error al cargar ciudades');
            });
    });

    // Manejar cambio de tipo de programa
    tipoProgramaSelect.addEventListener('change', function() {
        const tipoPrograma = this.value;
        
        if (!tipoPrograma) {
            modalidadSelect.innerHTML = '<option value="">Selecciona una modalidad</option>';
            modalidadSelect.disabled = true;
            return;
        }

        showLoading(modalidadSelect, 'Cargando modalidades...');

        fetch(`{{ route('lead.modalidades') }}?tipo_programa=${tipoPrograma}`)
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                modalidadSelect.innerHTML = '<option value="">Selecciona una modalidad</option>';
                
                if (Array.isArray(data) && data.length > 0) {
                    data.forEach(modalidad => {
                        const option = document.createElement('option');
                        option.value = modalidad.code;
                        option.textContent = modalidad.label;
                        if ('{{ old("modalidad") }}' === modalidad.code) {
                            option.selected = true;
                        }
                        modalidadSelect.appendChild(option);
                    });
                    modalidadSelect.disabled = false;
                } else {
                    showError(modalidadSelect, 'No hay modalidades disponibles');
                }
            })
            .catch(error => {
                console.error('Error loading modalities:', error);
                showError(modalidadSelect, 'Error al cargar modalidades');
            });
    });

    // Cargar ciudades si hay un departamento seleccionado al cargar la página
    if (departamentoSelect.value) {
        departamentoSelect.dispatchEvent(new Event('change'));
    }

    // Cargar modalidades si hay un tipo de programa seleccionado al cargar la página
    if (tipoProgramaSelect.value) {
        tipoProgramaSelect.dispatchEvent(new Event('change'));
    }

    // Manejar envío del formulario
    form.addEventListener('submit', function(e) {
        submitBtn.disabled = true;
        submitBtn.textContent = 'Enviando...';
        
        // Re-habilitar el botón después de 30 segundos por seguridad
        setTimeout(() => {
            submitBtn.disabled = false;
            submitBtn.textContent = 'ENVIAR';
        }, 30000);
    });

    // Debug: Mostrar información de endpoints en consola
    console.log('Formulario de leads cargado');
    console.log('Endpoints disponibles:');
    console.log('- Ciudades:', '{{ route("lead.ciudades") }}');
    console.log('- Modalidades:', '{{ route("lead.modalidades") }}');
});
</script>
@endpush
{{-- resources/views/schedules/create.blade.php --}}

@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex justify-center">
        <div class="w-full max-w-2xl">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100">
                <div class="border-b border-gray-100 p-6">
                    <div class="flex justify-between items-center">
                        <h3 class="text-2xl font-bold text-gray-900 mb-0">Agregar Nuevo Horario</h3>
                        <a href="{{ route('schedules.index') }}" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg font-medium transition-colors text-sm">
                            <i data-lucide="arrow-left" class="w-4 h-4 mr-1 inline"></i> Volver
                        </a>
                    </div>
                </div>

                <div class="p-6">
                    {{-- Mensajes de error --}}
                    @if ($errors->any())
                        <div class="p-4 bg-red-100 border border-red-200 text-red-800 rounded-lg mb-6" role="alert">
                            <div class="flex items-start">
                                <i data-lucide="alert-circle" class="w-5 h-5 text-red-600 mr-2 mt-0.5 flex-shrink-0"></i>
                                <div>
                                    <h5 class="font-semibold mb-2">⚠ Error en el formulario:</h5>
                                    <ul class="list-disc list-inside space-y-1 mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                            <button type="button" class="absolute top-4 right-4 text-red-600 hover:text-red-800" onclick="this.parentElement.remove()">
                                <i data-lucide="x" class="w-4 h-4"></i>
                            </button>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('schedules.store') }}" id="scheduleForm" class="space-y-6">
                        @csrf

                        <div class="mb-6">
                            <label for="day_of_week" class="block text-sm font-semibold text-gray-900 mb-3">
                                Día de la semana <span class="text-red-500">*</span>
                            </label>
                            <div class="w-full">
                                <div class="relative">
                                    <select name="day_of_week" id="day_of_week" 
                                            class="w-full p-4 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent appearance-none bg-white @error('day_of_week') border-red-300 @enderror" 
                                            required autofocus>
                                        <option value="">-- Seleccione un día --</option>
                                        @foreach($daysOfWeek as $key => $day)
                                            <option value="{{ $key }}" 
                                                {{ old('day_of_week') == $key ? 'selected' : '' }}>
                                                {{ $day }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none">
                                        <i data-lucide="chevron-down" class="w-5 h-5 text-gray-400"></i>
                                    </div>
                                </div>
                                @error('day_of_week')
                                    <p class="text-red-600 text-sm mt-2" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </p>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-6">
                            <label for="time" class="block text-sm font-semibold text-gray-900 mb-3">
                                Hora <span class="text-red-500">*</span>
                            </label>
                            <div class="w-full">
                                <div class="relative">
                                    <input type="time" name="time" id="time" 
                                           class="w-full p-4 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('time') border-red-300 @enderror" 
                                           value="{{ old('time') }}" 
                                           required>
                                    <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none">
                                        <i data-lucide="clock" class="w-5 h-5 text-gray-400"></i>
                                    </div>
                                </div>
                                @error('time')
                                    <p class="text-red-600 text-sm mt-2" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </p>
                                @enderror
                                <small class="text-gray-500 text-sm mt-2 block">
                                    Seleccione la hora en formato 24 horas (HH:MM)
                                </small>
                            </div>
                        </div>

                        <div class="mb-6">
                            <label class="block text-sm font-semibold text-gray-900 mb-3">Estado</label>
                            <div class="w-full">
                                <label class="flex items-center p-4 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-green-300 hover:bg-green-50 transition-all has-[:checked]:border-green-500 has-[:checked]:bg-green-50">
                                    <input type="checkbox" name="is_active" id="is_active" 
                                           class="hidden peer" 
                                           {{ old('is_active', true) ? 'checked' : '' }}>
                                    <div class="w-5 h-5 border-2 border-gray-300 rounded mr-4 peer-checked:border-green-500 peer-checked:bg-green-500 flex items-center justify-center">
                                        <i data-lucide="check" class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100"></i>
                                    </div>
                                    <div class="flex-1">
                                        <span class="font-medium text-gray-900">
                                            Horario activo
                                        </span>
                                    </div>
                                </label>
                                <small class="text-gray-500 text-sm mt-2 block">
                                    Desmarque esta opción si desea desactivar temporalmente este horario
                                </small>
                            </div>
                        </div>

                        <div class="flex items-center justify-between mb-0">
                            <div class="flex items-center space-x-3">
                                <button type="submit" class="px-8 py-3 bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700 text-white rounded-xl font-medium transition-all transform hover:scale-105 shadow-lg">
                                    <i data-lucide="save" class="w-5 h-5 mr-2 inline"></i> Crear Horario
                                </button>
                                <button type="reset" class="px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl font-medium transition-colors">
                                    <i data-lucide="rotate-ccw" class="w-5 h-5 mr-2 inline"></i> Limpiar
                                </button>
                            </div>
                            <a href="{{ route('schedules.index') }}" class="text-blue-600 hover:text-blue-800 font-medium">
                                Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Información adicional --}}
            <div class="bg-blue-50 rounded-2xl border border-blue-100 overflow-hidden mt-6">
                <div class="bg-blue-500 text-white p-4">
                    <h5 class="font-semibold mb-0 flex items-center">
                        <i data-lucide="lightbulb" class="w-5 h-5 mr-2"></i>
                        💡 Información importante
                    </h5>
                </div>
                <div class="p-6">
                    <ul class="space-y-3 mb-0">
                        <li class="flex items-start">
                            <i data-lucide="check-circle" class="w-5 h-5 text-green-500 mr-3 mt-0.5 flex-shrink-0"></i>
                            <span>Los horarios definen cuándo se publicarán automáticamente sus contenidos en cola</span>
                        </li>
                        <li class="flex items-start">
                            <i data-lucide="check-circle" class="w-5 h-5 text-green-500 mr-3 mt-0.5 flex-shrink-0"></i>
                            <span>Puede crear múltiples horarios para el mismo día</span>
                        </li>
                        <li class="flex items-start">
                            <i data-lucide="check-circle" class="w-5 h-5 text-green-500 mr-3 mt-0.5 flex-shrink-0"></i>
                            <span>Las publicaciones se procesarán en orden según la hora establecida</span>
                        </li>
                        <li class="flex items-start">
                            <i data-lucide="check-circle" class="w-5 h-5 text-green-500 mr-3 mt-0.5 flex-shrink-0"></i>
                            <span>Si desactiva un horario, las publicaciones no se procesarán en ese horario</span>
                        </li>
                        <li class="flex items-start">
                            <i data-lucide="clock" class="w-5 h-5 text-blue-500 mr-3 mt-0.5 flex-shrink-0"></i>
                            <span><strong>Ejemplo:</strong> Puede tener horarios a las 08:00, 12:00 y 18:00 de Lunes a Viernes</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Inicializar iconos Lucide
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }

        // Validación básica del formulario
        const form = document.getElementById('scheduleForm');
        const daySelect = document.getElementById('day_of_week');
        const timeInput = document.getElementById('time');

        form.addEventListener('submit', function(e) {
            let isValid = true;

            // Validar día seleccionado
            if (!daySelect.value) {
                isValid = false;
                daySelect.classList.add('border-red-300');
            } else {
                daySelect.classList.remove('border-red-300');
            }

            // Validar hora seleccionada
            if (!timeInput.value) {
                isValid = false;
                timeInput.classList.add('border-red-300');
            } else {
                timeInput.classList.remove('border-red-300');
            }

            if (!isValid) {
                e.preventDefault();
                
                // Mostrar mensaje de error general
                if (!document.querySelector('.bg-red-100')) {
                    const alertDiv = document.createElement('div');
                    alertDiv.className = 'p-4 bg-red-100 border border-red-200 text-red-800 rounded-lg mb-6 relative';
                    alertDiv.innerHTML = `
                        <div class="flex items-start">
                            <i data-lucide="alert-circle" class="w-5 h-5 text-red-600 mr-2 mt-0.5 flex-shrink-0"></i>
                            <div>
                                <h5 class="font-semibold mb-2">⚠ Por favor complete todos los campos requeridos</h5>
                                <p>Los campos marcados con <span class="text-red-500">*</span> son obligatorios.</p>
                            </div>
                        </div>
                        <button type="button" class="absolute top-4 right-4 text-red-600 hover:text-red-800" onclick="this.parentElement.remove()">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    `;
                    form.parentNode.insertBefore(alertDiv, form);
                    
                    // Reinicializar iconos Lucide para el nuevo contenido
                    if (typeof lucide !== 'undefined') {
                        lucide.createIcons();
                    }
                    
                    // Scroll to top
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                }
            }
        });

        // Limpiar errores al cambiar valores
        daySelect.addEventListener('change', function() {
            this.classList.remove('border-red-300');
        });

        timeInput.addEventListener('change', function() {
            this.classList.remove('border-red-300');
        });
    });
</script>
@endsection
@endsection
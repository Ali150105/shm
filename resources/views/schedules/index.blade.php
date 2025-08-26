{{-- resources/views/schedules/index.blade.php --}}

@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="w-full">
        <div class="w-full">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100">
                <div class="flex items-center justify-between border-b border-gray-100 p-6">
                    <h3 class="text-2xl font-bold text-gray-900 mb-0">Mis Horarios de Publicación</h3>
                    <a href="{{ route('schedules.create') }}" class="px-6 py-3 bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700 text-white rounded-xl font-medium transition-all transform hover:scale-105 shadow-lg">
                        <i data-lucide="plus" class="w-5 h-5 mr-2 inline"></i> Agregar Horario
                    </a>
                </div>

                <div class="p-6">
                    {{-- Mensajes de éxito --}}
                    @if (session('success'))
                        <div class="p-4 bg-green-100 border border-green-200 text-green-800 rounded-lg mb-6 relative" role="alert" id="success-alert">
                            <div class="flex items-start">
                                <i data-lucide="check-circle" class="w-5 h-5 text-green-600 mr-2 mt-0.5 flex-shrink-0"></i>
                                <div class="flex-1">
                                    {{ session('success') }}
                                </div>
                            </div>
                            <button type="button" class="absolute top-4 right-4 text-green-600 hover:text-green-800" onclick="closeAlert('success-alert')">
                                <i data-lucide="x" class="w-4 h-4"></i>
                            </button>
                        </div>
                    @endif

                    {{-- Mensajes de error --}}
                    @if ($errors->any())
                        <div class="p-4 bg-red-100 border border-red-200 text-red-800 rounded-lg mb-6 relative" role="alert" id="error-alert">
                            <div class="flex items-start">
                                <i data-lucide="alert-circle" class="w-5 h-5 text-red-600 mr-2 mt-0.5 flex-shrink-0"></i>
                                <div class="flex-1">
                                    <ul class="list-disc list-inside space-y-1 mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                            <button type="button" class="absolute top-4 right-4 text-red-600 hover:text-red-800" onclick="closeAlert('error-alert')">
                                <i data-lucide="x" class="w-4 h-4"></i>
                            </button>
                        </div>
                    @endif

                    {{-- Tabla de horarios --}}
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50 border-b border-gray-200">
                                <tr>
                                    @foreach($daysOfWeek as $day)
                                        <th class="px-6 py-4 text-center text-sm font-semibold text-gray-900 min-w-[180px]">{{ $day }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <tr>
                                    @foreach($daysOfWeek as $key => $day)
                                        <td class="px-6 py-6 align-top min-h-[200px]">
                                            @if(isset($schedules[$key]) && $schedules[$key]->count() > 0)
                                                @foreach($schedules[$key] as $schedule)
                                                    <div class="group flex items-center justify-between p-3 bg-gradient-to-r from-blue-50 to-purple-50 border border-blue-100 rounded-xl hover:from-blue-100 hover:to-purple-100 hover:border-blue-200 transition-all duration-200 mb-3">
                                                        <div class="flex items-center space-x-3">
                                                            <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-600 rounded-lg flex items-center justify-center">
                                                                <i data-lucide="clock" class="w-5 h-5 text-white"></i>
                                                            </div>
                                                            <div>
                                                                <span class="font-semibold text-gray-900 text-lg">
                                                                    {{ $schedule->time->format('H:i') }}
                                                                </span>
                                                                @if($schedule->is_active)
                                                                    <div class="flex items-center mt-1">
                                                                        <div class="w-2 h-2 bg-green-500 rounded-full mr-2"></div>
                                                                        <span class="text-xs text-green-600 font-medium">Activo</span>
                                                                    </div>
                                                                @else
                                                                    <div class="flex items-center mt-1">
                                                                        <div class="w-2 h-2 bg-gray-400 rounded-full mr-2"></div>
                                                                        <span class="text-xs text-gray-500 font-medium">Inactivo</span>
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        </div>
                                                        <div class="flex items-center space-x-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                                            <a href="{{ route('schedules.edit', $schedule) }}" 
                                                               class="p-2 bg-white border border-gray-200 rounded-lg hover:border-blue-300 hover:bg-blue-50 transition-colors" 
                                                               title="Editar horario">
                                                                <i data-lucide="edit" class="w-4 h-4 text-blue-600"></i>
                                                            </a>
                                                            <form action="{{ route('schedules.destroy', $schedule) }}" 
                                                                  method="POST" class="inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" 
                                                                        class="p-2 bg-white border border-gray-200 rounded-lg hover:border-red-300 hover:bg-red-50 transition-colors"
                                                                        onclick="return confirm('¿Está seguro de eliminar este horario?')"
                                                                        title="Eliminar horario">
                                                                    <i data-lucide="trash-2" class="w-4 h-4 text-red-600"></i>
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @else
                                                <div class="flex flex-col items-center justify-center py-12 text-center">
                                                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                                                        <i data-lucide="clock" class="w-8 h-8 text-gray-400"></i>
                                                    </div>
                                                    <p class="text-gray-500 font-medium mb-0">Sin horarios</p>
                                                </div>
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    {{-- Información adicional --}}
                    <div class="mt-6">
                        <div class="p-4 bg-blue-100 border border-blue-200 text-blue-800 rounded-lg">
                            <h5 class="font-semibold mb-3 flex items-center">
                                <i data-lucide="info" class="w-5 h-5 mr-2"></i>
                                📋 Instrucciones:
                            </h5>
                            <ul class="space-y-2 mb-0">
                                <li class="flex items-start">
                                    <i data-lucide="check" class="w-4 h-4 text-blue-600 mr-2 mt-1 flex-shrink-0"></i>
                                    <span>Puede agregar múltiples horarios para cada día de la semana</span>
                                </li>
                                <li class="flex items-start">
                                    <i data-lucide="check" class="w-4 h-4 text-blue-600 mr-2 mt-1 flex-shrink-0"></i>
                                    <span>Las publicaciones en cola se procesarán automáticamente en los horarios establecidos</span>
                                </li>
                                <li class="flex items-start">
                                    <i data-lucide="check" class="w-4 h-4 text-blue-600 mr-2 mt-1 flex-shrink-0"></i>
                                    <span>Use los botones de edición y eliminación para gestionar sus horarios</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
    // Función para cerrar alertas
    function closeAlert(alertId) {
        const alert = document.getElementById(alertId);
        if (alert) {
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-10px)';
            setTimeout(() => alert.remove(), 300);
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        // Inicializar iconos Lucide
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    });

    @if (session('success'))
        // Auto-cerrar alertas después de 3 segundos
        setTimeout(function() {
            closeAlert('success-alert');
        }, 3000);
    @endif
</script>
@endsection
@endsection
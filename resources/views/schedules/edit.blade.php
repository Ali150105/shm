{{-- resources/views/schedules/edit.blade.php --}}

@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex justify-center">
        <div class="w-full max-w-2xl">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100">
                <div class="border-b border-gray-100 p-6">
                    <div class="flex justify-between items-center">
                        <h3 class="text-2xl font-bold text-gray-900">Editar Horario</h3>
                        <a href="{{ route('schedules.index') }}" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg font-medium transition-colors text-sm">
                            <i data-lucide="arrow-left" class="w-4 h-4 mr-1 inline"></i> Volver
                        </a>
                    </div>
                </div>

                <div class="p-6">
                    @include('schedules._form', [
                        'formAction' => route('schedules.update', $schedule),
                        'schedule' => $schedule,
                        'method' => 'PUT'
                    ])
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
    });
</script>
@endsection
@endsection
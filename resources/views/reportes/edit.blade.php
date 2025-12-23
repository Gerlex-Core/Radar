@extends('layouts.feed')

@section('title', 'Editar Reporte')

@section('content')
    {{-- Header with back button --}}
    <section class="pt-20 px-4">
        <div class="max-w-xl mx-auto">
            <a href="{{ route('reportes.show', $reporte) }}" class="inline-flex items-center gap-2 text-slate-500 hover:text-slate-700 text-sm font-medium mb-4 transition">
                <i class="fa-solid fa-arrow-left"></i> Volver al reporte
            </a>
            <h1 class="text-2xl font-black text-slate-900 mb-1">Editar Reporte</h1>
            <p class="text-slate-500 text-sm">Modifica los detalles de tu reporte</p>
        </div>
    </section>

    {{-- Form --}}
    <main class="max-w-xl mx-auto px-4 pt-6 pb-32">
        <form action="{{ route('reportes.update', $reporte) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')
            
            {{-- Location Card --}}
            <div class="bg-white rounded-3xl shadow-soft border border-gray-50 overflow-hidden">
                <div class="p-6">
                    <h3 class="font-bold text-slate-800 mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-location-dot text-libre-green"></i> Ubicación
                    </h3>
                    
                    {{-- Map for location selection --}}
                    <div class="relative rounded-2xl overflow-hidden border border-gray-100 mb-4">
                        <div id="location-map" class="h-48 w-full"></div>
                        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-full pointer-events-none">
                            <div class="w-8 h-8 bg-red-500 rounded-full border-4 border-white shadow-lg flex items-center justify-center">
                                <i class="fa-solid fa-location-dot text-white text-sm"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 mb-1.5">Latitud</label>
                            <input type="number" id="latitud" name="latitud" step="any" min="-90" max="90"
                                   value="{{ old('latitud', $reporte->latitud ?? '-17.886') }}"
                                   class="w-full bg-slate-50 border border-gray-200 text-slate-800 text-sm rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-libre-green/20 focus:border-libre-green transition font-mono">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 mb-1.5">Longitud</label>
                            <input type="number" id="longitud" name="longitud" step="any" min="-180" max="180"
                                   value="{{ old('longitud', $reporte->longitud ?? '-63.325') }}"
                                   class="w-full bg-slate-50 border border-gray-200 text-slate-800 text-sm rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-libre-green/20 focus:border-libre-green transition font-mono">
                        </div>
                    </div>
                    
                    <button type="button" onclick="getMyLocation()" class="mt-3 w-full py-2 text-sm font-semibold text-libre-green bg-green-50 hover:bg-green-100 rounded-xl transition flex items-center justify-center gap-2">
                        <i class="fa-solid fa-crosshairs"></i> Usar mi ubicación actual
                    </button>
                </div>
            </div>

            {{-- Report Details Card --}}
            <div class="bg-white rounded-3xl shadow-soft border border-gray-50 overflow-hidden">
                <div class="p-6 space-y-4">
                    <h3 class="font-bold text-slate-800 mb-2 flex items-center gap-2">
                        <i class="fa-solid fa-file-lines text-libre-green"></i> Detalles del Reporte
                    </h3>
                    
                    {{-- Title --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-500 mb-1.5">Título *</label>
                        <input type="text" id="titulo" name="titulo" required
                               value="{{ old('titulo', $reporte->titulo) }}"
                               class="w-full bg-white border border-gray-200 text-slate-800 text-sm rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-libre-green/20 focus:border-libre-green transition @error('titulo') border-red-300 @enderror">
                        @error('titulo')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    {{-- Description --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-500 mb-1.5">Descripción *</label>
                        <textarea id="descripcion" name="descripcion" rows="4" required
                                  class="w-full bg-white border border-gray-200 text-slate-800 text-sm rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-libre-green/20 focus:border-libre-green transition resize-none @error('descripcion') border-red-300 @enderror">{{ old('descripcion', $reporte->descripcion) }}</textarea>
                        @error('descripcion')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    {{-- Category & Zone --}}
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 mb-1.5">Categoría *</label>
                            <select id="categoria_id" name="categoria_id" required
                                    class="w-full bg-white border border-gray-200 text-slate-800 text-sm rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-libre-green/20 focus:border-libre-green transition appearance-none">
                                @foreach($categorias as $cat)
                                    <option value="{{ $cat->id }}" {{ old('categoria_id', $reporte->categoria_id) == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->descripcion }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 mb-1.5">Zona</label>
                            <select id="zona_id" name="zona_id"
                                    class="w-full bg-white border border-gray-200 text-slate-800 text-sm rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-libre-green/20 focus:border-libre-green transition appearance-none">
                                <option value="">Selecciona...</option>
                                @foreach($zonas as $zona)
                                    <option value="{{ $zona->id }}" {{ old('zona_id', $reporte->zona_id) == $zona->id ? 'selected' : '' }}>
                                        {{ $zona->descripcion }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    
                    {{-- Date --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-500 mb-1.5">Fecha del incidente *</label>
                        <input type="date" id="fecha" name="fecha" required
                               value="{{ old('fecha', $reporte->fecha->format('Y-m-d')) }}"
                               max="{{ date('Y-m-d') }}"
                               class="w-full bg-white border border-gray-200 text-slate-800 text-sm rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-libre-green/20 focus:border-libre-green transition">
                    </div>
                </div>
            </div>

            {{-- Current Photos Card --}}
            @if($reporte->fotos_url && count($reporte->fotos_url))
            <div class="bg-white rounded-3xl shadow-soft border border-gray-50 overflow-hidden">
                <div class="p-6">
                    <h3 class="font-bold text-slate-800 mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-images text-libre-green"></i> Fotos Actuales
                    </h3>
                    
                    <div class="grid grid-cols-3 gap-3">
                        @foreach($reporte->fotos_url as $index => $foto)
                        <div class="relative aspect-square rounded-2xl overflow-hidden group">
                            <img src="{{ Storage::url($foto) }}" alt="Foto {{ $index + 1 }}" class="w-full h-full object-cover">
                            <label class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition cursor-pointer flex items-center justify-center">
                                <input type="checkbox" name="eliminar_fotos[]" value="{{ $index }}" class="sr-only peer">
                                <div class="peer-checked:hidden flex flex-col items-center gap-1 text-white">
                                    <i class="fa-solid fa-trash text-lg"></i>
                                    <span class="text-xs font-bold">Eliminar</span>
                                </div>
                                <div class="hidden peer-checked:flex flex-col items-center gap-1 text-red-400">
                                    <i class="fa-solid fa-circle-check text-lg"></i>
                                    <span class="text-xs font-bold">Marcada</span>
                                </div>
                            </label>
                        </div>
                        @endforeach
                    </div>
                    <p class="text-xs text-slate-400 mt-3">Haz clic en las fotos para marcarlas y eliminarlas</p>
                </div>
            </div>
            @endif

            {{-- Add More Photos Card --}}
            <div class="bg-white rounded-3xl shadow-soft border border-gray-50 overflow-hidden">
                <div class="p-6">
                    <h3 class="font-bold text-slate-800 mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-camera text-libre-green"></i> Agregar más fotos
                    </h3>
                    
                    <label for="fotos" class="flex flex-col items-center justify-center w-full p-6 bg-slate-50 border-2 border-dashed border-gray-300 rounded-2xl cursor-pointer hover:bg-slate-100 hover:border-libre-green transition group">
                        <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center text-slate-400 group-hover:text-libre-green shadow-sm mb-3 transition">
                            <i class="fa-solid fa-cloud-arrow-up text-xl"></i>
                        </div>
                        <p class="text-sm font-bold text-slate-700 mb-1">Subir más fotos</p>
                        <p class="text-xs text-slate-400">JPG, PNG, GIF • Máx 5MB por imagen</p>
                        <input type="file" id="fotos" name="fotos[]" class="hidden" accept="image/jpeg,image/png,image/jpg,image/gif" multiple>
                    </label>
                    
                    <div id="foto-preview" class="grid grid-cols-4 gap-2 mt-4"></div>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="flex gap-3">
                <button type="submit" class="flex-1 bg-slate-900 text-white font-bold text-lg py-4 rounded-2xl shadow-xl shadow-slate-900/20 hover:bg-black hover:scale-[1.02] active:scale-95 transition-all flex items-center justify-center gap-2">
                    <i class="fa-solid fa-floppy-disk"></i> Guardar Cambios
                </button>
                <a href="{{ route('reportes.show', $reporte) }}" class="px-6 bg-white text-slate-600 border border-gray-200 font-bold text-lg py-4 rounded-2xl hover:bg-gray-50 transition flex items-center justify-center">
                    Cancelar
                </a>
            </div>
        </form>
    </main>
@endsection

@push('scripts')
<script>
    // Get initial coordinates
    const initialLat = parseFloat(document.getElementById('latitud').value) || -17.886;
    const initialLng = parseFloat(document.getElementById('longitud').value) || -63.325;
    
    // Init location map
    const locationMap = L.map('location-map').setView([initialLat, initialLng], 14);
    L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
        attribution: ''
    }).addTo(locationMap);
    
    // Update inputs when map moves
    locationMap.on('moveend', function() {
        const center = locationMap.getCenter();
        document.getElementById('latitud').value = center.lat.toFixed(6);
        document.getElementById('longitud').value = center.lng.toFixed(6);
    });
    
    // Get user's current location
    function getMyLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;
                locationMap.setView([lat, lng], 16);
                document.getElementById('latitud').value = lat.toFixed(6);
                document.getElementById('longitud').value = lng.toFixed(6);
            }, function(error) {
                alert('No se pudo obtener tu ubicación: ' + error.message);
            });
        } else {
            alert('Tu navegador no soporta geolocalización');
        }
    }
    
    // Photo preview
    document.getElementById('fotos').addEventListener('change', function(e) {
        const preview = document.getElementById('foto-preview');
        preview.innerHTML = '';
        
        const files = Array.from(e.target.files).slice(0, 5);
        
        files.forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const div = document.createElement('div');
                div.className = 'relative aspect-square rounded-xl overflow-hidden';
                div.innerHTML = `
                    <img src="${e.target.result}" class="w-full h-full object-cover">
                    <button type="button" onclick="removePhoto(${index})" class="absolute top-1 right-1 w-6 h-6 bg-red-500 text-white rounded-full flex items-center justify-center text-xs shadow-lg hover:bg-red-600 transition">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                `;
                preview.appendChild(div);
            };
            reader.readAsDataURL(file);
        });
    });
    
    function removePhoto(index) {
        const input = document.getElementById('fotos');
        const dt = new DataTransfer();
        const files = Array.from(input.files);
        
        files.forEach((file, i) => {
            if (i !== index) dt.items.add(file);
        });
        
        input.files = dt.files;
        input.dispatchEvent(new Event('change'));
    }
</script>
@endpush

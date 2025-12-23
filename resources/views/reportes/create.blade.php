@extends('layouts.feed')

@section('title', 'Crear Reporte')

@section('content')
    {{-- Header with back button --}}
    <section class="pt-20 px-4">
        <div class="max-w-xl mx-auto">
            <a href="{{ route('reportes.index') }}" class="inline-flex items-center gap-2 text-slate-500 hover:text-slate-700 text-sm font-medium mb-4 transition">
                <i class="fa-solid fa-arrow-left"></i> Volver a mis reportes
            </a>
            <h1 class="text-2xl font-black text-slate-900 mb-1">Nueva Denuncia</h1>
            <p class="text-slate-500 text-sm">Tu identidad está protegida</p>
        </div>
    </section>

    {{-- Form --}}
    <main class="max-w-xl mx-auto px-4 pt-6 pb-32">
        <form action="{{ route('reportes.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            
            {{-- Location Card --}}
            <div class="bg-white rounded-3xl shadow-soft border border-gray-50 overflow-hidden">
                <div class="p-6">
                    <h3 class="font-bold text-slate-800 mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-location-dot text-libre-green"></i> Ubicación
                    </h3>
                    
                    {{-- Estado de ubicación --}}
                    <div id="location-status" class="mb-4 p-3 rounded-xl transition-all duration-300">
                        <div id="status-requesting" class="hidden">
                            <div class="flex items-center gap-3">
                                <div class="animate-spin w-5 h-5 border-2 border-libre-green border-t-transparent rounded-full"></div>
                                <span class="text-sm text-slate-600">Obteniendo tu ubicación...</span>
                            </div>
                        </div>
                        <div id="status-success" class="hidden">
                            <div class="flex items-center gap-2 text-green-600">
                                <i class="fa-solid fa-check-circle"></i>
                                <span class="text-sm font-medium">Ubicación detectada</span>
                            </div>
                            <p id="location-address" class="text-xs text-slate-500 mt-1 ml-6">Mueve el mapa para ajustar</p>
                        </div>
                        <div id="status-manual" class="hidden">
                            <div class="flex items-center gap-2 text-amber-600">
                                <i class="fa-solid fa-hand-pointer"></i>
                                <span class="text-sm font-medium">Selecciona la ubicación en el mapa</span>
                            </div>
                            <p class="text-xs text-slate-500 mt-1 ml-6">Mueve el mapa para colocar el pin en la ubicación del incidente</p>
                        </div>
                        <div id="status-error" class="hidden">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2 text-red-600">
                                    <i class="fa-solid fa-triangle-exclamation"></i>
                                    <span class="text-sm font-medium" id="error-message">No se pudo acceder a la ubicación</span>
                                </div>
                                <button type="button" onclick="requestLocationAgain()" class="text-xs font-semibold text-libre-green hover:underline">
                                    Reintentar
                                </button>
                            </div>
                            <p class="text-xs text-slate-500 mt-1 ml-6">Puedes seleccionar manualmente la ubicación en el mapa</p>
                        </div>
                    </div>
                    
                    {{-- Map for location selection --}}
                    <div class="relative rounded-2xl overflow-hidden border border-gray-100 mb-4">
                        <div id="location-map" class="h-56 w-full"></div>
                        {{-- Pin central fijo --}}
                        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-full pointer-events-none z-[1000]">
                            <div id="location-pin" class="transition-transform duration-200">
                                <div class="w-10 h-10 bg-gradient-to-br from-red-500 to-red-600 rounded-full border-4 border-white shadow-lg flex items-center justify-center transform hover:scale-110">
                                    <i class="fa-solid fa-location-dot text-white text-lg"></i>
                                </div>
                                <div class="w-3 h-3 bg-red-500 rounded-full mx-auto -mt-1 opacity-50"></div>
                            </div>
                        </div>
                        {{-- Indicador de ubicación seleccionada --}}
                        <div id="selected-location-badge" class="absolute bottom-3 left-3 right-3 glass rounded-xl px-3 py-2 hidden z-[1000]">
                            <div class="flex items-center gap-2">
                                <i class="fa-solid fa-map-pin text-libre-green"></i>
                                <span id="selected-location-text" class="text-xs font-medium text-slate-700 flex-1 truncate">Ubicación seleccionada</span>
                            </div>
                        </div>
                    </div>
                    
                    {{-- Campos ocultos para latitud y longitud --}}
                    <input type="hidden" id="latitud" name="latitud" value="{{ old('latitud', '-17.886') }}">
                    <input type="hidden" id="longitud" name="longitud" value="{{ old('longitud', '-63.325') }}">
                    @error('latitud')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                    @error('longitud')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                    
                    <button type="button" onclick="requestLocationAgain()" class="w-full py-3 text-sm font-semibold text-white bg-gradient-to-r from-libre-green to-libre-greenLight hover:from-libre-greenLight hover:to-libre-green rounded-xl transition-all shadow-sm flex items-center justify-center gap-2">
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
                               value="{{ old('titulo') }}"
                               placeholder="Ej: Cráter peligroso en Km 9"
                               class="w-full bg-white border border-gray-200 text-slate-800 text-sm rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-libre-green/20 focus:border-libre-green transition @error('titulo') border-red-300 @enderror">
                        @error('titulo')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    {{-- Description --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-500 mb-1.5">Descripción *</label>
                        <textarea id="descripcion" name="descripcion" rows="4" required
                                  placeholder="Describe lo que observaste con el mayor detalle posible..."
                                  class="w-full bg-white border border-gray-200 text-slate-800 text-sm rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-libre-green/20 focus:border-libre-green transition resize-none @error('descripcion') border-red-300 @enderror">{{ old('descripcion') }}</textarea>
                        @error('descripcion')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    {{-- Category & Zone --}}
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 mb-1.5">Categoría *</label>
                            <select id="categoria_id" name="categoria_id" required
                                    class="w-full bg-white border border-gray-200 text-slate-800 text-sm rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-libre-green/20 focus:border-libre-green transition appearance-none @error('categoria_id') border-red-300 @enderror">
                                <option value="">Selecciona...</option>
                                @foreach($categorias as $cat)
                                    <option value="{{ $cat->id }}" {{ old('categoria_id') == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->descripcion }}
                                    </option>
                                @endforeach
                            </select>
                            @error('categoria_id')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 mb-1.5">Zona</label>
                            <select id="zona_id" name="zona_id"
                                    class="w-full bg-white border border-gray-200 text-slate-800 text-sm rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-libre-green/20 focus:border-libre-green transition appearance-none">
                                <option value="">Selecciona...</option>
                                @foreach($zonas as $zona)
                                    <option value="{{ $zona->id }}" {{ old('zona_id') == $zona->id ? 'selected' : '' }}>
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
                               value="{{ old('fecha', date('Y-m-d')) }}"
                               max="{{ date('Y-m-d') }}"
                               class="w-full bg-white border border-gray-200 text-slate-800 text-sm rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-libre-green/20 focus:border-libre-green transition @error('fecha') border-red-300 @enderror">
                        @error('fecha')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Photos Card --}}
            <div class="bg-white rounded-3xl shadow-soft border border-gray-50 overflow-hidden">
                <div class="p-6">
                    <h3 class="font-bold text-slate-800 mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-camera text-libre-green"></i> Evidencia
                    </h3>
                    
                    <label for="fotos" class="flex flex-col items-center justify-center w-full p-6 bg-slate-50 border-2 border-dashed border-gray-300 rounded-2xl cursor-pointer hover:bg-slate-100 hover:border-libre-green transition group">
                        <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center text-slate-400 group-hover:text-libre-green shadow-sm mb-3 transition">
                            <i class="fa-solid fa-cloud-arrow-up text-xl"></i>
                        </div>
                        <p class="text-sm font-bold text-slate-700 mb-1">Agregar fotos</p>
                        <p class="text-xs text-slate-400">JPG, PNG, GIF • Máx 5MB por imagen</p>
                        <input type="file" id="fotos" name="fotos[]" class="hidden" accept="image/jpeg,image/png,image/jpg,image/gif" multiple>
                    </label>
                    
                    <div id="foto-preview" class="grid grid-cols-4 gap-2 mt-4"></div>
                    @error('fotos')
                        <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                    @enderror
                    @error('fotos.*')
                        <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Submit Button --}}
            <button type="submit" class="w-full bg-slate-900 text-white font-bold text-lg py-4 rounded-2xl shadow-xl shadow-slate-900/20 hover:bg-black hover:scale-[1.02] active:scale-95 transition-all flex items-center justify-center gap-2">
                Enviar Reporte <i class="fa-solid fa-paper-plane"></i>
            </button>
        </form>

        {{-- Info Note --}}
        <div class="mt-6 glass rounded-2xl p-4 border border-amber-100 flex items-start gap-3">
            <div class="w-10 h-10 bg-amber-100 rounded-full flex items-center justify-center flex-shrink-0">
                <i class="fa-solid fa-lightbulb text-amber-600"></i>
            </div>
            <div>
                <p class="text-sm text-slate-700">
                    <strong>Nota:</strong> Tu reporte será revisado por un moderador antes de publicarse. Tu identidad permanecerá anónima.
                </p>
            </div>
        </div>
    </main>
@endsection

@push('scripts')
<script>
    // Status elements
    const statusRequesting = document.getElementById('status-requesting');
    const statusSuccess = document.getElementById('status-success');
    const statusManual = document.getElementById('status-manual');
    const statusError = document.getElementById('status-error');
    const errorMessage = document.getElementById('error-message');
    const locationPin = document.getElementById('location-pin');
    const selectedLocationBadge = document.getElementById('selected-location-badge');
    const selectedLocationText = document.getElementById('selected-location-text');
    const locationAddress = document.getElementById('location-address');

    function hideAllStatus() {
        statusRequesting.classList.add('hidden');
        statusSuccess.classList.add('hidden');
        statusManual.classList.add('hidden');
        statusError.classList.add('hidden');
    }

    function showStatus(status) {
        hideAllStatus();
        status.classList.remove('hidden');
    }

    // Init location map
    const locationMap = L.map('location-map', {
        zoomControl: false,
        attributionControl: false
    }).setView([-17.886, -63.325], 14);
    
    L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
        attribution: ''
    }).addTo(locationMap);
    
    // Add zoom control to bottom right
    L.control.zoom({ position: 'bottomright' }).addTo(locationMap);
    
    // Animate pin on map move
    locationMap.on('movestart', function() {
        locationPin.classList.add('scale-110');
    });
    
    locationMap.on('moveend', function() {
        locationPin.classList.remove('scale-110');
        const center = locationMap.getCenter();
        document.getElementById('latitud').value = center.lat.toFixed(6);
        document.getElementById('longitud').value = center.lng.toFixed(6);
        
        // Show location badge
        selectedLocationBadge.classList.remove('hidden');
        updateLocationText(center.lat, center.lng);
    });
    
    // Update location text with reverse geocoding
    async function updateLocationText(lat, lng) {
        selectedLocationText.textContent = `${lat.toFixed(4)}, ${lng.toFixed(4)}`;
        
        try {
            const response = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=18`);
            const data = await response.json();
            
            if (data.display_name) {
                // Get a short version of the address
                const parts = data.display_name.split(',');
                const shortAddress = parts.slice(0, 3).join(',');
                selectedLocationText.textContent = shortAddress;
                locationAddress.textContent = shortAddress;
            }
        } catch (error) {
            console.log('Could not fetch address');
        }
    }
    
    // Check if geolocation permission was already granted
    async function checkGeolocationPermission() {
        if (!navigator.permissions) {
            // Browser doesn't support Permission API - try requesting directly
            return 'prompt';
        }
        
        try {
            const result = await navigator.permissions.query({ name: 'geolocation' });
            return result.state; // 'granted', 'denied', or 'prompt'
        } catch (error) {
            return 'prompt';
        }
    }
    
    // Request location with permission handling
    function requestLocationAgain() {
        if (!navigator.geolocation) {
            showStatus(statusError);
            errorMessage.textContent = 'Tu navegador no soporta geolocalización';
            return;
        }
        
        showStatus(statusRequesting);
        
        // Use a timeout to handle slow GPS on mobile
        const options = {
            enableHighAccuracy: true,
            timeout: 15000,
            maximumAge: 30000
        };
        
        navigator.geolocation.getCurrentPosition(
            function(position) {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;
                
                locationMap.setView([lat, lng], 17, { animate: true });
                document.getElementById('latitud').value = lat.toFixed(6);
                document.getElementById('longitud').value = lng.toFixed(6);
                
                showStatus(statusSuccess);
                selectedLocationBadge.classList.remove('hidden');
                updateLocationText(lat, lng);
            },
            function(error) {
                showStatus(statusError);
                
                switch(error.code) {
                    case error.PERMISSION_DENIED:
                        errorMessage.textContent = 'Permiso de ubicación denegado. Por favor, habilítalo en la configuración de tu navegador.';
                        showLocationPermissionHelp();
                        break;
                    case error.POSITION_UNAVAILABLE:
                        errorMessage.textContent = 'Ubicación no disponible. Asegúrate de estar conectado a internet.';
                        break;
                    case error.TIMEOUT:
                        errorMessage.textContent = 'Tiempo de espera agotado. Intenta de nuevo.';
                        break;
                    default:
                        errorMessage.textContent = 'Error al obtener ubicación. Selecciona manualmente en el mapa.';
                }
            },
            options
        );
    }
    
    // Show help for enabling location permission
    function showLocationPermissionHelp() {
        // Create help modal
        const modal = document.createElement('div');
        modal.id = 'location-help-modal';
        modal.className = 'fixed inset-0 z-[9999] flex items-center justify-center p-4';
        modal.innerHTML = `
            <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" onclick="closeLocationHelp()"></div>
            <div class="relative bg-white dark:bg-slate-800 rounded-3xl shadow-2xl max-w-md w-full p-6 space-y-4 animate-in">
                <div class="w-16 h-16 mx-auto bg-amber-100 dark:bg-amber-900/30 rounded-full flex items-center justify-center">
                    <i class="fa-solid fa-location-crosshairs text-2xl text-amber-600 dark:text-amber-400"></i>
                </div>
                <h3 class="text-xl font-bold text-center text-slate-900 dark:text-white">Activar Ubicación</h3>
                <p class="text-center text-slate-600 dark:text-slate-300 text-sm">
                    Para usar tu ubicación actual, necesitas permitir el acceso en tu navegador.
                </p>
                <div class="bg-slate-50 dark:bg-slate-700/50 rounded-xl p-4 space-y-3 text-sm">
                    <p class="font-semibold text-slate-800 dark:text-slate-200">
                        <i class="fa-brands fa-apple mr-2"></i> En iPhone/Safari:
                    </p>
                    <ol class="list-decimal list-inside text-slate-600 dark:text-slate-300 space-y-1 ml-2">
                        <li>Abre <strong>Ajustes</strong> → <strong>Safari</strong></li>
                        <li>Busca <strong>Ubicación</strong></li>
                        <li>Selecciona <strong>Permitir</strong> o <strong>Preguntar</strong></li>
                        <li>Recarga esta página</li>
                    </ol>
                    <hr class="border-slate-200 dark:border-slate-600">
                    <p class="font-semibold text-slate-800 dark:text-slate-200">
                        <i class="fa-brands fa-chrome mr-2"></i> En Chrome/Android:
                    </p>
                    <ol class="list-decimal list-inside text-slate-600 dark:text-slate-300 space-y-1 ml-2">
                        <li>Toca el icono del candado <i class="fa-solid fa-lock"></i> en la barra de dirección</li>
                        <li>Busca <strong>Permisos</strong> o <strong>Ubicación</strong></li>
                        <li>Selecciona <strong>Permitir</strong></li>
                    </ol>
                </div>
                <div class="flex gap-3">
                    <button onclick="closeLocationHelp()" class="flex-1 py-3 text-sm font-semibold text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-600 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-700 transition">
                        Cerrar
                    </button>
                    <button onclick="closeLocationHelp(); requestLocationAgain();" class="flex-1 py-3 text-sm font-semibold text-white bg-libre-green rounded-xl hover:bg-libre-greenLight transition">
                        <i class="fa-solid fa-rotate-right mr-1"></i> Reintentar
                    </button>
                </div>
            </div>
        `;
        document.body.appendChild(modal);
        
        // Prevent body scroll
        document.body.style.overflow = 'hidden';
    }
    
    function closeLocationHelp() {
        const modal = document.getElementById('location-help-modal');
        if (modal) {
            modal.remove();
            document.body.style.overflow = '';
        }
    }
    
    // Show initial location permission modal
    function showLocationPermissionRequest() {
        const modal = document.createElement('div');
        modal.id = 'location-request-modal';
        modal.className = 'fixed inset-0 z-[9999] flex items-center justify-center p-4';
        modal.innerHTML = `
            <div class="absolute inset-0 bg-black/50 backdrop-blur-sm"></div>
            <div class="relative bg-white dark:bg-slate-800 rounded-3xl shadow-2xl max-w-sm w-full p-6 space-y-4 animate-in">
                <div class="w-20 h-20 mx-auto bg-gradient-to-br from-libre-green to-libre-greenLight rounded-full flex items-center justify-center shadow-xl">
                    <i class="fa-solid fa-location-dot text-3xl text-white animate-bounce"></i>
                </div>
                <h3 class="text-xl font-bold text-center text-slate-900 dark:text-white">¿Usar tu ubicación?</h3>
                <p class="text-center text-slate-500 dark:text-slate-400 text-sm">
                    Para agregar automáticamente la ubicación del incidente, necesitamos acceso a tu GPS.
                </p>
                <div class="flex gap-3 pt-2">
                    <button onclick="declineLocation()" class="flex-1 py-3 text-sm font-semibold text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-600 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-700 transition">
                        <i class="fa-solid fa-hand-pointer mr-1"></i> Elegir en mapa
                    </button>
                    <button onclick="acceptLocation()" class="flex-1 py-3 text-sm font-semibold text-white bg-gradient-to-r from-libre-green to-libre-greenLight rounded-xl hover:opacity-90 transition shadow-lg">
                        <i class="fa-solid fa-check mr-1"></i> Permitir
                    </button>
                </div>
            </div>
        `;
        document.body.appendChild(modal);
        document.body.style.overflow = 'hidden';
    }
    
    function closeLocationRequestModal() {
        const modal = document.getElementById('location-request-modal');
        if (modal) {
            modal.remove();
            document.body.style.overflow = '';
        }
    }
    
    function acceptLocation() {
        closeLocationRequestModal();
        requestLocationAgain();
    }
    
    function declineLocation() {
        closeLocationRequestModal();
        showStatus(statusManual);
    }
    
    // Initialize on page load
    async function initLocation() {
        const permission = await checkGeolocationPermission();
        
        if (permission === 'granted') {
            // Permission already granted, request location immediately
            requestLocationAgain();
        } else if (permission === 'denied') {
            // Permission was denied before
            showStatus(statusError);
            errorMessage.textContent = 'Ubicación desactivada. Actívala en tu navegador o selecciona en el mapa.';
        } else {
            // Permission not yet requested - show friendly modal
            setTimeout(() => {
                showLocationPermissionRequest();
            }, 500);
        }
    }
    
    // Start location initialization when page loads
    document.addEventListener('DOMContentLoaded', initLocation);
    
    // Photo preview
    document.getElementById('fotos').addEventListener('change', function(e) {
        const preview = document.getElementById('foto-preview');
        preview.innerHTML = '';
        
        const files = Array.from(e.target.files).slice(0, 5); // Max 5 files
        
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

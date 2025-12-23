@props([
    'size' => 'default',
    'animated' => true
])

@php
    $sizes = [
        'small' => ['width' => '120', 'height' => '40', 'fontSize' => '1.25rem'],
        'default' => ['width' => '180', 'height' => '60', 'fontSize' => '1.75rem'],
        'large' => ['width' => '240', 'height' => '80', 'fontSize' => '2.25rem'],
    ];
    $config = $sizes[$size] ?? $sizes['default'];
    $uniqueId = 'libres-logo-' . uniqid();
@endphp

<div class="libres-logo-wrapper {{ $animated ? 'animated' : '' }}" id="{{ $uniqueId }}" style="display: inline-flex; align-items: center; gap: 0.5rem;">
    {{-- Icono SVG --}}
    <svg 
        width="{{ (int)$config['width'] * 0.35 }}" 
        height="{{ (int)$config['height'] }}" 
        viewBox="0 0 60 60" 
        fill="none" 
        xmlns="http://www.w3.org/2000/svg"
        class="libres-icon"
    >
        {{-- Círculo de fondo --}}
        <circle 
            cx="30" 
            cy="30" 
            r="28" 
            fill="url(#gradient-bg-{{ $uniqueId }})"
            class="logo-circle {{ $animated ? 'animate-circle' : '' }}"
        />
        
        {{-- Mano levantada / Símbolo de libertad --}}
        <g class="logo-hand {{ $animated ? 'animate-hand' : '' }}">
            {{-- Palma --}}
            <path 
                d="M30 45 L25 35 L22 25 Q20 20 25 18 L28 17 L27 12 Q27 8 30 8 Q33 8 33 12 L32 17 L35 18 Q40 20 38 25 L35 35 Z" 
                fill="var(--libres-gold, #d4a520)"
                stroke="var(--libres-white, #ffffff)"
                stroke-width="1.5"
            />
            {{-- Dedos estilizados --}}
            <path 
                d="M24 25 Q22 22 24 20 M30 22 Q28 18 30 15 M36 25 Q38 22 36 20" 
                stroke="var(--libres-white, #ffffff)"
                stroke-width="1.5"
                stroke-linecap="round"
                fill="none"
            />
            {{-- Rayos de luz --}}
            <g class="logo-rays {{ $animated ? 'animate-rays' : '' }}">
                <line x1="30" y1="5" x2="30" y2="2" stroke="var(--libres-gold, #d4a520)" stroke-width="2" stroke-linecap="round"/>
                <line x1="42" y1="10" x2="45" y2="7" stroke="var(--libres-gold, #d4a520)" stroke-width="2" stroke-linecap="round"/>
                <line x1="18" y1="10" x2="15" y2="7" stroke="var(--libres-gold, #d4a520)" stroke-width="2" stroke-linecap="round"/>
                <line x1="48" y1="22" x2="52" y2="20" stroke="var(--libres-gold, #d4a520)" stroke-width="2" stroke-linecap="round"/>
                <line x1="12" y1="22" x2="8" y2="20" stroke="var(--libres-gold, #d4a520)" stroke-width="2" stroke-linecap="round"/>
            </g>
        </g>
        
        {{-- Gradientes --}}
        <defs>
            <linearGradient id="gradient-bg-{{ $uniqueId }}" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" style="stop-color: var(--libres-green, #2d8f4e)"/>
                <stop offset="100%" style="stop-color: var(--libres-green-dark, #1e7a3d)"/>
            </linearGradient>
        </defs>
    </svg>
    
    {{-- Texto LIBRES --}}
    <span class="libres-text {{ $animated ? 'animate-text' : '' }}" style="
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        font-size: {{ $config['fontSize'] }};
        font-weight: 800;
        letter-spacing: 0.05em;
        background: linear-gradient(135deg, var(--libres-green, #2d8f4e) 0%, var(--libres-gold, #d4a520) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    ">LIBRES</span>
</div>

@if($animated)
<style>
    #{{ $uniqueId }} .animate-circle {
        transform-origin: center;
        animation: pulse-circle 2s ease-in-out infinite;
    }
    
    #{{ $uniqueId }} .animate-hand {
        transform-origin: 30px 45px;
        animation: wave-hand 2.5s ease-in-out infinite;
    }
    
    #{{ $uniqueId }} .animate-rays line {
        animation: glow-rays 1.5s ease-in-out infinite;
    }
    
    #{{ $uniqueId }} .animate-rays line:nth-child(1) { animation-delay: 0s; }
    #{{ $uniqueId }} .animate-rays line:nth-child(2) { animation-delay: 0.1s; }
    #{{ $uniqueId }} .animate-rays line:nth-child(3) { animation-delay: 0.2s; }
    #{{ $uniqueId }} .animate-rays line:nth-child(4) { animation-delay: 0.3s; }
    #{{ $uniqueId }} .animate-rays line:nth-child(5) { animation-delay: 0.4s; }
    
    #{{ $uniqueId }} .animate-text {
        animation: shimmer-text 3s ease-in-out infinite;
    }
    
    @keyframes pulse-circle {
        0%, 100% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.02); opacity: 0.9; }
    }
    
    @keyframes wave-hand {
        0%, 100% { transform: rotate(0deg); }
        25% { transform: rotate(-5deg); }
        75% { transform: rotate(5deg); }
    }
    
    @keyframes glow-rays {
        0%, 100% { opacity: 1; stroke-width: 2; }
        50% { opacity: 0.5; stroke-width: 1.5; }
    }
    
    @keyframes shimmer-text {
        0%, 100% { 
            filter: brightness(1); 
        }
        50% { 
            filter: brightness(1.2); 
        }
    }
</style>
@endif

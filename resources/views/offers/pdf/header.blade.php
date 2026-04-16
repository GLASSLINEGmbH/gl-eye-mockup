<style>
    {!! $universFontCss ?? '' !!}
</style>
<div style="width: 100%; height: 100%; box-sizing: border-box; font-family: 'Univers LT Std', sans-serif; display: flex; justify-content: space-between; align-items: center; color: #000; padding: 0; margin: 0;">
    <!-- Left Container: Logo, Line, Slogan -->
    <div style="display: flex; flex-direction: column; justify-content: center; flex-grow: 1; margin-right: 1rem; padding-left: 15mm; height: 100%;"> 
            <!-- Top: Logo -->
            <div style="margin-bottom: 4px; padding-bottom: 8px; border-bottom: 1px solid #4A90E2;">
            @php 
                $logoPath = resource_path('views/offers/pdf/glassline_logo_light.webp');
                $logoData = '';
                if (file_exists($logoPath)) {
                    $logoData = base64_encode(file_get_contents($logoPath));
                }
            @endphp
            @if($logoData)
                <img src="data:image/webp;base64,{{ $logoData }}" alt="GLASSLINE" style="height: 25px; width: auto;">
            @else
                <span>GLASSLINE</span>
            @endif
            </div>

            <!-- Middle: Blue Line -->
            
            <!-- Bottom: Slogan -->
            <div style="font-size: 8pt; font-weight: bold;">
            Sicher. Transparent. Innovativ.
            </div>
    </div>

    <!-- Right Container: Big G Icon -->
    <div style="flex-shrink: 0; display: flex; align-items: center; justify-content: center; margin-left: 1rem; padding-right: 15mm; height: 100%; padding-left: 3mm">
        @php
            $iconPath = resource_path('views/offers/pdf/glassline_logo_light_small.webp');
            $iconData = '';
            if (file_exists($iconPath)) {
                $iconData = base64_encode(file_get_contents($iconPath));
            }
        @endphp
            @if($iconData)
            <img src="data:image/webp;base64,{{ $iconData }}" alt="G Icon" style="height: 50px; width: auto;">
            @endif
    </div>
</div>

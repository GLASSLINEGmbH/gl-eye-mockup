<!DOCTYPE html>
<html lang="{{ $locale ?? 'de' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('pdf.title_prefix') }} {{ $offer['number'] ?? '' }} - GLASSLINE</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'glassline-blue': '#003366',
                        'glassline-light-blue': '#4A90E2',
                    }
                }
            }
        }
    </script>
    <style>
        {!! $universFontCss ?? '' !!}

        body {
            font-family: 'Univers LT Std', sans-serif;
            color: #000;
            margin: 0;
            padding: 0;
            font-size: 10pt;
            line-height: 1.3;
        }

        /* Layout Helpers */
        .page-break {
            page-break-after: always;
        }

        .avoid-break {
            page-break-inside: avoid;
        }

        /* Tables */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            border-bottom: 2px solid #4A90E2; 
            padding: 5px;
            font-weight: bold;
            font-size: 9pt;
        }

        td {
            padding: 5px;
            vertical-align: top;
            border-bottom: 1px solid #eee;
            font-size: 9pt;
        }

        /* Blocks */
        .section-title {
            font-size: 14pt;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        .blue-underline {
            border-bottom: 2px solid #4A90E2;
            width: 100%;
            margin-top: 5px;
            margin-bottom: 20px;
        }

        .details-label {
            font-weight: bold;
            width: 120px;
            display: inline-block;
        }

        /* Utility */
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .text-sm { font-size: 9pt; }
        .text-xs { font-size: 8pt; }
        .mb-4 { margin-bottom: 1rem; }
        .mt-8 { margin-top: 2rem; }
    </style>
</head>
<body>

    {{-- 
        PAGE 1: COVER PAGE 
        Designed to match the provided "Unser Angebot zu Ihrem Bauvorhaben" screenshot strictly.
    --}}
    
    <div style="padding: 0 2rem;">
        
        {{-- Top Banner Image --}}
        {{-- Assuming 'glassline_banner.jpg' or similar exists. Using placeholder if specific banner not found. --}}
        @php
            $bannerSrc = '';
            // Try to find a banner image, or reuse main logo if no banner available, 
            // but screenshot shows a specific balcony image.
            // We'll look for 'cover-banner.webp' or similar in the folder, otherwise fallback.
            $bannerPaths = [
                resource_path('views/offers/pdf/cover-banner.webp'),
                resource_path('views/offers/pdf/cover-banner.jpg'),
                public_path('images/offer-template/cover.jpg')
            ];
            foreach($bannerPaths as $p) {
                if(file_exists($p)) {
                    $bannerSrc = 'data:image/'.pathinfo($p, PATHINFO_EXTENSION).';base64,'.base64_encode(file_get_contents($p));
                    break;
                }
            }
        @endphp
        
        @if($bannerSrc)
        <div class="mb-8 w-full" style="height: 200px; overflow: hidden; margin-bottom: 2rem;">
           <img src="{{ $bannerSrc }}" style="width: 100%; object-fit: cover;">
        </div>
        @else
        {{-- Spacer if no image --}}
        <div style="height: 50px;"></div> 
        @endif

        {{-- Main Title --}}
        <div class="mb-6">
            <h1 class="text-xl font-bold">Unser Angebot zu Ihrem Bauvorhaben</h1>
        </div>

        {{-- Customer Address Block --}}
        <div class="mb-10 text-sm">
            @if(!empty($offer['bill_to']['company'])) {{ $offer['bill_to']['company'] }}<br> @endif
            @if(!empty($offer['bill_to']['person_name'])) {{ $offer['bill_to']['person_name'] }}<br> @endif
            {{ $offer['bill_to']['line1'] }}<br>
            {{ $offer['bill_to']['zip'] }} {{ $offer['bill_to']['city'] }}
        </div>

        {{-- Divider --}}
        <div class="blue-underline"></div>

        {{-- Details Block --}}
        <div class="mb-8">
            <h2 class="section-title">Wichtige Details für die weitere Abwicklung:</h2>
            <div class="text-sm mt-2">
                <div><span class="details-label">Datum:</span> {{ $offer['date_formatted'] }}</div>
                <div><span class="details-label">Vorgang/KdNr.:</span> {{ $offer['number'] }} / {{ $offer['customer_ref'] ?? '' }}</div>
                <div><span class="details-label">Ihre Anfrage:</span> {{ __('pdf.details_inquiry_date') }} {{ $offer['date_formatted'] }}</div>
            </div>
            
            <div class="text-xs mt-4 text-gray-700">
                Es gelten unsere Verkaufs- und Lieferbedingungen für Inlandsgeschäfte, die Sie unter www.glassline.de/abgs herunterladen können oder die wir Ihnen auf Nachfrage gerne zusenden.
            </div>
        </div>

        {{-- Divider --}}
        <div class="blue-underline"></div>

        {{-- Contact Person Block --}}
        <div class="mb-8 avoid-break">
            <h2 class="section-title">Für Rückfragen stehe ich Ihnen gerne zur Verfügung:</h2>
            
            @if(!empty($offer['sales_contacts']) && count($offer['sales_contacts']) > 0)
                @foreach($offer['sales_contacts'] as $contact)
                    <div class="flex mt-4 items-center">
                        {{-- Photo --}}
                        @if(!empty($contact['image_path']))
                            @php
                                $photoPath = public_path($contact['image_path']); // Assuming partial path from DB
                                if (!file_exists($photoPath)) {
                                     $photoPath = storage_path('app/public/' . $contact['image_path']);
                                }
                                if(file_exists($photoPath)) {
                                    $photoData = base64_encode(file_get_contents($photoPath));
                                    echo '<img src="data:image/jpeg;base64,'.$photoData.'" style="width: 80px; height: 100px; object-fit: contain; margin-right: 20px; border-radius: 4px;">';
                                }
                            @endphp
                        @endif
                        
                        {{-- Details --}}
                        <div class="text-xs font-bold uppercase">
                            {{ $contact['name'] }}<br>
                            @if(!empty($contact['role']))
                                <span class="text-gray-600 font-normal normal-case" style="font-size: 8pt;">{{ $contact['role'] }}</span><br>
                            @endif
                            <br>
                            <span class="text-gray-600 font-normal normal-case">
                                {{ $contact['phone'] }}<br>
                                {{ $contact['email'] }}
                            </span>
                        </div>
                    </div>
                    @break {{-- Only show primary contact on cover for now --}}
                @endforeach
            @endif
        </div>

    </div>

    {{-- PAGE BREAK before Items --}}
    <div class="page-break"></div>

    {{-- ITEMS CONTENT --}}
    <main style="padding: 0 2rem;">
        
        {{-- "Angebot" Metadata Box for Page 2 header context if needed, or just start table --}}
        {{-- Screenshot didn't show Page 2, but typical Glassline style repeats minimal meta or just table --}}
        <div class="mb-4">
             <strong>Positionen zu Angebot {{ $offer['number'] }}</strong>
        </div>

        {{-- ITEMS TABLE --}}
        <table class="w-full mb-8">
            <thead>
                <tr>
                    <th style="width: 5%;">{{ __('pdf.table_pos') }}</th>
                    <th style="width: 15%;">{{ __('pdf.table_artikelnr') }}</th>
                    <th>{{ __('pdf.table_beschreibung') }}</th>
                    <th class="text-right" style="width: 10%;">{{ __('pdf.table_menge') }}</th>
                    <th class="text-right" style="width: 15%;">{{ __('pdf.table_preis') }}</th>
                    <th class="text-right" style="width: 10%;">{{ __('pdf.table_rabatt') }}</th>
                    <th class="text-right" style="width: 15%;">{{ __('pdf.table_betrag') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($offer['items'] as $item)
                <tr class="avoid-break">
                    <td>{{ $item['pos'] }}</td>
                    <td>
                        {{ $item['sku'] ?? $item['name'] }}
                        @if(!empty($item['image_path']))
                            {{-- Image Loading Logic --}}
                            @php
                                $imgSrc = '';
                                $checkPaths = [
                                    storage_path('app/public/' . $item['image_path']),
                                    public_path('storage/' . $item['image_path']),
                                    public_path($item['image_path'])
                                ];
                                foreach($checkPaths as $p) {
                                    if(file_exists($p) && is_file($p)) {
                                        $ext = pathinfo($p, PATHINFO_EXTENSION);
                                        $imgSrc = 'data:image/'.$ext.';base64,'.base64_encode(file_get_contents($p));
                                        break;
                                    }
                                }
                            @endphp
                            @if($imgSrc)
                                <br><img src="{{ $imgSrc }}" style="width: 40px; margin-top: 5px;">
                            @endif
                        @endif
                    </td>
                    <td>
                        <div class="font-bold">{{ $item['name'] }}</div>
                        <div class="text-xs text-gray-600">{{ $item['description'] }}</div>
                        @if(!empty($item['variantAttributes']))
                            <div class="text-xs mt-1">
                            @foreach($item['variantAttributes'] as $attr)
                                {{ $attr['name'] }}: {{ $attr['value'] }}<br>
                            @endforeach
                            </div>
                        @endif
                    </td>
                    <td class="text-right">
                        {{ $item['qty_formatted'] }} {{ $item['uom'] }}
                        @if(!empty($item['meter_formatted']))
                            <br><span class="text-xs text-gray-500">{{ $item['meter_formatted'] }} Ifm</span>
                        @endif
                    </td>
                    <td class="text-right">{{ $item['unit_price_formatted'] }}</td>
                    <td class="text-right">
                        @if(!empty($item['discount_pct_formatted']))
                            {{ $item['discount_pct_formatted'] }}%
                        @endif
                    </td>
                    <td class="text-right font-bold">{{ $item['line_total_net_formatted'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- SUMMARY --}}
        <div class="avoid-break" style="margin-left: auto; width: 40%; margin-top: 2rem;">
            <div class="flex justify-between py-1 border-t border-gray-300">
                <span>{{ __('pdf.summary_zwischensumme') }}:</span>
                <span>{{ $offer['base_subtotal_formatted'] }}</span>
            </div>
            @if(($offer['discount_amount'] ?? 0) > 0)
            <div class="flex justify-between py-1">
                <span>{{ __('pdf.summary_rabatt') }}:</span>
                <span>-{{ $offer['discount_amount_formatted'] }}</span>
            </div>
            @endif
            @if(($offer['vat_total'] ?? 0) > 0)
            <div class="flex justify-between py-1">
                <span>{{ __('pdf.summary_mwst') }} ({{ $offer['vat_rate_pct_formatted'] }}%):</span>
                <span>{{ $offer['vat_total_formatted'] }}</span>
            </div>
            @endif
            <div class="flex justify-between py-2 border-t-2 border-black font-bold text-lg mt-2">
                <span>{{ __('pdf.summary_gesamtbetrag') }}:</span>
                <span>{{ $offer['total_gross_formatted'] }}</span>
            </div>
        </div>

        {{-- NOTES --}}
        @if(!empty($offer['notes']))
        <div class="mt-8 avoid-break">
            <strong>{{ __('pdf.summary_notes') }}:</strong><br>
            {!! nl2br(e($offer['notes'])) !!}
        </div>
        @endif

    </main>
    
    {{-- Last Page Image (Optional, if fits design) --}}
    @php
        $lastPageImg = '';
        foreach(['png','jpg','webp'] as $ext) {
            $p = public_path("images/offer-template/last-page-image.{$ext}");
            if(file_exists($p)) {
                $lastPageImg = 'data:image/'.$ext.';base64,'.base64_encode(file_get_contents($p));
                break;
            }
        }
    @endphp
    @if($lastPageImg)
        <div class="page-break"></div>
        <div style="position: absolute; top:0; left:0; width: 100%; height: 100%; z-index: -1;">
            <img src="{{ $lastPageImg }}" style="width: 100%; height: 100%; object-fit: cover;">
        </div>
    @endif

</body>
</html>

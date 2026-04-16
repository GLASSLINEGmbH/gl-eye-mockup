<div class="page w-[210mm] h-[297mm] min-h-[297mm] bg-white flex flex-col">
    {{-- Header --}}
    <header class="flex-shrink-0 mt-12" style="flex-basis: 7%; min-height: 7%;">
        <div class="w-full h-full flex items-center px-16">
            <div class="flex flex-col justify-center items-start flex-grow">
                <img
                    src="data:image/webp;base64,{{ base64_encode(file_get_contents(resource_path('views/offers/pdf/glassline_logo_light.webp'))) }}"
                    alt="GLASSLINE Logo"
                    class="h-auto max-h-[60%] object-contain"
                    style="width: 200px;"
                />
                <div class="h-px bg-glassline-light-blue mt-2 mb-1 mr-8" style="width: calc(100% - 32px);"></div>
                <div class="text-black text-base font-semibold tracking-tighter leading-tight">
                    Sicher. Transparent. Innovativ.
                </div>
            </div>
            <div class="flex items-center justify-center flex-shrink-0">
                <img
                    src="data:image/webp;base64,{{ base64_encode(file_get_contents(resource_path('views/offers/pdf/glassline_logo_light_small.webp'))) }}"
                    alt="G Logo"
                    class="h-[80%] w-auto object-contain"
                    style="max-width: none;"
                />
            </div>
        </div>
    </header>

    {{-- Content --}}
    <main class="flex-grow flex-shrink min-h-0 flex flex-col" style="flex: 1; min-height: 0; overflow: hidden;">
        {{-- Top Content Section --}}
        <div class="flex-shrink-0">
            {{-- Header main image --}}
            <div class="w-full mt-12 px-16">
                <img
                    src="data:image/webp;base64,{{ base64_encode(file_get_contents(resource_path('views/offers/pdf/header-main-image.webp'))) }}"
                    alt="Header Image"
                    class="w-full h-auto object-cover"
                />
            </div>

            {{-- Customer data section --}}
            <div class="w-full mt-10 px-16">
                <h2 class="text-black text-xl font-bold mb-2 tracking-tighter leading-snug">
                    {{ __('pdf.page1_our_offer') }}
                </h2>
                <div class="text-black mt-4.5 text-sm font-medium tracking-tighter leading-tight">
                    @if(isset($offer['bill_to']))
                        @if(!empty($offer['bill_to']['company']))
                            {{ $offer['bill_to']['company'] }}
                            @if(!empty($offer['bill_to']['person_name']))
                                {{ $offer['bill_to']['person_name'] }}
                            @endif
                        @elseif(!empty($offer['bill_to']['person_name']))
                            {{ $offer['bill_to']['person_name'] }}
                        @elseif(!empty($offer['bill_to']['name']))
                            {{ $offer['bill_to']['name'] }}
                        @endif
                        @if(!empty($offer['bill_to']['line1']))
                            <br style="line-height: 1.1;">{{ $offer['bill_to']['line1'] }}
                        @endif
                        @if(!empty($offer['bill_to']['zip']) || !empty($offer['bill_to']['city']))
                            <br style="line-height: 1.1;">@if(!empty($offer['bill_to']['zip'])){{ $offer['bill_to']['zip'] }} @endif{{ $offer['bill_to']['city'] ?? '' }}
                        @endif
                    @endif
                </div>
            </div>
            <div class="w-full px-16">
                <div class="h-px bg-glassline-light-blue my-8 px-16" style="width: 40%;"></div>
            </div>

            {{-- Important details section --}}
            <div class="w-full px-16">
                <h2 class="text-black text-xl font-bold mb-2 tracking-tighter leading-snug">
                    {{ __('pdf.page1_important_details') }}
                </h2>
                <div class="text-black mt-4.5 text-sm font-medium tracking-tighter leading-tight">
                    <div style="line-height: 1.1;">
                        <strong>{{ __('pdf.page1_date') }}:</strong> {{ $offer['date_formatted'] ?? $offer['date'] ?? '' }}
                    </div>
                    <div style="line-height: 1.1; margin-top: 0.25rem;">
                        <strong>{{ __('pdf.page1_vorgang') }}:</strong>
                        @if(!empty($offer['number']))
                            {{ $offer['number'] }}
                            @if(!empty($offer['customer_ref']))
                                /{{ $offer['customer_ref'] }}
                            @endif
                        @endif
                    </div>
                    <div style="line-height: 1.1; margin-top: 0.25rem;">
                        <strong>{{ __('pdf.page1_anfrage') }}:</strong>
                        @if(!empty($offer['date_formatted']))
                            {{ __('pdf.page1_per_email') }} {{ $offer['date_formatted'] }}
                        @elseif(!empty($offer['date']))
                            {{ __('pdf.page1_per_email') }} {{ $offer['date'] }}
                        @endif
                    </div>
                </div>
                <div class="text-black text-sm mt-4 tracking-tighter leading-tight" style="line-height: 1.3;">
                    {{ __('pdf.page1_terms') }}
                </div>
            </div>
            <div class="w-full px-16">
                <div class="h-px bg-glassline-light-blue my-8 px-16" style="width: 40%;"></div>
            </div>

            {{-- Contact Text (Moved here) --}}
            <div class="w-full px-16">
                 <h2 class="text-black text-xl font-bold mb-4 tracking-tighter leading-snug">
                    {{ __('pdf.page1_contact') }}
                </h2>
            </div>
        </div>

        {{-- Contact portraits section (Centered in remaining space) --}}
        <div class="flex-grow flex flex-col justify-center px-16">
            <div class="flex gap-6 items-start">
                @if(isset($offer['sales_contacts']) && is_array($offer['sales_contacts']))
                    @foreach($offer['sales_contacts'] as $contact)
                        <div class="flex gap-3 flex-1 items-stretch" style="min-width: 0;">
                            <div class="flex-shrink-0">
                                @php
                                    $imagePath = null;
                                    $imageSrc = null;

                                    // Try explicit image path from entity first
                                    if (!empty($contact['image_path'])) {
                                        $rawPath = $contact['image_path'];
                                        
                                        // Extract path from URL if it's a full URL
                                        if (str_starts_with($rawPath, 'http://') || str_starts_with($rawPath, 'https://')) {
                                            // Extract path from URL (e.g., http://localhost:8000/storage/contact-partners/image.png -> storage/contact-partners/image.png)
                                            $parsedUrl = parse_url($rawPath);
                                            if (isset($parsedUrl['path'])) {
                                                $rawPath = ltrim($parsedUrl['path'], '/');
                                            }
                                        }
                                        
                                        // Normalize path - remove leading slash if present for storage paths
                                        $normalizedPath = ltrim($rawPath, '/');
                                        
                                        // Try multiple possible locations
                                        $pathsToCheck = [
                                            // Storage path (app/public/) - most common
                                            storage_path('app/public/' . $normalizedPath),
                                            // Public storage symlink (public/storage/)
                                            public_path('storage/' . $normalizedPath),
                                            // Public path (public/)
                                            public_path($normalizedPath),
                                            // Absolute path (if already absolute)
                                            $rawPath,
                                            // With leading slash in public
                                            public_path(ltrim($rawPath, '/')),
                                        ];

                                        foreach ($pathsToCheck as $path) {
                                            if (file_exists($path) && is_file($path)) {
                                                $imagePath = $path;
                                                break;
                                            }
                                        }
                                    }

                                    // Fallback to convention if explicit path not found
                                    if (!$imagePath) {
                                        $imageName = strtolower(str_replace(' ', '_', $contact['name'] ?? ''));
                                        $potentialPath = resource_path("views/offers/pdf/portrait_{$imageName}.webp");
                                        if (file_exists($potentialPath)) {
                                            $imagePath = $potentialPath;
                                        }
                                    }

                                    // Convert to base64 data URI if path found
                                    if ($imagePath) {
                                        $ext = pathinfo($imagePath, PATHINFO_EXTENSION);
                                        $mimeType = match(strtolower($ext)) {
                                            'jpg', 'jpeg' => 'image/jpeg',
                                            'png' => 'image/png',
                                            'webp' => 'image/webp',
                                            'gif' => 'image/gif',
                                            default => 'image/jpeg',
                                        };
                                        $imageSrc = 'data:' . $mimeType . ';base64,' . base64_encode(file_get_contents($imagePath));
                                    }
                                @endphp
                                @if($imageSrc)
                                    <img
                                        src="{{ $imageSrc }}"
                                        alt="{{ $contact['name'] ?? '' }}"
                                        class="w-20 h-20 object-contain rounded-sm"
                                    />
                                @else
                                    <div class="w-20 h-20 bg-gray-300 rounded-sm"></div>
                                @endif
                            </div>
                            <div class="flex flex-col justify-between text-black tracking-tight leading-tight" style="line-height: 1.3; font-family: 'Inter', sans-serif; min-width: 0; flex: 1; height: 80px;">
                                <div>
                                    <div class="font-semibold mb-1 uppercase text-[8px] text-gray-900">
                                        {{ strtoupper($contact['name'] ?? '') }}
                                    </div>
                                    @if(!empty($contact['role']))
                                        <div class="font-normal mb-1 text-[6px] text-gray-700">
                                            {{ $contact['role'] }}
                                        </div>
                                    @endif
                                </div>
                                <div>
                                    @if(!empty($contact['phone']))
                                        <div class="font-light mb-1 text-[7px] text-gray-600">
                                            {{ $contact['phone'] }}
                                        </div>
                                    @endif
                                    @if(!empty($contact['email']))
                                        <div class="font-light text-[7px] text-gray-600 break-all">
                                            {{ $contact['email'] }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>

        {{-- Footer --}}
        <footer class="flex-shrink-0 mt-auto" style="margin-top: auto; padding-top: 0.5rem;">
            <div class="w-full px-12 mb-1">
                <div class="h-px bg-glassline-light-blue"></div>
            </div>
            <div class="px-12 pb-4">
                <div class="flex gap-2 text-black font-light" style="font-size: 6pt; line-height: 1.0; font-family: 'Univers LT Std', 'UniversLTStd', sans-serif;">
                    <div class="flex-1" style="line-height: 1.0;">
                        <div style="margin: 0; padding: 0;">GLASSLINE GmbH Industriestraße 7-10</div>
                        <div style="margin: 0; padding: 0;">74740 Adelsheim www.glassline.de</div>
                        <div style="margin: 0; padding: 0;">info@glassline.de</div>
                        <div style="margin: 0; padding: 0;">Tel.: +49 6291-6259-01</div>
                        <div style="margin: 0; padding: 0;">Fax: +49 6291-6259-11</div>
                    </div>
                    <div class="flex-1" style="line-height: 1.0;">
                        <div style="margin: 0; padding: 0;">Geschäftsführer: Helge Schönig</div>
                        <div style="margin: 0; padding: 0;">Amtsgericht: Mannheim HRB 450781</div>
                        <div style="margin: 0; padding: 0;">USt-IdNr. DE 197 544 431 Steuer-Nr.</div>
                        <div style="margin: 0; padding: 0;">40003/07434</div>
                    </div>
                    <div class="flex-1" style="line-height: 1.0;">
                        <div style="margin: 0; padding: 0;">Bankverbindungen: Oberbank AG</div>
                        <div style="margin: 0; padding: 0;">IBAN DE31 7012 0700 1301 1004 81</div>
                        <div style="margin: 0; padding: 0;">BIC OBKLDEMX</div>
                    </div>
                    <div class="flex-1" style="line-height: 1.0;">
                        <div style="margin: 0; padding: 0;">VR Bank Heilbronn Schwäbisch Hall eG</div>
                        <div style="margin: 0; padding: 0;">IBAN DE32 6729 0110 0856 7580 00</div>
                        <div style="margin: 0; padding: 0;">BIC GENODES1SHA</div>
                    </div>
                </div>
            </div>
        </footer>
    </main>
</div>

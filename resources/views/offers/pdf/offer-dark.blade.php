<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Angebot {{ $offer['number'] ?? '' }} - GLASSLINE</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        black: '#000000',
                    }
                }
            }
        }
    </script>
    <style>
        @page {
            margin: 0;
            size: 210mm 297mm;
        }

        * {
            box-sizing: border-box;
        }

        .page {
            page-break-after: always;
        }

        .page:last-child {
            page-break-after: auto;
        }
    </style>
</head>
<body class="bg-black text-white m-0 p-0">
    {{-- Page 1 --}}
    <div class="page w-[210mm] h-[297mm] min-h-[297mm] bg-black flex flex-col">
        {{-- Header: 7% of page height --}}
        <header class="flex-shrink-0" style="flex-basis: 7%; min-height: 7%;">
            <div class="w-full h-full flex items-center justify-between px-8">
                {{-- Left side: GLASSLINE logo and tagline --}}
                <div class="flex flex-col justify-center">
                    <img 
                        src="data:image/webp;base64,{{ base64_encode(file_get_contents(resource_path('views/pdf/glassline_logo.webp'))) }}" 
                        alt="GLASSLINE Logo" 
                        class="h-auto max-h-[60%] object-contain"
                    />
                    <div class="text-white text-xs mt-1">
                        Sicher. Transparent. Innovativ.
                    </div>
                </div>
                
                {{-- Right side: Large G icon --}}
                <div class="flex items-center justify-center">
                    <img 
                        src="data:image/webp;base64,{{ base64_encode(file_get_contents(resource_path('views/pdf/header_logo small.webp'))) }}" 
                        alt="G Logo" 
                        class="h-[80%] w-auto object-contain"
                    />
                </div>
            </div>
        </header>

        {{-- Content: Expands to fill remaining space --}}
        <main class="flex-grow flex-shrink min-h-0 overflow-auto">
            {{-- Content will go here --}}
        </main>

        {{-- Footer: 8% of page height --}}
        <footer class="flex-shrink-0" style="flex-basis: 8%; min-height: 8%;">
            {{-- Footer content will go here --}}
        </footer>
    </div>

    {{-- Page 2 --}}
    <div class="page w-[210mm] h-[297mm] min-h-[297mm] bg-black flex flex-col">
        {{-- Header: 7% of page height --}}
        <header class="flex-shrink-0" style="flex-basis: 7%; min-height: 7%;">
            <div class="w-full h-full flex items-center justify-between px-8">
                {{-- Left side: GLASSLINE logo and tagline --}}
                <div class="flex flex-col justify-center">
                    <img 
                        src="data:image/webp;base64,{{ base64_encode(file_get_contents(resource_path('views/pdf/glassline_logo.webp'))) }}" 
                        alt="GLASSLINE Logo" 
                        class="h-auto max-h-[60%] object-contain"
                    />
                    <div class="text-white text-xs mt-1">
                        Sicher. Transparent. Innovativ.
                    </div>
                </div>
                
                {{-- Right side: Large G icon --}}
                <div class="flex items-center justify-center">
                    <img 
                        src="data:image/webp;base64,{{ base64_encode(file_get_contents(resource_path('views/pdf/header_logo small.webp'))) }}" 
                        alt="G Logo" 
                        class="h-[80%] w-auto object-contain"
                    />
                </div>
            </div>
        </header>

        {{-- Content: Expands to fill remaining space --}}
        <main class="flex-grow flex-shrink min-h-0 overflow-auto">
            {{-- Content will go here --}}
        </main>

        {{-- Footer: 8% of page height --}}
        <footer class="flex-shrink-0" style="flex-basis: 8%; min-height: 8%;">
            {{-- Footer content will go here --}}
        </footer>
    </div>

    {{-- Page 3 --}}
    <div class="page w-[210mm] h-[297mm] min-h-[297mm] bg-black flex flex-col">
        {{-- Header: 7% of page height --}}
        <header class="flex-shrink-0" style="flex-basis: 7%; min-height: 7%;">
            <div class="w-full h-full flex items-center justify-between px-8">
                {{-- Left side: GLASSLINE logo and tagline --}}
                <div class="flex flex-col justify-center">
                    <img 
                        src="data:image/webp;base64,{{ base64_encode(file_get_contents(resource_path('views/pdf/glassline_logo.webp'))) }}" 
                        alt="GLASSLINE Logo" 
                        class="h-auto max-h-[60%] object-contain"
                    />
                    <div class="text-white text-xs mt-1">
                        Sicher. Transparent. Innovativ.
                    </div>
                </div>
                
                {{-- Right side: Large G icon --}}
                <div class="flex items-center justify-center">
                    <img 
                        src="data:image/webp;base64,{{ base64_encode(file_get_contents(resource_path('views/pdf/header_logo small.webp'))) }}" 
                        alt="G Logo" 
                        class="h-[80%] w-auto object-contain"
                    />
                </div>
            </div>
        </header>

        {{-- Content: Expands to fill remaining space --}}
        <main class="flex-grow flex-shrink min-h-0 overflow-auto">
            {{-- Content will go here --}}
        </main>

        {{-- Footer: 8% of page height --}}
        <footer class="flex-shrink-0" style="flex-basis: 8%; min-height: 8%;">
            {{-- Footer content will go here --}}
        </footer>
    </div>
</body>
</html>

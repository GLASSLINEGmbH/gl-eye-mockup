<div class="page w-[210mm] h-[297mm] min-h-[297mm] bg-white flex flex-col">
    {{-- Content --}}
    <main class="flex-grow flex-shrink min-h-0 flex flex-col" style="flex: 1; min-height: 0; overflow: hidden;">
        <div class="px-16 py-8" style="width: 100%; height: 100%; display: flex; align-items: stretch; justify-content: stretch;">
            @php
                // Try different image extensions
                $imageExtensions = ['png', 'jpg', 'jpeg', 'webp'];
                $imageSrc = '';
                $imagePath = null;

                foreach ($imageExtensions as $ext) {
                    $path = public_path("images/offer-template/last-page-image.{$ext}");
                    if (file_exists($path)) {
                        $imagePath = $path;
                        $imageData = base64_encode(file_get_contents($path));
                        $mimeType = match($ext) {
                            'png' => 'image/png',
                            'jpg', 'jpeg' => 'image/jpeg',
                            'webp' => 'image/webp',
                            default => 'image/png',
                        };
                        $imageSrc = "data:{$mimeType};base64,{$imageData}";
                        break;
                    }
                }
            @endphp

            @if($imageSrc)
                <img
                    src="{{ $imageSrc }}"
                    alt="Last Page Image"
                    class="w-full h-full"
                    style="width: 100%; height: 100%; object-fit: contain; display: block;"
                />
            @endif
        </div>
    </main>
</div>


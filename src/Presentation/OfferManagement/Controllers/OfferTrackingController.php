<?php

declare(strict_types=1);

namespace Src\Presentation\OfferManagement\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Src\Domain\Offer\Entities\Offer;

class OfferTrackingController extends Controller
{
    public function pixel(Request $request, $offerId)
    {
        $offer = Offer::withoutGlobalScopes()->find($offerId);

        if (! $offer) {
            return $this->transparentPixel();
        }
        // Validate Hash to prevent tampering
        $expectedHash = sha1($offer->id.$offer->created_at->format('Y-m-d H:i:s'));
        $providedHash = $request->input('hash');

        if ($expectedHash !== $providedHash) {
            return $this->transparentPixel();
        }

        // Update tracking using mass assignment to be explicit
        $updateData = [
            'view_count' => $offer->view_count + 1,
        ];

        if (is_null($offer->viewed_at)) {
            $updateData['viewed_at'] = now();
        }

        $offer->update($updateData);

        return $this->transparentPixel();
    }

    private function transparentPixel()
    {
        // 1x1 Transparent PNG
        $pixel = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=');

        return response($pixel, 200, [
            'Content-Type' => 'image/png',
            'Content-Length' => strlen($pixel),
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
        ]);
    }
}

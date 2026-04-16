<?php

namespace Src\Presentation\OfferManagement\Controllers;

use App\Http\Controllers\Controller;
use Src\Application\Offer\Commands\GenerateOfferPdfCommand;
use Src\Domain\Offer\Entities\Offer;

class OfferPdfController extends Controller
{
    public function show(Offer $offer, GenerateOfferPdfCommand $command)
    {
        return $command->execute($offer);
    }
}

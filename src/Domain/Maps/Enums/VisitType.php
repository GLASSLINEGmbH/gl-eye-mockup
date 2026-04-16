<?php

declare(strict_types=1);

namespace Src\Domain\Maps\Enums;

enum VisitType: string
{
    // Interaction Types
    case Email = 'email';
    case Telephone = 'telephone';
    case OnSiteVisit = 'on_site_visit';
    case OnlineMeeting = 'online_meeting';
    case Other = 'other';
}

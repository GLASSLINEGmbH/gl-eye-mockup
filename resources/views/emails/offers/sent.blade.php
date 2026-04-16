<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $offer->offer_no }}</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    
    <div class="content">
        {!! $bodyHtml !!}
    </div>

    {{-- Tracking Pixel --}}
    <img src="{{ $trackingUrl }}" width="1" height="1" style="display:none; width:1px; height:1px; opacity:0;" alt="" />

</body>
</html>

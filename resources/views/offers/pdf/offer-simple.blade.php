<!DOCTYPE html>
<html lang="{{ $locale ?? 'de' }}">

<head>
    <meta charset="UTF-8">
    <title>Offer PDF</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Fonts */
        {!! $universFontCss ?? '' !!}

        body {
            font-family: 'Univers LT Std', sans-serif;
            margin: 0;
            padding: 0;
            /* Managed by PDF Service Margins */
            color: #000;
        }

        /* Fixed Header - Removed */
        /* Fixed Footer - Removed */

        .page-break {
            page-break-before: always;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        tr {
            page-break-inside: avoid;
        }

        th {
            text-align: left;
            padding-bottom: 5px;
            font-size: 6pt;
            font-weight: normal;
        }

        td {
            vertical-align: top;
        }
    </style>
</head>

<body>

    <!-- Header -->
    <!-- Header Removed (Using Native PDF Header) -->

    <!-- Footer -->
    <!-- Footer Removed (Using Native PDF Footer) -->

    <!-- Body -->
    <main>
        <div class="py-4">
            <!-- Banner -->
            @php
                $bannerSrc = '';
                foreach ([
                    resource_path('views/offers/pdf/header-main-image.webp'),
                    resource_path('views/offers/pdf/header-main-image.png'),
                    resource_path('views/offers/pdf/cover-banner.png'),
                    public_path('images/offer-template/cover.jpg')
                ] as $p) {
                    if (file_exists($p)) {
                        $bannerSrc = 'data:image/' . pathinfo($p, PATHINFO_EXTENSION) . ';base64,' . base64_encode(file_get_contents($p));
                        break;
                    }
                }
            @endphp
            @if($bannerSrc)
                <div class="mb-8 w-full">
                    <img src="{{ $bannerSrc }}" style="width: 100%; height: auto;">
                </div>
            @endif

            <!-- Title & Address -->
            <div class="mt-12">
                <!-- Title -->
                <h1 class="font-bold text-lg mb-2" style="font-size: 14pt; font-weight: 700;">
                    {{ __('pdf.page1_title') }}
                </h1>

                <!-- Address -->
                <div class="text-sm" style="font-size: 10pt; line-height: 1.15;">
                    @if(!empty($offer['bill_to']['company']))
                        {{ $offer['bill_to']['company'] }}<br>
                    @endif

                    @if(!empty($offer['bill_to']['person_name']) && (empty($offer['bill_to']['company']) || stripos($offer['bill_to']['company'], $offer['bill_to']['person_name']) === false))
                        {{ $offer['bill_to']['person_name'] }}<br>
                    @endif

                    {{ $offer['bill_to']['line1'] }}<br>
                    {{ $offer['bill_to']['zip'] }} {{ $offer['bill_to']['city'] }}
                </div>
            </div>

            <!-- Separator -->
            <div style="width: 40%; height: 1px; background-color: #4A90E2;" class="my-8"></div>

            <!-- Details Block -->
            <div class="mb-12">
                <h2 class="font-bold mb-2 section-title" style="font-size: 11pt;">
                    {{ __('pdf.page1_important_details') }}
                </h2>
                <div class="text-sm" style="font-size: 10pt; line-height: 1.4;">
                    <div><span class="font-bold">{{ __('pdf.page1_date') }}:</span> {{ $offer['date_formatted'] }}</div>
                    <div><span class="font-bold">{{ __('pdf.page1_process_customer') }}:</span> {{ $offer['number'] }} /
                        {{ $offer['customer_ref'] ?? '' }}
                    </div>
                    <div><span class="font-bold">{{ __('pdf.page1_your_inquiry') }}:</span>
                        {{ __('pdf.page1_per_email') }} {{ $offer['date_formatted'] }}</div>
                </div>

                <div class="mt-4" style="font-size: 10pt; line-height: 1.3; font-weight: normal; color: #444;">
                    {{ __('pdf.page1_terms') }}
                </div>

                <!-- Separator -->
                <div style="width: 40%; height: 1px; background-color: #4A90E2;" class="my-8"></div>
            </div>

            <!-- Contact Partners -->
            @if(!empty($offer['sales_contacts']))
                <div class="">
                    <h3 class="font-bold mb-6 section-title" style="font-size: 11pt;">
                        {{ __('pdf.page1_contact_availability') }}
                    </h3>

                    <div class="flex flex-wrap gap-6 mt-12">
                        @foreach($offer['sales_contacts'] as $contact)
                            <div class="flex items-start mb-4 gap-3" style="min-width: 50mm; width: 30%;">
                                <!-- Image -->
                                <div class="flex-shrink-0">
                                    @php
                                        $imgSrc = '';
                                        if (!empty($contact['image_path'])) {
                                            $p = public_path($contact['image_path']);
                                            if (file_exists($p)) {
                                                $imgSrc = 'data:image/' . pathinfo($p, PATHINFO_EXTENSION) . ';base64,' . base64_encode(file_get_contents($p));
                                            } elseif (file_exists(storage_path('app/public/' . $contact['image_path']))) {
                                                $p = storage_path('app/public/' . $contact['image_path']);
                                                $imgSrc = 'data:image/' . pathinfo($p, PATHINFO_EXTENSION) . ';base64,' . base64_encode(file_get_contents($p));
                                            }
                                        }
                                    @endphp
                                    @if($imgSrc)
                                        <img src="{{ $imgSrc }}"
                                            style="width: 70px; height: 70px; object-fit: contain; border-radius: 4px;">
                                    @else
                                        <div style="width: 70px; height: 70px; background-color: #eee; border-radius: 4px;"></div>
                                    @endif
                                </div>

                                <!-- Details -->
                                <div class="text-xs" style="font-size: 7.5pt; line-height: 1.25;">
                                    <div class="font-bold uppercase mb-0.5">{{ $contact['name'] }}</div>
                                    @if(!empty($contact['role']))
                                        <div class="mb-2" style="font-size: 6.5pt;">{{ $contact['role'] }}</div>
                                    @endif

                                    <div>{{ $contact['phone'] }}</div>
                                    <div>{{ $contact['email'] }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </main>

    <!-- Page 2: Items & Calculation -->
    <div class="page-break"></div>

    <div style="padding: 1rem 0; width: 100%;">
        <div style="margin-bottom: 2rem; font-size: 9pt; font-style: italic; color: #4b5563;">
            {{ __('pdf.page2_greeting_salutation') }}<br><br>
            {{ __('pdf.page2_greeting_thanks') }}<br>
            {{ __('pdf.page2_greeting_offer') }}
        </div>

        <!-- Items Table -->
        <table style="width: 100%; border-collapse: collapse; margin-bottom: 2rem;">
            <thead>
                <tr style="border-bottom: 2px solid #3b82f6; text-transform: uppercase; color: #1f2937;">
                    <th style="width: 5%; text-align: left; padding: 4px; font-size: 6pt;">{{ __('pdf.table_pos') }}
                    </th>
                    <th style="width: 15%; text-align: left; padding: 4px; font-size: 6pt;">
                        {{ __('pdf.table_item_number') }}</th>
                    <th style="width: 35%; text-align: left; padding: 4px; font-size: 6pt;">
                        {{ __('pdf.table_description') }}</th>
                    <th style="width: 9%; text-align: right; padding: 4px; font-size: 6pt;">
                        {{ __('pdf.table_quantity') }}</th>
                    <th style="width: 9%; text-align: right; padding: 4px; font-size: 6pt;">{{ __('pdf.table_meter') }}
                    </th>
                    <th style="width: 9%; text-align: right; padding: 4px; font-size: 6pt;">{{ __('pdf.table_price') }}
                    </th>
                    <th style="width: 7%; text-align: right; padding: 4px; font-size: 6pt;">
                        {{ __('pdf.table_discount') }}</th>
                    <th style="width: 11%; text-align: right; padding: 4px; font-size: 6pt;">
                        {{ __('pdf.table_amount') }}</th>
                </tr>
            </thead>
            <tbody style="color: #4b5563; font-size: 6pt;">
                @foreach($offer['items'] as $index => $item)
                    <tr style="border-bottom: 1px solid #e5e7eb;">
                        <td style="padding: 1.5rem 4px; vertical-align: top;">{{ $index + 1 }}</td>
                        <td style="padding: 1.5rem 4px; vertical-align: top;">{{ $item['sku'] ?? '' }}</td>
                        <td style="padding: 1.5rem 4px; vertical-align: top;">
                            <div style="font-weight: bold; margin-bottom: 0.75rem;">{{ $item['name'] }}</div>
                            <div style="display: flex;">
                                @if(!empty($item['image_url']))
                                    <div
                                        style="width: 80px; height: 80px; background-color: #fff; border-radius: 0.5rem; overflow: hidden; margin-right: 1.5rem; flex-shrink: 0;">
                                        <img src="{{ $item['image_url'] }}"
                                            style="width: 100%; height: 100%; object-fit: contain; transform: scale(3.5);">
                                    </div>
                                @endif
                                <div style="line-height: 1.6;">
                                    @foreach($item['attributes'] as $attr)
                                        {{ $attr['name'] }}: {{ $attr['value'] }}<br>
                                    @endforeach
                                </div>
                            </div>
                        </td>
                        <td style="padding: 1.5rem 4px; vertical-align: top; text-align: right;">
                            {{ $item['qty_formatted'] }}</td>
                        <td style="padding: 1.5rem 4px; vertical-align: top; text-align: right;">
                            {{ $item['meter_formatted'] ?? '-' }}</td>
                        <td style="padding: 1.5rem 4px; vertical-align: top; text-align: right; white-space: nowrap;">
                            {{ $item['price_formatted'] }}{{ $item['uom'] ? ' / ' . $item['uom'] : '' }}
                        </td>
                        <td style="padding: 1.5rem 4px; vertical-align: top; text-align: right;">
                            {{ $item['discount_display'] ?? '-' }}</td>
                        <td style="padding: 1.5rem 4px; vertical-align: top; text-align: right;">
                            {{ $item['total_formatted'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Summary & Totals -->
        <div style="width: 100%; overflow: hidden; margin-bottom: 3rem;">
            <table style="width: 40%; float: right; border-collapse: collapse; font-size: 6.5pt;">
                <tr>
                    <td style="font-weight: bold; padding-bottom: 2px;">{{ __('pdf.summary_subtotal') }}:</td>
                    <td style="text-align: right; font-weight: bold; padding-bottom: 2px;">
                        {{ $offer['base_subtotal_formatted'] ?? '' }}</td>
                </tr>
                @if($offer['global_discount_pct'] > 0)
                    <tr>
                        <td style="padding-bottom: 2px;">{{ __('pdf.summary_discount') }}
                            ({{ number_format((float) $offer['global_discount_pct'], 1, ',', '.') }}%):</td>
                        <td style="text-align: right; padding-bottom: 2px;">-{{ $offer['discount_amount_formatted'] }}</td>
                    </tr>
                @endif
                <tr>
                    <td style="padding-bottom: 2px;">{{ __('pdf.summary_transport') }}:</td>
                    <td style="text-align: right; padding-bottom: 2px;">{{ $offer['transport_cost_formatted'] }}</td>
                </tr>
                <tr>
                    <td style="padding-bottom: 2px;">{{ __('pdf.summary_packaging') }}:</td>
                    <td style="text-align: right; padding-bottom: 2px;">{{ $offer['packaging_cost_formatted'] }}</td>
                </tr>
                <tr>
                    <td style="padding-bottom: 4px; border-bottom: 1px solid #ddd;">{{ __('pdf.summary_vat') }}
                        ({{ $offer['vat_rate_pct_formatted'] }}%):</td>
                    <td style="text-align: right; padding-bottom: 4px; border-bottom: 1px solid #ddd;">
                        {{ $offer['vat_total_formatted'] }}</td>
                </tr>
                <tr>
                    <td style="font-weight: bold; font-size: 7.5pt; padding-top: 4px;">{{ __('pdf.summary_total') }}:
                    </td>
                    <td style="text-align: right; font-weight: bold; font-size: 7.5pt; padding-top: 4px;">
                        {{ $offer['total_gross_formatted'] }}</td>
                </tr>
            </table>
        </div>

        <!-- Footer Details (Terms) -->
        <div style="clear: both; margin-top: 2rem;">
            <table style="width: 100%; border-collapse: collapse; font-size: 6pt; color: #4b5563; line-height: 1.4;">
                <tr>
                    <td style="width: 30%; font-weight: bold; padding-bottom: 4px;">{{ __('pdf.terms_payment') }}:</td>
                    <td style="width: 70%; padding-bottom: 4px;">{{ $offer['payment_term_name'] }}</td>
                </tr>
                <tr>
                    <td style="width: 30%; font-weight: bold; padding-bottom: 4px;">{{ __('pdf.terms_delivery') }}:</td>
                    <td style="width: 70%; padding-bottom: 4px;">{{ $offer['delivery_term_name'] }}</td>
                </tr>
                <tr>
                    <td style="width: 30%; font-weight: bold; padding-bottom: 4px;">
                        {{ __('pdf.terms_shipping_method') }}:</td>
                    <td style="width: 70%; padding-bottom: 4px;">{{ $offer['shipping_method_name'] }}</td>
                </tr>
            </table>
        </div>

        @if(!empty($offer['notes']))
            <!-- Separator above Notes -->
            <div style="height: 1px; background-color: #ddd; width: 100%; margin: 2rem 0; clear: both;"></div>

            <div style="width: 70%; font-size: 7pt; line-height: 1.6;">
                <div style="font-weight: bold; text-transform: uppercase; color: #6b7280; margin-bottom: 0.25rem;">
                    {{ __('pdf.summary_notes') }}</div>
                <div style="color: #4b5563;">{!! nl2br(e($offer['notes'])) !!}</div>
            </div>
        @endif
    </div>

</body>

</html>
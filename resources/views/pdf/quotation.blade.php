<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <style>
        @page { margin: 20px; }
        body { font-family: 'Helvetica', 'Arial', sans-serif; color: #333; margin: 0; padding: 20px; line-height: 1.4; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #333; padding-bottom: 30px; position: relative; }
        .logo { position: absolute; right: 0; top: 0; max-height: 70px; }
        .title { font-size: 28px; font-weight: bold; text-transform: uppercase; color: #000; margin-top: 20px; }
        
        .info-table { width: 100%; margin-bottom: 20px; }
        .date-cell { color: #ff4444; font-weight: bold; font-size: 14px; text-align: left; }
        .quotation-no-cell { text-align: right; font-weight: bold; font-size: 14px; color: #000; }
        
        .customer-info { margin-bottom: 25px; border-left: 5px solid #ff4444; padding-left: 20px; background-color: #fffafa; padding-top: 10px; padding-bottom: 10px; }
        .customer-title { font-weight: bold; margin: 0; font-size: 16px; color: #000; }
        .customer-text { margin: 5px 0 0 0; font-size: 13px; color: #444; }
        
        .option-section { margin-bottom: 40px; }
        .option-header { font-size: 20px; font-weight: bold; color: #ff4444; margin-bottom: 15px; text-transform: uppercase; border-top: 1px solid #ddd; padding-top: 15px; }
        
        .segment-card { background-color: #f9f9f9; border: 1px solid #e0e0e0; border-radius: 10px; padding: 15px; margin-bottom: 20px; }
        .segment-header { font-weight: bold; font-size: 15px; color: #000; border-bottom: 1px dashed #bbb; padding-bottom: 8px; margin-bottom: 12px; text-transform: uppercase; }
        
        .details-table { width: 100%; border-collapse: collapse; font-size: 12px; }
        .details-table td { vertical-align: top; padding: 5px; }
        .label { color: #666; font-size: 10px; text-transform: uppercase; font-weight: bold; margin-bottom: 2px; }
        .value { color: #000; font-weight: 500; font-size: 13px; }
        .airport-code { font-weight: bold; color: #ff4444; }
        
        .fare-summary { background-color: #fff5f5; border: 1px solid #ffdada; padding: 15px; border-radius: 10px; margin-top: 15px; }
        .fare-title { font-weight: bold; color: #ff4444; font-size: 14px; text-transform: uppercase; border-bottom: 1px solid #ffdada; padding-bottom: 5px; margin-bottom: 10px; }
        .fare-table { width: 100%; border-collapse: collapse; font-size: 14px; }
        .fare-table td { padding: 5px 0; border-bottom: 1px solid #fff0f0; }
        .fare-value { text-align: right; color: #ff4444; font-weight: bold; font-size: 15px; }
        
        .footer { margin-top: 40px; }
        .preparer { font-size: 14px; color: #000; margin-bottom: 20px; }
        .preparer-name { color: #ff4444; font-weight: bold; }
        
        .terms-box { border-top: 2px solid #333; padding-top: 15px; margin-top: 30px; }
        .terms-title { font-weight: bold; font-size: 14px; color: #000; margin-bottom: 8px; }
        .terms-list { padding-left: 20px; margin: 0; font-size: 12px; color: #333; }
        .terms-list li { margin-bottom: 4px; }
        
        .company-contact { margin-top: 25px; font-size: 13px; color: #ff4444; line-height: 1.6; }
        .company-name { font-weight: bold; font-size: 15px; color: #ff4444; text-transform: uppercase; }
        
        .disclaimer { text-align: center; margin-top: 30px; font-size: 10px; color: #999; border-top: 1px solid #eee; padding-top: 15px; }
    </style>
</head>
<body>
    <div class="header">
        @php
            $logoPath = public_path('images/travel-data-logo-cropped.png');
            $logoBase64 = '';
            if (file_exists($logoPath)) {
                $type = pathinfo($logoPath, PATHINFO_EXTENSION);
                $data = file_get_contents($logoPath);
                $logoBase64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
            }
        @endphp

        @if($logoBase64)
            <img src="{{ $logoBase64 }}" class="logo">
        @elseif($business && $business->avatar)
            @php
                $avatarPath = ltrim($business->avatar, '/');
                $fullPath = public_path($avatarPath);
                $base64 = '';
                if (file_exists($fullPath)) {
                    $type = pathinfo($fullPath, PATHINFO_EXTENSION);
                    $data = file_get_contents($fullPath);
                    $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
                }
            @endphp
            @if($base64)
                <img src="{{ $base64 }}" class="logo">
            @endif
        @endif
        <div class="title">Quotation</div>
    </div>

    <table class="info-table">
        <tr>
            <td class="date-cell">{{ $date }}</td>
            <td class="quotation-no-cell">Quotation No: <span style="color: #ff4444;">{{ $quotationNo }}</span></td>
        </tr>
    </table>

    <div class="customer-info">
        <p class="customer-title">TRAVEL ARRANGEMENTS FOR <span style="color: #ff4444;">VALUED CUSTOMER</span></p>
        <p class="customer-text">We thank you for your inquiry. We are pleased to forward the following Air Ticket details for your request. Please advise preference in order to proceed.</p>
    </div>

    @foreach($flights as $index => $flight)
        <div class="option-section">
            <div class="option-header">Option {{ $index + 1 }}</div>
            
            @foreach($flight['flightInfo'] as $segment)
                <div class="segment-card">
                    <div class="segment-header">
                        @php
                            $airlineCode = $segment['airlineCode'] ?? substr($segment['flightCode'] ?? '', 0, 2);
                            $airlineName = $airlineNames[strtoupper(trim($airlineCode))] ?? $airlineCode;
                            
                            try {
                                $depTime = \Carbon\Carbon::createFromFormat('dmy,H:i', $segment['departureTime']);
                                $arrTime = \Carbon\Carbon::createFromFormat('dmy,H:i', $segment['arrivalTime']);
                            } catch (\Exception $e) {
                                // Fallback to basic parse if format differs
                                $depTime = \Carbon\Carbon::parse(str_replace(',', ' ', $segment['departureTime']));
                                $arrTime = \Carbon\Carbon::parse(str_replace(',', ' ', $segment['arrivalTime']));
                            }
                        @endphp
                        {{ $airlineName }} ({{ $segment['flightCode'] }}{{ $segment['flightNumber'] }}) — {{ $depTime->format('D, M jS') }}
                    </div>


                    <table class="details-table">
                        <tr>
                            <td style="width: 50%; padding-right: 15px;">
                                <div class="label">Class of Service</div>
                                <div class="value">{{ $segment['classType'] ?? 'ECONOMY' }}</div>
                                
                                <div style="margin-top: 12px;">
                                    <div class="label">Departure</div>
                                    <div class="value" style="font-weight: bold;">{{ $depTime->format('l, F j, Y h:i A') }}</div>
                                    <div class="value">{{ $airportNames[$segment['departureAirport']] ?? $segment['departureAirport'] }} (<span class="airport-code">{{ $segment['departureAirport'] }}</span>)</div>
                                    <div class="value" style="color: #666; font-size: 11px;">Terminal: {{ $segment['departureTerminal'] ?? 'N/A' }}</div>
                                </div>

                                <div style="margin-top: 12px;">
                                    <div class="label">Duration</div>
                                    <div class="value">{{ $segment['duration'] ?? 'N/A' }}</div>
                                </div>
                            </td>
                            <td style="width: 50%; border-left: 1px solid #ddd; padding-left: 15px;">
                                <div class="label">Aircraft</div>
                                <div class="value">{{ $segment['aircraft'] ?? 'N/A' }}</div>

                                <div style="margin-top: 12px;">
                                    <div class="label">Arrival</div>
                                    <div class="value" style="font-weight: bold;">{{ $arrTime->format('l, F j, Y h:i A') }}</div>
                                    <div class="value">{{ $airportNames[$segment['arrivalAirport']] ?? $segment['arrivalAirport'] }} (<span class="airport-code">{{ $segment['arrivalAirport'] }}</span>)</div>
                                    <div class="value" style="color: #666; font-size: 11px;">Terminal: {{ $segment['arrivalTerminal'] ?? 'N/A' }}</div>
                                </div>

                                <div style="margin-top: 12px;">
                                    <div class="label">Baggage</div>
                                    <div class="value">Checked: {{ $segment['checkedBaggage'] ?? '0 KG' }} | Cabin: {{ $segment['cabinBaggage'] ?? '0 KG' }}</div>
                                </div>
                            </td>
                        </tr>
                    </table>
                </div>
            @endforeach

            @if(isset($flight['price']['fares']) && count($flight['price']['fares']) > 0 && isset($flight['price']['fares'][0]['parsedRules']))
                @php
                    $fareRules = $flight['price']['fares'][0]['parsedRules']['fareRules'] ?? null;
                    $parsedBaggage = $flight['price']['fares'][0]['parsedRules']['baggage'] ?? null;
                @endphp
                <div class="fare-summary" style="margin-bottom: 15px;">
                    <div class="fare-title">Baggage & Fare Rules</div>
                    <table class="details-table">
                        <tr>
                            <td style="width: 50%; padding-right: 15px;">
                                <div class="label" style="color:#ff4444; margin-bottom:5px;">Detailed Baggage Allowance</div>
                                @if($parsedBaggage && count($parsedBaggage) > 0)
                                    <ul style="margin: 0; padding-left: 15px; font-size: 13px;">
                                        @foreach($parsedBaggage as $bag)
                                            <li>{{ $bag['segment'] ?? '' }}: <strong>{{ $bag['allowance'] ?? '' }}</strong></li>
                                        @endforeach
                                    </ul>
                                @else
                                    <div class="value">Not Available</div>
                                @endif
                            </td>
                            <td style="width: 50%; border-left: 1px solid #ddd; padding-left: 15px;">
                                <div class="label" style="color:#ff4444; margin-bottom:5px;">Fare Rules</div>
                                @if($fareRules)
                                    <ul style="margin: 0; padding-left: 15px; font-size: 13px;">
                                        <li>Refund: <strong>{{ $fareRules['refund'] ?? 'N/A' }}</strong></li>
                                        <li>Change: <strong>{{ $fareRules['change'] ?? 'N/A' }}</strong></li>
                                        <li>Cancel: <strong>{{ $fareRules['cancellation'] ?? 'N/A' }}</strong></li>
                                        <li>No-show: <strong>{{ $fareRules['noShow'] ?? 'N/A' }}</strong></li>
                                    </ul>
                                @elseif(isset($flight['price']['fares'][0]['rules']))
                                    <div class="value">
                                        Change Fee: {{ $flight['price']['fares'][0]['rules']['changeFee'] ?? 'N/A' }}<br>
                                        Cancel Fee: {{ $flight['price']['fares'][0]['rules']['cancelFee'] ?? 'N/A' }}
                                    </div>
                                @else
                                    <div class="value">Please contact airline for fare rules.</div>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
            @endif

            <div class="fare-summary">
                <div class="fare-title">Fare Summary</div>
                <table class="fare-table">
                    @foreach($flight['price']['passengerDetails'] as $pax)
                        <tr>
                            <td>Per {{ $pax['passengerType'] }}</td>
                            <td class="fare-value">LKR {{ number_format($pax['finalPrice'] ?? 0, 2) }}</td>
                        </tr>
                    @endforeach
                </table>
            </div>
        </div>
    @endforeach

    <div class="footer">
        <div class="preparer">
            <strong>Prepared by:</strong> <span class="preparer-name">{{ $user->name }}</span>
        </div>
        
        <div class="terms-box">
            <div class="terms-title">TERMS AND CONDITIONS</div>
            <ul class="terms-list">
                <li>Please note all quoted fares are inclusive of taxes, service charges and subject to availability.</li>
                <li>Please note fares and taxes are not guaranteed until ticketed and subject to change without prior notice.</li>
                <li>No seats have been blocked and prices are subject to availability and as per airline regulations.</li>
                <li>Above rates are subject to additional penalties for Refunds, Date Changes & No-show.</li>
                <li>Please note that most special fare tickets have more restrictions than normal fare.</li>
            </ul>
        </div>

        <div class="company-contact">
            <div class="company-name">{{ $business->business_name ?? 'Travel Company (Pvt) Ltd.' }}</div>
            <div>{{ $business->address ?? 'No. 7, Galle Road, Colombo 03.' }}</div>
            <div>Phone: {{ $business->phone ?? '+94 112 599 433' }}</div>
            <div>E-mail: {{ $business->email ?? 'travelcompany@gmail.com' }}</div>
        </div>
        
        <div class="disclaimer">
            Prices are subject to availability at the time of booking. Generated by TravelData Flight System.
            <br>© {{ date('Y') }} TravelData. All rights reserved.
        </div>
    </div>
</body>
</html>

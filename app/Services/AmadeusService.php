<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Log;
use SimpleXMLElement;

class AmadeusService
{
    protected string $endpoint;
    protected string $username;
    protected string $password;
    protected string $office;

    public function __construct()
    {
        $this->endpoint = config('services.amadeus.endpoint');
        $this->username = config('services.amadeus.username');
        $this->password = config('services.amadeus.password');
        $this->office   = config('services.amadeus.office');
    }

    public function masterPricerTravelBoardSearch(array $params = []): array
    {
        try {
            // Generate WS-Security credentials
            $nonce = random_bytes(16);
            $timestamp = gmdate("Y-m-d\TH:i:s\Z");
            $encodedNonce = base64_encode($nonce);
            $passDigest = base64_encode(sha1($nonce . $timestamp . sha1($this->password, true), true));

            // Build SOAP Envelope
            $soap = $this->buildSoapRequest($encodedNonce, $passDigest, $timestamp, $params);

            // Send Request
            $response = $this->sendRequest($soap);

            // Convert XML to JSON Array
            return $this->xmlToJson($response);
        } catch (\Throwable $e) {
            Log::error('MasterPricerTravelBoardSearch failed', [
                'error' => $e->getMessage(),
                'params' => $params
            ]);
            throw $e;
        }
    }

    protected function buildSoapRequest(string $encodedNonce, string $passDigest, string $timestamp, array $params): string
    {
        $departure   = $params['departure'] ?? 'CMB';
        $arrival     = $params['arrival'] ?? 'DXB';
        $date        = $params['date'] ?? '310825';
        $passengers  = $params['passengers'] ?? ['ADT' => 1];
        $classType   = $params['class_type'] ?? null;
        $returnDate  = $params['return_date'] ?? null;
        $ismultiway  = $params['ismultiway'] ?? null; // expected array of segments

        // Build passenger references dynamically
        $paxReferences = '';
        $ref = 1;
        $totalPassengers = 0;
        foreach ($passengers as $ptc => $count) {
            for ($i = 0; $i < $count; $i++) {
                $paxReferences .= "
            <paxReference>
                <ptc>{$ptc}</ptc>
                <traveller>
                    <ref>{$ref}</ref>
                </traveller>
            </paxReference>";
                $ref++;
                $totalPassengers++;
            }
        }

        // Cabin preferences
        $classTypeBlock = '';
        if ($classType) {
            $cabins = explode(',', $classType);
            $cabinXml = '';
            foreach ($cabins as $cabin) {
                $cabinXml .= "
                <cabinId>
                    <cabin>{$cabin}</cabin>
                </cabinId>";
            }
            $classTypeBlock = "
            <travelFlightInfo>
                {$cabinXml}
            </travelFlightInfo>";
        }


        $body = '';

        // ✅ MULTICITY SUPPORT
        if (!empty($ismultiway) && is_array($ismultiway)) {
            $itineraries = '';

            $segRef = 1;
            foreach ($ismultiway as $segment) {
                $segDeparture = $segment['departure'] ?? '';
                $segArrival   = $segment['arrival'] ?? '';
                $segDate      = $segment['date'] ?? '';

                $itineraries .= "
            <itinerary>
                <requestedSegmentRef>
                    <segRef>{$segRef}</segRef>
                </requestedSegmentRef>
                <departureLocalization>
                    <departurePoint>
                        <locationId>{$segDeparture}</locationId>
                    </departurePoint>
                </departureLocalization>
                <arrivalLocalization>
                    <arrivalPointDetails>
                        <locationId>{$segArrival}</locationId>
                    </arrivalPointDetails>
                </arrivalLocalization>
                <timeDetails>
                    <firstDateTimeDetail>
                        <date>{$segDate}</date>
                    </firstDateTimeDetail>
                </timeDetails>
            </itinerary>";
                $segRef++;
            }

// Build body with itinerary first, then fareOptions (Amadeus expects this order)
        $body = "<soapenv:Body>
<Fare_MasterPricerTravelBoardSearch>
<numberOfUnit>
<unitNumberDetail>
<numberOfUnits>50</numberOfUnits>
<typeOfUnit>RC</typeOfUnit>
</unitNumberDetail>
<unitNumberDetail>
<numberOfUnits>{$totalPassengers}</numberOfUnits>
<typeOfUnit>PX</typeOfUnit>
</unitNumberDetail>
</numberOfUnit>
{$paxReferences}
<fareOptions>
<pricingTickInfo>
<pricingTicketing>
<priceType>RP</priceType>
</pricingTicketing>
</pricingTickInfo>
</fareOptions>
{$classTypeBlock}
<itinerary>
<requestedSegmentRef>
<segRef>1</segRef>
</requestedSegmentRef>
<departureLocalization>
<departurePoint>
<locationId>{$departure}</locationId>
</departurePoint>
</departureLocalization>
<arrivalLocalization>
<arrivalPointDetails>
<locationId>{$arrival}</locationId>
</arrivalPointDetails>
</arrivalLocalization>
<timeDetails>
<firstDateTimeDetail>
<date>{$date}</date>
</firstDateTimeDetail>
</timeDetails>
</itinerary>
</Fare_MasterPricerTravelBoardSearch>
</soapenv:Body>";


        } else {
            // ✅ NORMAL ONE-WAY / ROUND-TRIP BODY
            $roundTrip = '';
            if (!empty($returnDate)) {
                $roundTrip = "
             <itinerary>
                   <requestedSegmentRef>
                     <segRef>2</segRef>
                   </requestedSegmentRef>
                   <departureLocalization>
                     <departurePoint>
                       <locationId>{$departure}</locationId>
                     </departurePoint>
                   </departureLocalization>
                   <arrivalLocalization>
                     <arrivalPointDetails>
                       <locationId>{$arrival}</locationId>
                     </arrivalPointDetails>
                   </arrivalLocalization>
                   <timeDetails>
                     <firstDateTimeDetail>
                       <date>{$returnDate}</date>
                     </firstDateTimeDetail>
                   </timeDetails>
             </itinerary>";
            }

            $body = "<soapenv:Body>
<Fare_MasterPricerTravelBoardSearch>
<numberOfUnit>
<unitNumberDetail>
<numberOfUnits>{$totalPassengers}</numberOfUnits>
<typeOfUnit>PX</typeOfUnit>
</unitNumberDetail>
<unitNumberDetail>
<numberOfUnits>50</numberOfUnits>
<typeOfUnit>RC</typeOfUnit>
</unitNumberDetail>
</numberOfUnit>
{$paxReferences}
<fareOptions>
<pricingTickInfo>
<pricingTicketing>
<priceType>RP</priceType>
</pricingTicketing>
</pricingTickInfo>
</fareOptions>
{$classTypeBlock}
<itinerary>
<requestedSegmentRef>
<segRef>1</segRef>
</requestedSegmentRef>
<departureLocalization>
<departurePoint>
<locationId>{$departure}</locationId>
</departurePoint>
</departureLocalization>
<arrivalLocalization>
<arrivalPointDetails>
<locationId>{$arrival}</locationId>
</arrivalPointDetails>
</arrivalLocalization>
<timeDetails>
<firstDateTimeDetail>
<date>{$date}</date>
</firstDateTimeDetail>
</timeDetails>
</itinerary>
{$roundTrip}
</Fare_MasterPricerTravelBoardSearch>
</soapenv:Body>";
        }

        return <<<XML
<soapenv:Envelope
  xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/"
  xmlns:sec="http://xml.amadeus.com/2010/06/Security_v1"
  xmlns:wsse="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-secext-1.0.xsd"
  xmlns:wsu="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-utility-1.0.xsd"
  xmlns:wsa="http://www.w3.org/2005/08/addressing">

  <soapenv:Header>
    <wsa:MessageID>urn:uuid:12345678-1234-5678-90ab-abcdefabcdef</wsa:MessageID>
    <add:Action xmlns:add="http://www.w3.org/2005/08/addressing">http://webservices.amadeus.com/FMPTBQ_24_1_1A</add:Action>
    <wsa:To>{$this->endpoint}</wsa:To>

    <wsse:Security>
      <wsse:UsernameToken wsu:Id="UsernameToken-1">
        <wsse:Username>{$this->username}</wsse:Username>
        <wsse:Nonce>{$encodedNonce}</wsse:Nonce>
        <wsse:Password Type="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-username-token-profile-1.0#PasswordDigest">{$passDigest}</wsse:Password>
        <wsu:Created>{$timestamp}</wsu:Created>
      </wsse:UsernameToken>
    </wsse:Security>

    <sec:AMA_SecurityHostedUser>
      <sec:UserID AgentDutyCode="SU" RequestorType="U" PseudoCityCode="{$this->office}" POS_Type="1"/>
    </sec:AMA_SecurityHostedUser>
  </soapenv:Header>
  {$body}
</soapenv:Envelope>
XML;
    }

    protected function sendRequest(string $soap): string
    {

        $ch = curl_init($this->endpoint);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                "Content-Type: text/xml; charset=utf-8",
                "SOAPAction: http://webservices.amadeus.com/FMPTBQ_24_1_1A",
                "Content-Length: " . strlen($soap),
            ],
            CURLOPT_POSTFIELDS => $soap,
            CURLOPT_SSL_VERIFYPEER => false, // disable in dev only
            CURLOPT_SSL_VERIFYHOST => false, // disable in dev only
        ]);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            $error = curl_error($ch);
            Log::error('SOAP request failed', ['error' => $error]);
            throw new Exception('SOAP request failed: ' . $error);
        }

        curl_close($ch);

        $this->logSoapRequestResponse('Fare_MasterPricerTravelBoardSearch', $soap, $response);

        return $response;
    }

    public function getFarePricingWithRules(array $params = []): array
    {
        try {
            // Generate WS-Security credentials
            $nonce = random_bytes(16);
            $timestamp = gmdate("Y-m-d\TH:i:s\Z");
            $encodedNonce = base64_encode($nonce);
            $passDigest = base64_encode(sha1($nonce . $timestamp . sha1($this->password, true), true));

            // Generate unique MessageID
            $messageId = sprintf('urn:uuid:%s', bin2hex(random_bytes(16)));

            // STEP 1: Build SOAP Envelope for Fare_InformativePricingWithoutPNR
            $soap1 = $this->buildFareInformativePricingSoapRequest($encodedNonce, $passDigest, $timestamp, $messageId, $params);
            \Illuminate\Support\Facades\Log::info("MULTI CARRIER SOAP REQ:\n" . $soap1);

            // Send first request
            $response1 = $this->sendFareInformativePricingRequest($soap1);

            // Parse response to extract session information
            $xml1 = @simplexml_load_string($response1);
            if ($xml1 === false) {
                throw new Exception('Failed to parse Fare Informative Pricing XML response.');
            }

            // Register namespaces
            $xml1->registerXPathNamespace('soap', 'http://schemas.xmlsoap.org/soap/envelope/');
            $xml1->registerXPathNamespace('awsse', 'http://xml.amadeus.com/2010/06/Session_v3');

            // Extract session information
            $sessionNodes = $xml1->xpath('//awsse:Session');
            $sessionId = null;
            $sequenceNumber = null;
            $securityToken = null;

            if ($sessionNodes && count($sessionNodes) > 0) {
                $session = $sessionNodes[0];
                $session->registerXPathNamespace('awsse', 'http://xml.amadeus.com/2010/06/Session_v3');

                $sessionIdNodes = $session->xpath('.//awsse:SessionId');
                $sequenceNodes = $session->xpath('.//awsse:SequenceNumber');
                $tokenNodes = $session->xpath('.//awsse:SecurityToken');

                $sessionId = $sessionIdNodes ? (string)$sessionIdNodes[0] : null;
                $sequenceNumber = $sequenceNodes ? (string)$sequenceNodes[0] : null;
                $securityToken = $tokenNodes ? (string)$tokenNodes[0] : null;
            }

            if (!$sessionId) {
                throw new Exception('Failed to extract session information from Fare Informative Pricing response.');
            }

            // STEP 2: Build SOAP Envelope for Fare_CheckRules using session
            $sequenceNumber = (int)$sequenceNumber + 1;
            $soap2 = $this->buildFareCheckRulesSoapRequest($messageId, $sessionId, $sequenceNumber, $securityToken, $params);

            // Send second request
            $response2 = $this->sendFareCheckRulesRequest($soap2);

            // Convert both responses to JSON
            $pricingData = $this->xmlToJson($response1);
            $rulesData = $this->xmlToJson($response2);

            // Combine results
            return [
                'success' => true,
                'pricing' => $pricingData,
                'fareRules' => $rulesData,
                'session' => [
                    'sessionId' => $sessionId,
                    'sequenceNumber' => $sequenceNumber,
                    'securityToken' => $securityToken
                ]
            ];
        } catch (\Throwable $e) {
            Log::error('getFarePricingWithRules failed', [
                'error' => $e->getMessage(),
                'params' => $params
            ]);
            throw $e;
        }
    }

    protected function buildFareInformativePricingSoapRequest(string $encodedNonce, string $passDigest, string $timestamp, string $messageId, array $params): string
    {
        $passengers = $params['passengers'] ?? [['type' => $params['passengerType'] ?? 'ADT', 'quantity' => 1]];
        $segments = $params['segments'] ?? [];

        $paxGroupsXml = '';
        $travellersIdVal = 1;
        foreach ($passengers as $paxGroup) {
            $type = $this->mapPassengerType($paxGroup['type'] ?? 'ADT');
            $quantity = $paxGroup['quantity'] ?? 1;

            $paxGroupsXml .= "
      <passengersGroup>
        <segmentRepetitionControl>
          <segmentControlDetails>
            <quantity>{$quantity}</quantity>
            <numberOfUnits>{$quantity}</numberOfUnits>
          </segmentControlDetails>
        </segmentRepetitionControl>
        <travellersID>";

            for ($i = 0; $i < $quantity; $i++) {
                $paxGroupsXml .= "
          <travellerDetails>
            <measurementValue>{$travellersIdVal}</measurementValue>
          </travellerDetails>";
                $travellersIdVal++;
            }

            $paxGroupsXml .= "
        </travellersID>
        <discountPtc>
          <valueQualifier>{$type}</valueQualifier>
        </discountPtc>
      </passengersGroup>";
        }

        $segmentsXml = '';
        foreach ($segments as $index => $seg) {
            $itemNumber = $index + 1;
            $bookingClass = $seg['bookingClass'] ?? $seg['rbd'] ?? '';

            $segmentsXml .= <<<XML
      <segmentGroup>
        <segmentInformation>
          <flightDate>
            <departureDate>{$seg['departureDate']}</departureDate>
            <departureTime>{$seg['departureTime']}</departureTime>
            <arrivalDate>{$seg['arrivalDate']}</arrivalDate>
            <arrivalTime>{$seg['arrivalTime']}</arrivalTime>
          </flightDate>
          <boardPointDetails>
            <trueLocationId>{$seg['departureAirport']}</trueLocationId>
          </boardPointDetails>
          <offpointDetails>
            <trueLocationId>{$seg['arrivalAirport']}</trueLocationId>
          </offpointDetails>
          <companyDetails>
            <marketingCompany>{$seg['marketingCompany']}</marketingCompany>
            <operatingCompany>{$seg['operatingCompany']}</operatingCompany>
          </companyDetails>
          <flightIdentification>
            <flightNumber>{$seg['flightNumber']}</flightNumber>
            <bookingClass>{$bookingClass}</bookingClass>
          </flightIdentification>
          <flightTypeDetails>
            <flightIndicator>1</flightIndicator>
          </flightTypeDetails>
          <itemNumber>{$itemNumber}</itemNumber>
        </segmentInformation>
      </segmentGroup>
XML;
        }

        // Build optional Validating Carrier (VC) pricing option for multi-carrier interline itineraries
        $vcOptionXml = '';
        $validatingCarrier = $params['validatingCarrier'] ?? null;
        if ($validatingCarrier) {
            $vcOptionXml = <<<XML
      <pricingOptionGroup>
        <pricingOptionKey>
          <pricingOptionKey>VC</pricingOptionKey>
        </pricingOptionKey>
        <carrierInformation>
          <companyIdentification>
            <otherCompany>{$validatingCarrier}</otherCompany>
          </companyIdentification>
        </carrierInformation>
      </pricingOptionGroup>
XML;
        }

        return <<<XML
<soapenv:Envelope
  xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/"
  xmlns:sec="http://xml.amadeus.com/2010/06/Security_v1"
  xmlns:wsse="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-secext-1.0.xsd"
  xmlns:wsu="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-utility-1.0.xsd"
  xmlns:wsa="http://www.w3.org/2005/08/addressing"
  xmlns:awsse="http://xml.amadeus.com/2010/06/Session_v3">

  <soapenv:Header>
    <wsa:MessageID>{$messageId}</wsa:MessageID>
    <wsa:Action>http://webservices.amadeus.com/TIPNRQ_23_1_1A</wsa:Action>
    <wsa:To>{$this->endpoint}</wsa:To>

    <wsse:Security>
      <wsse:UsernameToken wsu:Id="UsernameToken-1">
        <wsse:Username>{$this->username}</wsse:Username>
        <wsse:Nonce>{$encodedNonce}</wsse:Nonce>
        <wsse:Password Type="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-username-token-profile-1.0#PasswordDigest">{$passDigest}</wsse:Password>
        <wsu:Created>{$timestamp}</wsu:Created>
      </wsse:UsernameToken>
    </wsse:Security>

    <sec:AMA_SecurityHostedUser>
      <sec:UserID AgentDutyCode="SU" RequestorType="U" PseudoCityCode="{$this->office}" POS_Type="1"/>
    </sec:AMA_SecurityHostedUser>

    <awsse:Session TransactionStatusCode="Start"/>
  </soapenv:Header>

  <soapenv:Body>
    <Fare_InformativePricingWithoutPNR xmlns="http://xml.amadeus.com/TIPNRQ_23_1_1A">
{$paxGroupsXml}
{$segmentsXml}
      <pricingOptionGroup>
        <pricingOptionKey>
          <pricingOptionKey>RP</pricingOptionKey>
        </pricingOptionKey>
      </pricingOptionGroup>
      <pricingOptionGroup>
        <pricingOptionKey>
          <pricingOptionKey>RU</pricingOptionKey>
        </pricingOptionKey>
      </pricingOptionGroup>
{$vcOptionXml}
    </Fare_InformativePricingWithoutPNR>
  </soapenv:Body>
</soapenv:Envelope>
XML;
    }


    protected function buildFareCheckRulesSoapRequest(string $messageId, string $sessionId, int $sequenceNumber, string $securityToken, array $params): string
    {
        $ruleSections = $params['ruleSections'] ?? [7, 8, 14, 15, 16];
        $ruleSectionXml = '';
        foreach ($ruleSections as $section) {
            $ruleSectionXml .= "          <ruleSectionId>{$section}</ruleSectionId>\n";
        }

        return <<<XML
<soapenv:Envelope
  xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/"
  xmlns:wsa="http://www.w3.org/2005/08/addressing"
  xmlns:awsse="http://xml.amadeus.com/2010/06/Session_v3">

  <soapenv:Header>
    <wsa:MessageID>{$messageId}</wsa:MessageID>
    <wsa:Action>http://webservices.amadeus.com/FARQNQ_07_1_1A</wsa:Action>
    <wsa:To>{$this->endpoint}</wsa:To>

    <awsse:Session TransactionStatusCode="InSeries">
      <awsse:SessionId>{$sessionId}</awsse:SessionId>
      <awsse:SequenceNumber>{$sequenceNumber}</awsse:SequenceNumber>
      <awsse:SecurityToken>{$securityToken}</awsse:SecurityToken>
    </awsse:Session>
  </soapenv:Header>

  <soapenv:Body>
    <Fare_CheckRules xmlns="http://xml.amadeus.com/FARQNQ_07_1_1A">
      <msgType>
        <messageFunctionDetails>
          <messageFunction>712</messageFunction>
        </messageFunctionDetails>
      </msgType>
      <itemNumber>
        <itemNumberDetails>
          <number>1</number>
        </itemNumberDetails>
        <itemNumberDetails>
          <number>1</number>
          <type>FC</type>
        </itemNumberDetails>
      </itemNumber>
      <fareRule>
        <tarifFareRule>
{$ruleSectionXml}        </tarifFareRule>
      </fareRule>
    </Fare_CheckRules>
  </soapenv:Body>
</soapenv:Envelope>
XML;
    }

    protected function sendFareInformativePricingRequest(string $soap): string
    {

        $ch = curl_init($this->endpoint);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                "Content-Type: text/xml; charset=utf-8",
                "SOAPAction: http://webservices.amadeus.com/TIPNRQ_23_1_1A",
                "Content-Length: " . strlen($soap),
            ],
            CURLOPT_POSTFIELDS => $soap,
            CURLOPT_SSL_VERIFYPEER => false, // disable in dev only
            CURLOPT_SSL_VERIFYHOST => false, // disable in dev only
        ]);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            $error = curl_error($ch);
            Log::error('Fare Informative Pricing SOAP request failed', ['error' => $error]);
            throw new Exception('Fare Informative Pricing SOAP request failed: ' . $error);
        }

        curl_close($ch);

        $this->logSoapRequestResponse('Fare_InformativePricingWithoutPNR', $soap, $response);

        return $response;
    }

    protected function sendFareCheckRulesRequest(string $soap): string
    {

        $ch = curl_init($this->endpoint);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                "Content-Type: text/xml; charset=utf-8",
                "SOAPAction: http://webservices.amadeus.com/FARQNQ_07_1_1A",
                "Content-Length: " . strlen($soap),
            ],
            CURLOPT_POSTFIELDS => $soap,
            CURLOPT_SSL_VERIFYPEER => false, // disable in dev only
            CURLOPT_SSL_VERIFYHOST => false, // disable in dev only
        ]);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            $error = curl_error($ch);
            Log::error('Fare Check Rules SOAP request failed', ['error' => $error]);
            throw new Exception('Fare Check Rules SOAP request failed: ' . $error);
        }

        curl_close($ch);

        $this->logSoapRequestResponse('Fare_CheckRules', $soap, $response);

        return $response;
    }

    public function createPnr(array $params = []): array
    {
        try {
            // Generate WS-Security credentials
            $nonce = random_bytes(16);
            $timestamp = gmdate("Y-m-d\TH:i:s\Z");
            $encodedNonce = base64_encode($nonce);
            $passDigest = base64_encode(sha1($nonce . $timestamp . sha1($this->password, true), true));

            // Generate unique MessageID
            $messageId = sprintf('urn:uuid:%s', bin2hex(random_bytes(16)));

            // STEP 1: Air_SellFromRecommendation (Start session)
            $soap1 = $this->buildAirSellFromRecommendationSoapRequest($encodedNonce, $passDigest, $timestamp, $messageId, $params);
            $response1 = $this->sendAirSellFromRecommendationRequest($soap1);

            // Parse response to extract session information
            $session = $this->extractSessionInfo($response1);
            if (!$session['sessionId']) {
                throw new Exception('Failed to extract session information from Air_SellFromRecommendation response.');
            }

            // STEP 2: PNR_AddMultiElements (Add names/contacts, InSeries, optionCode 0)
            $session['sequenceNumber'] = (int)$session['sequenceNumber'] + 1;
            $soap2 = $this->buildPnrAddMultiElementsSoapRequest($messageId, $session, $params, '0');
            $response2 = $this->sendPnrAddMultiElementsRequest($soap2);
            $session = $this->extractSessionInfo($response2);

            // STEP 3: Fare_PricePNRWithBookingClass (InSeries)
            $session['sequenceNumber'] = (int)$session['sequenceNumber'] + 1;
            $soap3 = $this->buildFarePricePnrWithBookingClassSoapRequest($messageId, $session, $params);
            $response3 = $this->sendFarePricePnrWithBookingClassRequest($soap3);
            $session = $this->extractSessionInfo($response3);

            // STEP 4: Ticket_CreateTSTFromPricing (InSeries)
            // Determine how many TSTs to create based on unique passenger types
            $paxTypes = [];
            foreach (($params['passengers'] ?? []) as $pax) {
                $type = $this->mapPassengerType($pax['type'] ?? 'ADT');
                $paxTypes[$type] = true;
            }
            $tstCount = count($paxTypes) ?: 1;
            $tstRefs = [];
            for ($i = 1; $i <= $tstCount; $i++) {
                $tstRefs[] = (string)$i;
            }
            $params['tstReferences'] = $tstRefs;

            $session['sequenceNumber'] = (int)$session['sequenceNumber'] + 1;
            $soap4 = $this->buildTicketCreateTstFromPricingSoapRequest($messageId, $session, $params);
            $response4 = $this->sendTicketCreateTstFromPricingRequest($soap4);
            $session = $this->extractSessionInfo($response4);

            // STEP 5: PNR_AddMultiElements COMMIT (End session, optionCode 11)
            $session['sequenceNumber'] = (int)$session['sequenceNumber'] + 1;
            $soap5 = $this->buildPnrCommitSoapRequest($messageId, $session, $params);
            $response5 = $this->sendPnrAddMultiElementsRequest($soap5);

            // Return PNR data
            return $this->xmlToJson($response5);
        } catch (\Throwable $e) {
            Log::error('createPnr failed', [
                'error' => $e->getMessage(),
                'params' => $params
            ]);
            throw $e;
        }
    }

/**
 * Map passenger type from frontend format to Amadeus format
 */
protected function mapPassengerType(string $type): string
{
    $typeMap = [
        'Adult' => 'ADT',
        'adult' => 'ADT',
        'ADULT' => 'ADT',
        'Child' => 'CHD',
        'child' => 'CHD',
        'CHILD' => 'CHD',
        'Infant' => 'INF',
        'infant' => 'INF',
        'INFANT' => 'INF',
        'ADT' => 'ADT',
        'CHD' => 'CHD',
        'INF' => 'INF',
        'CH'  => 'CHD',
        'CNN' => 'CHD',
        'INN' => 'INF',
        'INS' => 'INF',
    ];

    return $typeMap[$type] ?? 'ADT';
}

/**
 * Map gender from frontend format to Amadeus format (M/F)
 */
protected function mapGenderCode(?string $gender): string
{
    if (!$gender) return 'M';

    $genderMap = [
        'Male' => 'M',
        'male' => 'M',
        'MALE' => 'M',
        'M' => 'M',
        'Female' => 'F',
        'female' => 'F',
        'FEMALE' => 'F',
        'F' => 'F',
        'Other' => 'M', // Default to M for Other
        'other' => 'M',
        'OTHER' => 'M',
    ];

    return $genderMap[$gender] ?? 'M';
}

/**
 * Format date from DDMMYY to DDMMMYY format for DOCS SSR
 * Example: 230897 -> 23AUG97
 */
protected function formatDateForDocs(?string $date): ?string
{
    if (!$date || strlen($date) !== 6) return $date;

    $day = substr($date, 0, 2);
    $month = substr($date, 2, 2);
    $year = substr($date, 4, 2);

    $months = [
        '01' => 'JAN', '02' => 'FEB', '03' => 'MAR', '04' => 'APR',
        '05' => 'MAY', '06' => 'JUN', '07' => 'JUL', '08' => 'AUG',
        '09' => 'SEP', '10' => 'OCT', '11' => 'NOV', '12' => 'DEC',
    ];

    $monthName = $months[$month] ?? 'JAN';
    return $day . $monthName . $year;
}
    protected function buildAirSellFromRecommendationSoapRequest(string $encodedNonce, string $passDigest, string $timestamp, string $messageId, array $params): string
    {
        $origin = $params['origin'] ?? 'CMB';
        $destination = $params['destination'] ?? 'AUH';
        $departureDate = $params['departureDate'] ?? '201125';
        $departureTime = $params['departureTime'] ?? '0400';
        $arrivalDate = $params['arrivalDate'] ?? '201125';
        $arrivalTime = $params['arrivalTime'] ?? '0710';
        $marketingCompany = $params['marketingCompany'] ?? 'EY';
        $operatingCompany = $params['operatingCompany'] ?? $marketingCompany;
        $flightNumber = $params['flightNumber'] ?? '395';
        $bookingClass = $params['bookingClass'] ?? 'Y';
        $flightIndicator = $params['flightIndicator'] ?? 'ET';

        // Calculate passenger count for seat quantity
        $passengers = $params['passengers'] ?? [];
        $passengerCount = count($passengers) > 0 ? count($passengers) : 1;

        $airSellBody = <<<XML
<ns1:Air_SellFromRecommendation>
  <ns1:messageActionDetails>
    <ns1:messageFunctionDetails>
      <ns1:messageFunction>183</ns1:messageFunction>
    </ns1:messageFunctionDetails>
  </ns1:messageActionDetails>
  <ns1:itineraryDetails>
    <ns1:originDestinationDetails>
      <ns1:origin>{$origin}</ns1:origin>
      <ns1:destination>{$destination}</ns1:destination>
    </ns1:originDestinationDetails>
    <ns1:segmentInformation>
      <ns1:travelProductInformation>
        <ns1:flightDate>
          <ns1:departureDate>{$departureDate}</ns1:departureDate>
          <ns1:departureTime>{$departureTime}</ns1:departureTime>
          <ns1:arrivalDate>{$arrivalDate}</ns1:arrivalDate>
          <ns1:arrivalTime>{$arrivalTime}</ns1:arrivalTime>
        </ns1:flightDate>
        <ns1:boardPointDetails>
          <ns1:trueLocationId>{$origin}</ns1:trueLocationId>
        </ns1:boardPointDetails>
        <ns1:offpointDetails>
          <ns1:trueLocationId>{$destination}</ns1:trueLocationId>
        </ns1:offpointDetails>
        <ns1:companyDetails>
          <ns1:marketingCompany>{$marketingCompany}</ns1:marketingCompany>
        </ns1:companyDetails>
        <ns1:flightIdentification>
          <ns1:flightNumber>{$flightNumber}</ns1:flightNumber>
          <ns1:bookingClass>{$bookingClass}</ns1:bookingClass>
        </ns1:flightIdentification>
        <ns1:flightTypeDetails>
          <ns1:flightIndicator>{$flightIndicator}</ns1:flightIndicator>
        </ns1:flightTypeDetails>
      </ns1:travelProductInformation>
      <ns1:relatedproductInformation>
        <ns1:quantity>{$passengerCount}</ns1:quantity>
        <ns1:statusCode>NN</ns1:statusCode>
      </ns1:relatedproductInformation>
    </ns1:segmentInformation>
  </ns1:itineraryDetails>
</ns1:Air_SellFromRecommendation>
XML;

        return <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<soapenv:Envelope
  xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/"
  xmlns:sec="http://xml.amadeus.com/2010/06/Security_v1"
  xmlns:wsse="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-secext-1.0.xsd"
  xmlns:wsu="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-utility-1.0.xsd"
  xmlns:wsa="http://www.w3.org/2005/08/addressing"
  xmlns:ses="http://xml.amadeus.com/2010/06/Session_v3">
  <soapenv:Header>
    <wsa:MessageID>{$messageId}</wsa:MessageID>
    <wsa:Action>http://webservices.amadeus.com/ITAREQ_05_2_IA</wsa:Action>
    <wsa:To>{$this->endpoint}</wsa:To>
    <wsse:Security>
      <wsse:UsernameToken wsu:Id="UsernameToken-1">
        <wsse:Username>{$this->username}</wsse:Username>
        <wsse:Nonce EncodingType="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-soap-message-security-1.0#Base64Binary">{$encodedNonce}</wsse:Nonce>
        <wsse:Password Type="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-username-token-profile-1.0#PasswordDigest">{$passDigest}</wsse:Password>
        <wsu:Created>{$timestamp}</wsu:Created>
      </wsse:UsernameToken>
    </wsse:Security>
    <sec:AMA_SecurityHostedUser>
      <sec:UserID AgentDutyCode="SU" RequestorType="U" PseudoCityCode="{$this->office}" POS_Type="1"/>
    </sec:AMA_SecurityHostedUser>
    <ses:Session TransactionStatusCode="Start"/>
  </soapenv:Header>
  <soapenv:Body>
    {$airSellBody}
  </soapenv:Body>
</soapenv:Envelope>
XML;
    }

    protected function buildPnrAddMultiElementsSoapRequest(string $messageId, array $session, array $params, string $optionCode = '0'): string
    {
        // Support for multiple passengers
        $passengers = $params['passengers'] ?? [];

        // Fallback to single passenger format for backwards compatibility
        if (empty($passengers)) {
            $passengers = [[
                'surname' => $params['passengerSurname'] ?? 'SANKA',
                'firstName' => $params['passengerFirstName'] ?? 'ANURADHA',
                'type' => $params['passengerType'] ?? 'ADT',
                'email' => $params['email'] ?? 'SANKAAMAZON@GMAIL.COM',
                'phone' => $params['phone'] ?? '+94112345678',
                'passportNumber' => $params['passportNumber'] ?? null,
                'passportNationality' => $params['passportNationality'] ?? null,
                'passportExpiry' => $params['passportExpiry'] ?? null,
                'dateOfBirth' => $params['dateOfBirth'] ?? null,
                'gender' => $params['gender'] ?? null,
            ]];
        }

        // Use first passenger's contact info for the booking
        $email = $passengers[0]['email'] ?? 'SANKAAMAZON@GMAIL.COM';
        $phone = $passengers[0]['phone'] ?? '+94112345678';

        $reference = $params['reference'] ?? 'AGENT-BOOKING/CMBVS3227';
        $ticketDate = $params['ticketDate'] ?? date('dmy', strtotime('+1 day'));
        $ticketOfficeId = $params['ticketOfficeId'] ?? 'CMBVS3227';

        // Build segment references for SSR associations
        $segments = $params['segments'] ?? [];
        $segmentRefs = '';
        $firstCarrier = 'YY';
        if (!empty($segments)) {
            $firstCarrier = $segments[0]['marketingCompany'] ?? 'YY';
            foreach ($segments as $sIdx => $seg) {
                $sNum = $sIdx + 1;
                $segmentRefs .= "        <ns1:reference>\n" .
                                "          <ns1:qualifier>ST</ns1:qualifier>\n" .
                                "          <ns1:number>{$sNum}</ns1:number>\n" .
                                "        </ns1:reference>\n";
            }
        } else {
            // For single segment, try to get from flat params
            $firstCarrier = $params['marketingCompany'] ?? 'YY';
            $segmentRefs = "        <ns1:reference>\n" .
                           "          <ns1:qualifier>ST</ns1:qualifier>\n" .
                           "          <ns1:number>1</ns1:number>\n" .
                           "        </ns1:reference>\n";
        }

        // Build traveller info elements for all passengers
        $travellerInfoElements = '';
        $passportSsrElements = '';

        foreach ($passengers as $index => $passenger) {
            $passengerNumber = $index + 1;
            $passengerSurname = strtoupper($passenger['surname'] ?? 'UNKNOWN');
            $passengerFirstName = strtoupper($passenger['firstName'] ?? 'UNKNOWN');
            $passengerType = $this->mapPassengerType($passenger['type'] ?? 'Adult');

            // Build traveller info element
            $travellerInfoElements .= <<<XML
  <ns1:travellerInfo>
    <ns1:elementManagementPassenger>
      <ns1:reference>
        <ns1:qualifier>PR</ns1:qualifier>
        <ns1:number>{$passengerNumber}</ns1:number>
      </ns1:reference>
      <ns1:segmentName>NM</ns1:segmentName>
    </ns1:elementManagementPassenger>
    <ns1:passengerData>
      <ns1:travellerInformation>
        <ns1:traveller>
          <ns1:surname>{$passengerSurname}</ns1:surname>
          <ns1:quantity>1</ns1:quantity>
        </ns1:traveller>
        <ns1:passenger>
          <ns1:firstName>{$passengerFirstName}</ns1:firstName>
          <ns1:type>{$passengerType}</ns1:type>
        </ns1:passenger>
      </ns1:travellerInformation>
    </ns1:passengerData>
  </ns1:travellerInfo>
XML;

            // Build passport SSR element if passport number provided
            $passportNumber = $passenger['passportNumber'] ?? null;
            $passportNationality = $passenger['passportNationality'] ?? null;
            $passportExpiry = $passenger['passportExpiry'] ?? null;
            $dateOfBirth = $passenger['dateOfBirth'] ?? null;
            $gender = $passenger['gender'] ?? null;

            if ($passportNumber && $passportNationality) {
                // Convert gender to M/F format
                $genderCode = $this->mapGenderCode($gender);

                // Convert dates from DDMMYY to DDMMMYY format (e.g., 23AUG97)
                $dobFormatted = $this->formatDateForDocs($dateOfBirth);
                $expiryFormatted = $this->formatDateForDocs($passportExpiry);

                $passportSsrElements .= <<<XML
    <ns1:dataElementsIndiv>
      <ns1:elementManagementData>
        <ns1:segmentName>SSR</ns1:segmentName>
      </ns1:elementManagementData>
      <ns1:serviceRequest>
        <ns1:ssr>
          <ns1:type>DOCS</ns1:type>
          <ns1:status>HK</ns1:status>
          <ns1:quantity>1</ns1:quantity>
          <ns1:companyId>{$firstCarrier}</ns1:companyId>
          <ns1:freetext>P/{$passportNationality}/{$passportNumber}/{$passportNationality}/{$dobFormatted}/{$genderCode}/{$expiryFormatted}/{$passengerSurname}/{$passengerFirstName}</ns1:freetext>
        </ns1:ssr>
      </ns1:serviceRequest>
      <ns1:referenceForDataElement>
        <ns1:reference>
          <ns1:qualifier>PR</ns1:qualifier>
          <ns1:number>{$passengerNumber}</ns1:number>
        </ns1:reference>
{$segmentRefs}
      </ns1:referenceForDataElement>
    </ns1:dataElementsIndiv>
XML;
            }
        }

        // For SAVE operation (option 11), only include pnrActions and RF
        if ($optionCode === '11') {
            $pnrAddBody = <<<XML
<ns1:PNR_AddMultiElements xmlns:ns1="http://xml.amadeus.com/PNRADD_22_1_1A">
  <ns1:pnrActions>
    <ns1:optionCode>{$optionCode}</ns1:optionCode>
  </ns1:pnrActions>
  <ns1:dataElementsMaster>
    <ns1:marker1/>
    <ns1:dataElementsIndiv>
      <ns1:elementManagementData>
        <ns1:segmentName>RF</ns1:segmentName>
      </ns1:elementManagementData>
      <ns1:freetextData>
        <ns1:freetextDetail>
          <ns1:subjectQualifier>3</ns1:subjectQualifier>
          <ns1:type>P22</ns1:type>
        </ns1:freetextDetail>
        <ns1:longFreetext>{$reference}</ns1:longFreetext>
      </ns1:freetextData>
    </ns1:dataElementsIndiv>
  </ns1:dataElementsMaster>
</ns1:PNR_AddMultiElements>
XML;
        } else {
            // For ADD operations (InSeries), include traveller and contact data
            $pnrAddBody = <<<XML
<ns1:PNR_AddMultiElements xmlns:ns1="http://xml.amadeus.com/PNRADD_22_1_1A">
  <ns1:pnrActions>
    <ns1:optionCode>{$optionCode}</ns1:optionCode>
  </ns1:pnrActions>
{$travellerInfoElements}
  <ns1:dataElementsMaster>
    <ns1:marker1/>
    <ns1:dataElementsIndiv>
      <ns1:elementManagementData>
        <ns1:segmentName>RF</ns1:segmentName>
      </ns1:elementManagementData>
      <ns1:freetextData>
        <ns1:freetextDetail>
          <ns1:subjectQualifier>3</ns1:subjectQualifier>
          <ns1:type>P22</ns1:type>
        </ns1:freetextDetail>
        <ns1:longFreetext>{$reference}</ns1:longFreetext>
      </ns1:freetextData>
    </ns1:dataElementsIndiv>
    <ns1:dataElementsIndiv>
      <ns1:elementManagementData>
        <ns1:segmentName>AP</ns1:segmentName>
      </ns1:elementManagementData>
      <ns1:freetextData>
        <ns1:freetextDetail>
          <ns1:subjectQualifier>3</ns1:subjectQualifier>
          <ns1:type>P02</ns1:type>
        </ns1:freetextDetail>
        <ns1:longFreetext>{$email}</ns1:longFreetext>
      </ns1:freetextData>
    </ns1:dataElementsIndiv>
    <ns1:dataElementsIndiv>
      <ns1:elementManagementData>
        <ns1:segmentName>AP</ns1:segmentName>
      </ns1:elementManagementData>
      <ns1:freetextData>
        <ns1:freetextDetail>
          <ns1:subjectQualifier>3</ns1:subjectQualifier>
          <ns1:type>5</ns1:type>
        </ns1:freetextDetail>
        <ns1:longFreetext>{$phone}</ns1:longFreetext>
      </ns1:freetextData>
    </ns1:dataElementsIndiv>
{$passportSsrElements}
    <ns1:dataElementsIndiv>
      <ns1:elementManagementData>
        <ns1:reference>
          <ns1:qualifier>OT</ns1:qualifier>
          <ns1:number>10</ns1:number>
        </ns1:reference>
        <ns1:segmentName>TK</ns1:segmentName>
      </ns1:elementManagementData>
      <ns1:ticketElement>
        <ns1:ticket>
          <ns1:indicator>OK</ns1:indicator>
          <ns1:date>{$ticketDate}</ns1:date>
          <ns1:officeId>{$ticketOfficeId}</ns1:officeId>
        </ns1:ticket>
      </ns1:ticketElement>
    </ns1:dataElementsIndiv>
  </ns1:dataElementsMaster>
</ns1:PNR_AddMultiElements>
XML;
        }

        return <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<soapenv:Envelope
  xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/"
  xmlns:sec="http://xml.amadeus.com/2010/06/Security_v1"
  xmlns:wsse="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-secext-1.0.xsd"
  xmlns:wsu="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-utility-1.0.xsd"
  xmlns:wsa="http://www.w3.org/2005/08/addressing"
  xmlns:ses="http://xml.amadeus.com/2010/06/Session_v3">
  <soapenv:Header>
    <wsa:MessageID>{$messageId}</wsa:MessageID>
    <wsa:Action>http://webservices.amadeus.com/PNRADD_22_1_1A</wsa:Action>
    <wsa:To>{$this->endpoint}</wsa:To>
    <ses:Session TransactionStatusCode="InSeries">
      <ses:SessionId>{$session['sessionId']}</ses:SessionId>
      <ses:SequenceNumber>{$session['sequenceNumber']}</ses:SequenceNumber>
      <ses:SecurityToken>{$session['securityToken']}</ses:SecurityToken>
    </ses:Session>
  </soapenv:Header>
  <soapenv:Body>
    {$pnrAddBody}
  </soapenv:Body>
</soapenv:Envelope>
XML;
    }

    public function createMultiSegmentPnr(array $params = []): array
    {
        try {
            // Generate WS-Security credentials
            $nonce = random_bytes(16);
            $timestamp = gmdate("Y-m-d\TH:i:s\Z");
            $encodedNonce = base64_encode($nonce);
            $passDigest = base64_encode(sha1($nonce . $timestamp . sha1($this->password, true), true));

            // Generate unique MessageID
            $messageId = sprintf('urn:uuid:%s', bin2hex(random_bytes(16)));

            // STEP 1: Air_SellFromRecommendation with multiple segments (Start session)
            $soap1 = $this->buildMultiSegmentAirSellSoapRequest($encodedNonce, $passDigest, $timestamp, $messageId, $params);
            $response1 = $this->sendAirSellFromRecommendationRequest($soap1);

            // Parse response to extract session information
            $session = $this->extractSessionInfo($response1);
            if (!$session['sessionId']) {
                throw new Exception('Failed to extract session information from Air_SellFromRecommendation response.');
            }

            // STEP 2: PNR_AddMultiElements (Add names/contacts, InSeries, optionCode 0)
            $session['sequenceNumber'] = (int)$session['sequenceNumber'] + 1;
            $soap2 = $this->buildPnrAddMultiElementsSoapRequest($messageId, $session, $params, '0');
            $response2 = $this->sendPnrAddMultiElementsRequest($soap2);
            $session = $this->extractSessionInfo($response2);

            // STEP 3: Fare_PricePNRWithBookingClass (InSeries)
            $session['sequenceNumber'] = (int)$session['sequenceNumber'] + 1;
            $soap3 = $this->buildFarePricePnrWithBookingClassSoapRequest($messageId, $session, $params);
            $response3 = $this->sendFarePricePnrWithBookingClassRequest($soap3);
            $session = $this->extractSessionInfo($response3);

            // STEP 4: Ticket_CreateTSTFromPricing (InSeries)
            // Determine how many TSTs to create based on unique passenger types
            $paxTypes = [];
            foreach (($params['passengers'] ?? []) as $pax) {
                $type = $this->mapPassengerType($pax['type'] ?? 'ADT');
                $paxTypes[$type] = true;
            }
            $tstCount = count($paxTypes) ?: 1;
            $tstRefs = [];
            for ($i = 1; $i <= $tstCount; $i++) {
                $tstRefs[] = (string)$i;
            }
            $params['tstReferences'] = $tstRefs;

            $session['sequenceNumber'] = (int)$session['sequenceNumber'] + 1;
            $soap4 = $this->buildTicketCreateTstFromPricingSoapRequest($messageId, $session, $params);
            $response4 = $this->sendTicketCreateTstFromPricingRequest($soap4);
            $session = $this->extractSessionInfo($response4);

            // STEP 5: PNR_AddMultiElements COMMIT (End session, optionCode 11)
            $session['sequenceNumber'] = (int)$session['sequenceNumber'] + 1;
            $soap5 = $this->buildPnrCommitSoapRequest($messageId, $session, $params);
            $response5 = $this->sendPnrAddMultiElementsRequest($soap5);

            return $this->xmlToJson($response5);
        } catch (\Throwable $e) {
            Log::error('createMultiSegmentPnr failed', [
                'error' => $e->getMessage(),
                'params' => $params
            ]);
            throw $e;
        }
    }

    protected function buildMultiSegmentAirSellSoapRequest(string $encodedNonce, string $passDigest, string $timestamp, string $messageId, array $params): string
    {
        $segments = $params['segments'] ?? [];
        // Calculate passenger count for seat quantity
        $passengers = $params['passengers'] ?? [];
        $passengerCount = count($passengers) > 0 ? count($passengers) : 1;

        $segmentXml = '';

        foreach ($segments as $index => $segment) {
            $segmentNumber = $index + 1;
            $origin = $segment['origin'] ?? '';
            $destination = $segment['destination'] ?? '';
            $departureDate = $segment['departureDate'] ?? '';
            $departureTime = $segment['departureTime'] ?? '';
            $marketingCompany = $segment['marketingCompany'] ?? '';
            $flightNumber = $segment['flightNumber'] ?? '';
            $bookingClass = $segment['bookingClass'] ?? 'Y';

            $segmentXml .= <<<XML
  <itineraryDetails>
    <originDestinationDetails>
      <origin>{$origin}</origin>
      <destination>{$destination}</destination>
    </originDestinationDetails>
    <message>
      <messageFunctionDetails>
        <messageFunction>183</messageFunction>
      </messageFunctionDetails>
    </message>
    <segmentInformation>
      <travelProductInformation>
        <flightDate>
          <departureDate>{$departureDate}</departureDate>
          <departureTime>{$departureTime}</departureTime>
        </flightDate>
        <boardPointDetails>
          <trueLocationId>{$origin}</trueLocationId>
        </boardPointDetails>
        <offpointDetails>
          <trueLocationId>{$destination}</trueLocationId>
        </offpointDetails>
        <companyDetails>
          <marketingCompany>{$marketingCompany}</marketingCompany>
        </companyDetails>
        <flightIdentification>
          <flightNumber>{$flightNumber}</flightNumber>
          <bookingClass>{$bookingClass}</bookingClass>
        </flightIdentification>
        <flightTypeDetails>
          <flightIndicator>BK</flightIndicator>
        </flightTypeDetails>
      </travelProductInformation>
      <relatedproductInformation>
        <quantity>{$passengerCount}</quantity>
        <statusCode>NN</statusCode>
      </relatedproductInformation>
    </segmentInformation>
  </itineraryDetails>
XML;
        }

        $airSellBody = <<<XML
<Air_SellFromRecommendation>
{$segmentXml}
</Air_SellFromRecommendation>
XML;

        // Use the same envelope structure as before
        return <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<soapenv:Envelope
  xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/"
  xmlns:sec="http://xml.amadeus.com/2010/06/Security_v1"
  xmlns:wsse="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-secext-1.0.xsd"
  xmlns:wsu="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-utility-1.0.xsd"
  xmlns:wsa="http://www.w3.org/2005/08/addressing"
  xmlns:ses="http://xml.amadeus.com/2010/06/Session_v3">
  <soapenv:Header>
    <wsa:MessageID>{$messageId}</wsa:MessageID>
    <wsa:Action>http://webservices.amadeus.com/ITAREQ_05_2_IA</wsa:Action>
    <wsa:To>{$this->endpoint}</wsa:To>
    <wsse:Security>
      <wsse:UsernameToken wsu:Id="UsernameToken-1">
        <wsse:Username>{$this->username}</wsse:Username>
        <wsse:Nonce EncodingType="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-soap-message-security-1.0#Base64Binary">{$encodedNonce}</wsse:Nonce>
        <wsse:Password Type="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-username-token-profile-1.0#PasswordDigest">{$passDigest}</wsse:Password>
        <wsu:Created>{$timestamp}</wsu:Created>
      </wsse:UsernameToken>
    </wsse:Security>
    <sec:AMA_SecurityHostedUser>
      <sec:UserID AgentDutyCode="SU" RequestorType="U" PseudoCityCode="{$this->office}" POS_Type="1"/>
    </sec:AMA_SecurityHostedUser>
    <ses:Session TransactionStatusCode="Start"/>
  </soapenv:Header>
  <soapenv:Body>
    {$airSellBody}
  </soapenv:Body>
</soapenv:Envelope>
XML;
    }

    protected function sendAirSellFromRecommendationRequest(string $soap): string
    {

        $ch = curl_init($this->endpoint);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                "Content-Type: text/xml; charset=utf-8",
                "SOAPAction: http://webservices.amadeus.com/ITAREQ_05_2_IA",
                "Content-Length: " . strlen($soap),
            ],
            CURLOPT_POSTFIELDS => $soap,
            CURLOPT_SSL_VERIFYPEER => false, // disable in dev only
            CURLOPT_SSL_VERIFYHOST => false, // disable in dev only
        ]);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            $error = curl_error($ch);
            Log::error('Air_SellFromRecommendation SOAP request failed', ['error' => $error]);
            throw new Exception('Air_SellFromRecommendation SOAP request failed: ' . $error);
        }

        curl_close($ch);

        $this->logSoapRequestResponse('Air_SellFromRecommendation', $soap, $response);

        return $response;
    }

    protected function sendPnrAddMultiElementsRequest(string $soap): string
    {

        $ch = curl_init($this->endpoint);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                "Content-Type: text/xml; charset=utf-8",
                "SOAPAction: http://webservices.amadeus.com/PNRADD_22_1_1A",
                "Content-Length: " . strlen($soap),
            ],
            CURLOPT_POSTFIELDS => $soap,
            CURLOPT_SSL_VERIFYPEER => false, // disable in dev only
            CURLOPT_SSL_VERIFYHOST => false, // disable in dev only
        ]);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            $error = curl_error($ch);
            Log::error('PNR_AddMultiElements SOAP request failed', ['error' => $error]);
            throw new Exception('PNR_AddMultiElements SOAP request failed: ' . $error);
        }

        curl_close($ch);

        $this->logSoapRequestResponse('PNR_AddMultiElements', $soap, $response);

        return $response;
    }

    protected function extractSessionInfo(string $response): array
    {
        $session = [
            'sessionId' => null,
            'sequenceNumber' => null,
            'securityToken' => null
        ];

        if (preg_match('/<awsse:SessionId>(.*?)<\/awsse:SessionId>/', $response, $match)) {
            $session['sessionId'] = $match[1];
        }
        if (preg_match('/<awsse:SequenceNumber>(.*?)<\/awsse:SequenceNumber>/', $response, $match)) {
            $session['sequenceNumber'] = $match[1];
        }
        if (preg_match('/<awsse:SecurityToken>(.*?)<\/awsse:SecurityToken>/', $response, $match)) {
            $session['securityToken'] = $match[1];
        }

        return $session;
    }

    public function pnrRetrieve(array $params = []): array
    {
        try {
            // Generate WS-Security credentials
            $nonce = random_bytes(16);
            $timestamp = gmdate("Y-m-d\TH:i:s\Z");
            $encodedNonce = base64_encode($nonce);
            $passDigest = base64_encode(sha1($nonce . $timestamp . sha1($this->password, true), true));

            // Generate unique MessageID
            $messageId = sprintf('urn:uuid:%s', bin2hex(random_bytes(16)));

            // Build SOAP Envelope for PNR_Retrieve (always start new session)
            $soap = $this->buildPnrRetrieveSoapRequest($encodedNonce, $passDigest, $timestamp, $messageId, $params);

            // Send request
            $response = $this->sendPnrRetrieveRequest($soap);

            // Convert XML to JSON
            return $this->xmlToJson($response);
        } catch (\Throwable $e) {
            Log::error('pnrRetrieve failed', [
                'error' => $e->getMessage(),
                'params' => $params
            ]);
            throw $e;
        }
    }

    protected function buildPnrRetrieveSoapRequest(string $encodedNonce, string $passDigest, string $timestamp, string $messageId, array $params): string
    {
        $pnrNumber = $params['pnrNumber'] ?? '0';

        $pnrRetrieveBody = <<<XML
<ns1:PNR_Retrieve>
    <ns1:retrievalFacts>
        <ns1:retrieve>
            <ns1:type>2</ns1:type>
        </ns1:retrieve>
        <ns1:reservationOrProfileIdentifier>
            <ns1:reservation>
                <ns1:controlNumber>{$pnrNumber}</ns1:controlNumber>
            </ns1:reservation>
        </ns1:reservationOrProfileIdentifier>
    </ns1:retrievalFacts>
</ns1:PNR_Retrieve>
XML;

        return <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<soapenv:Envelope
    xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/"
    xmlns:sec="http://xml.amadeus.com/2010/06/Security_v1"
    xmlns:wsse="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-secext-1.0.xsd"
    xmlns:wsu="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-utility-1.0.xsd"
    xmlns:wsa="http://www.w3.org/2005/08/addressing"
    xmlns:ses="http://xml.amadeus.com/2010/06/Session_v3">
    <soapenv:Header>
        <wsa:MessageID>{$messageId}</wsa:MessageID>
        <wsa:Action>http://webservices.amadeus.com/PNRRET_21_1_1A</wsa:Action>
        <wsa:To>{$this->endpoint}</wsa:To>
        <wsse:Security>
            <wsse:UsernameToken wsu:Id="UsernameToken-1">
                <wsse:Username>{$this->username}</wsse:Username>
                <wsse:Nonce EncodingType="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-soap-message-security-1.0#Base64Binary">{$encodedNonce}</wsse:Nonce>
                <wsse:Password Type="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-username-token-profile-1.0#PasswordDigest">{$passDigest}</wsse:Password>
                <wsu:Created>{$timestamp}</wsu:Created>
            </wsse:UsernameToken>
        </wsse:Security>
        <sec:AMA_SecurityHostedUser>
            <sec:UserID AgentDutyCode="SU" RequestorType="U" PseudoCityCode="{$this->office}" POS_Type="1"/>
        </sec:AMA_SecurityHostedUser>
        <ses:Session TransactionStatusCode="Start"/>
    </soapenv:Header>
    <soapenv:Body>
        {$pnrRetrieveBody}
    </soapenv:Body>
</soapenv:Envelope>
XML;
    }

    protected function sendPnrRetrieveRequest(string $soap): string
    {

        $ch = curl_init($this->endpoint);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                "Content-Type: text/xml; charset=utf-8",
                "SOAPAction: http://webservices.amadeus.com/PNRRET_21_1_1A",
                "Content-Length: " . strlen($soap),
            ],
            CURLOPT_POSTFIELDS => $soap,
            CURLOPT_SSL_VERIFYPEER => false, // disable in dev only
            CURLOPT_SSL_VERIFYHOST => false, // disable in dev only
        ]);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            $error = curl_error($ch);
            Log::error('PNR_Retrieve SOAP request failed', ['error' => $error]);
            throw new Exception('PNR_Retrieve SOAP request failed: ' . $error);
        }

        curl_close($ch);

        $this->logSoapRequestResponse('PNR_Retrieve', $soap, $response);

        return $response;
    }

    public function pnrAddMultiElementsSave(array $params = []): array
    {
        try {
            // Generate unique MessageID
            $messageId = sprintf('urn:uuid:%s', bin2hex(random_bytes(16)));

            // Use provided session data
            $session = [
                'sessionId' => $params['awsseSessionId'],
                'sequenceNumber' => $params['awsseSequenceNumber'],
                'securityToken' => $params['awsseSecurityToken'],
            ];

            // PNR_AddMultiElements with option 11 (SAVE)
            $soap = $this->buildPnrAddMultiElementsSoapRequest($messageId, $session, $params, '11');
            $response = $this->sendPnrAddMultiElementsRequest($soap);

            // Convert XML to JSON Array
            return $this->xmlToJson($response);
        } catch (\Throwable $e) {
            Log::error('pnrAddMultiElementsSave failed', [
                'error' => $e->getMessage(),
                'params' => $params
            ]);
            throw $e;
        }
    }

    public function farePricePnrWithBookingClass(array $params = []): array
    {
        try {
            // Generate WS-Security credentials
            $nonce = random_bytes(16);
            $timestamp = gmdate("Y-m-d\TH:i:s\Z");
            $encodedNonce = base64_encode($nonce);
            $passDigest = base64_encode(sha1($nonce . $timestamp . sha1($this->password, true), true));

            // Generate unique MessageID
            $messageId = sprintf('urn:uuid:%s', bin2hex(random_bytes(16)));

            // STEP 1: PNR_Retrieve
            $soap1 = $this->buildPnrRetrieveForPricingSoapRequest($encodedNonce, $passDigest, $timestamp, $messageId, $params);
            $response1 = $this->sendPnrRetrieveForPricingRequest($soap1);

            // Parse response to extract session information
            $session = $this->extractSessionInfo($response1);
            if (!$session['sessionId']) {
                throw new Exception('Failed to extract session information from PNR_Retrieve response.');
            }

            // STEP 2: Fare_PricePNRWithBookingClass
            $session['sequenceNumber'] = (int)$session['sequenceNumber'] + 1;
            $soap2 = $this->buildFarePricePnrWithBookingClassSoapRequest($messageId, $session, $params);
            $response2 = $this->sendFarePricePnrWithBookingClassRequest($soap2);

            // Convert both responses to JSON
            $pnrData = $this->xmlToJson($response1);
            $pricingData = $this->xmlToJson($response2);

            // Combine results
            return [
                'success' => true,
                'pricingDetails' => $pricingData,
                'session' => [
                    'sessionId' => $session['sessionId'],
                    'sequenceNumber' => $session['sequenceNumber'],
                    'securityToken' => $session['securityToken']
                ]
            ];
        } catch (\Throwable $e) {
            Log::error('farePricePnrWithBookingClass failed', [
                'error' => $e->getMessage(),
                'params' => $params
            ]);
            throw $e;
        }
    }

    protected function buildPnrRetrieveForPricingSoapRequest(string $encodedNonce, string $passDigest, string $timestamp, string $messageId, array $params): string
    {
        $pnrNumber = $params['pnrNumber'] ?? '';

        $pnrRetrieveBody = <<<XML
<ns1:PNR_Retrieve xmlns:ns1="http://xml.amadeus.com/PNRRET_21_1_1A">
    <ns1:retrievalFacts>
        <ns1:retrieve>
            <ns1:type>2</ns1:type>
        </ns1:retrieve>
        <ns1:reservationOrProfileIdentifier>
            <ns1:reservation>
                <ns1:controlNumber>{$pnrNumber}</ns1:controlNumber>
            </ns1:reservation>
        </ns1:reservationOrProfileIdentifier>
    </ns1:retrievalFacts>
</ns1:PNR_Retrieve>
XML;

        return <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<soapenv:Envelope
    xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/"
    xmlns:sec="http://xml.amadeus.com/2010/06/Security_v1"
    xmlns:wsse="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-secext-1.0.xsd"
    xmlns:wsu="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-utility-1.0.xsd"
    xmlns:wsa="http://www.w3.org/2005/08/addressing"
    xmlns:ses="http://xml.amadeus.com/2010/06/Session_v3">
    <soapenv:Header>
        <wsa:MessageID>{$messageId}</wsa:MessageID>
        <wsa:Action>http://webservices.amadeus.com/PNRRET_21_1_1A</wsa:Action>
        <wsa:To>{$this->endpoint}</wsa:To>
        <wsse:Security>
            <wsse:UsernameToken wsu:Id="UsernameToken-1">
                <wsse:Username>{$this->username}</wsse:Username>
                <wsse:Nonce EncodingType="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-soap-message-security-1.0#Base64Binary">{$encodedNonce}</wsse:Nonce>
                <wsse:Password Type="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-username-token-profile-1.0#PasswordDigest">{$passDigest}</wsse:Password>
                <wsu:Created>{$timestamp}</wsu:Created>
            </wsse:UsernameToken>
        </wsse:Security>
        <sec:AMA_SecurityHostedUser>
            <sec:UserID AgentDutyCode="SU" RequestorType="U" PseudoCityCode="{$this->office}" POS_Type="1"/>
        </sec:AMA_SecurityHostedUser>
        <ses:Session TransactionStatusCode="Start"/>
    </soapenv:Header>
    <soapenv:Body>
        {$pnrRetrieveBody}
    </soapenv:Body>
</soapenv:Envelope>
XML;
    }

    protected function buildFarePricePnrWithBookingClassSoapRequest(string $messageId, array $session, array $params): string
    {
        $pricingOptionKey = $params['pricingOptionKey'] ?? 'RP';

        $farePriceBody = <<<XML
<ns1:Fare_PricePNRWithBookingClass xmlns:ns1="http://xml.amadeus.com/TPCBRQ_23_2_1A">
    <ns1:pricingOptionGroup>
        <ns1:pricingOptionKey>
            <ns1:pricingOptionKey>{$pricingOptionKey}</ns1:pricingOptionKey>
        </ns1:pricingOptionKey>
    </ns1:pricingOptionGroup>
</ns1:Fare_PricePNRWithBookingClass>
XML;

        return <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<soapenv:Envelope
    xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/"
    xmlns:sec="http://xml.amadeus.com/2010/06/Security_v1"
    xmlns:wsa="http://www.w3.org/2005/08/addressing"
    xmlns:ses="http://xml.amadeus.com/2010/06/Session_v3"
    xmlns:awsse="http://xml.amadeus.com/2010/06/Session_v3">
    <soapenv:Header>
        <wsa:MessageID>{$messageId}</wsa:MessageID>
        <wsa:Action>http://webservices.amadeus.com/TPCBRQ_23_2_1A</wsa:Action>
        <wsa:To>{$this->endpoint}</wsa:To>
        <ses:Session TransactionStatusCode="InSeries">
            <ses:SessionId>{$session['sessionId']}</ses:SessionId>
            <ses:SequenceNumber>{$session['sequenceNumber']}</ses:SequenceNumber>
            <ses:SecurityToken>{$session['securityToken']}</ses:SecurityToken>
        </ses:Session>
    </soapenv:Header>
    <soapenv:Body>
        {$farePriceBody}
    </soapenv:Body>
</soapenv:Envelope>
XML;
    }

    protected function sendPnrRetrieveForPricingRequest(string $soap): string
    {

        $ch = curl_init($this->endpoint);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                "Content-Type: text/xml; charset=utf-8",
                "SOAPAction: http://webservices.amadeus.com/PNRRET_21_1_1A",
                "Content-Length: " . strlen($soap),
            ],
            CURLOPT_POSTFIELDS => $soap,
            CURLOPT_SSL_VERIFYPEER => false, // disable in dev only
            CURLOPT_SSL_VERIFYHOST => false, // disable in dev only
        ]);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            $error = curl_error($ch);
            Log::error('PNR_Retrieve for pricing SOAP request failed', ['error' => $error]);
            throw new Exception('PNR_Retrieve for pricing SOAP request failed: ' . $error);
        }

        curl_close($ch);

        $this->logSoapRequestResponse('PNR_Retrieve for pricing', $soap, $response);

        return $response;
    }

    protected function sendFarePricePnrWithBookingClassRequest(string $soap): string
    {

        $ch = curl_init($this->endpoint);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                "Content-Type: text/xml; charset=utf-8",
                "SOAPAction: http://webservices.amadeus.com/TPCBRQ_23_2_1A",
                "Content-Length: " . strlen($soap),
            ],
            CURLOPT_POSTFIELDS => $soap,
            CURLOPT_SSL_VERIFYPEER => false, // disable in dev only
            CURLOPT_SSL_VERIFYHOST => false, // disable in dev only
        ]);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            $error = curl_error($ch);
            Log::error('Fare_PricePNRWithBookingClass SOAP request failed', ['error' => $error]);
            throw new Exception('Fare_PricePNRWithBookingClass SOAP request failed: ' . $error);
        }

        curl_close($ch);

        $this->logSoapRequestResponse('Fare_PricePNRWithBookingClass', $soap, $response);

        return $response;
    }

    public function fopCreateFormOfPayment(array $params = []): array
    {
        try {
            // Generate WS-Security credentials
            $nonce = random_bytes(16);
            $timestamp = gmdate("Y-m-d\TH:i:s\Z");
            $encodedNonce = base64_encode($nonce);
            $passDigest = base64_encode(sha1($nonce . $timestamp . sha1($this->password, true), true));

            // Generate unique MessageID
            $messageId = sprintf('urn:uuid:%s', bin2hex(random_bytes(16)));

            // STEP 1: PNR_Retrieve to initiate session
            $soap1 = $this->buildPnrRetrieveForFopSoapRequest($encodedNonce, $passDigest, $timestamp, $messageId, $params);
            $response1 = $this->sendPnrRetrieveForFopRequest($soap1);

            // Extract session
            $session = $this->extractSessionInfo($response1);
            if (!$session['sessionId']) {
                throw new Exception('Failed to extract session information from PNR_Retrieve response.');
            }

            // STEP 2: FOP_CreateFormOfPayment using existing session
            $session['sequenceNumber'] = (int)$session['sequenceNumber'] + 1;
            $soap2 = $this->buildFopCreateFormOfPaymentSoapRequest($messageId, $session, $params);
            $response2 = $this->sendFopCreateFormOfPaymentRequest($soap2);

            // Return FOP response as JSON
            return [
                'success' => true,
                'fop' => $this->xmlToJson($response2),
                'session' => [
                    'sessionId' => $session['sessionId'],
                    'sequenceNumber' => $session['sequenceNumber'],
                    'securityToken' => $session['securityToken']
                ]
            ];
        } catch (\Throwable $e) {
            Log::error('fopCreateFormOfPayment failed', [
                'error' => $e->getMessage(),
                'params' => $params
            ]);
            throw $e;
        }
    }

    protected function buildPnrRetrieveForFopSoapRequest(string $encodedNonce, string $passDigest, string $timestamp, string $messageId, array $params): string
    {
        $pnrNumber = $params['pnrNumber'] ?? '';

        $pnrRetrieveBody = <<<XML
<ns1:PNR_Retrieve xmlns:ns1="http://xml.amadeus.com/PNRRET_21_1_1A">
    <ns1:retrievalFacts>
        <ns1:retrieve>
            <ns1:type>2</ns1:type>
        </ns1:retrieve>
        <ns1:reservationOrProfileIdentifier>
            <ns1:reservation>
                <ns1:controlNumber>{$pnrNumber}</ns1:controlNumber>
            </ns1:reservation>
        </ns1:reservationOrProfileIdentifier>
    </ns1:retrievalFacts>
</ns1:PNR_Retrieve>
XML;

        return <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<soapenv:Envelope
    xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/"
    xmlns:sec="http://xml.amadeus.com/2010/06/Security_v1"
    xmlns:wsse="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-secext-1.0.xsd"
    xmlns:wsu="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-utility-1.0.xsd"
    xmlns:wsa="http://www.w3.org/2005/08/addressing"
    xmlns:ses="http://xml.amadeus.com/2010/06/Session_v3">
    <soapenv:Header>
        <wsa:MessageID>{$messageId}</wsa:MessageID>
        <wsa:Action>http://webservices.amadeus.com/PNRRET_21_1_1A</wsa:Action>
        <wsa:To>{$this->endpoint}</wsa:To>
        <wsse:Security>
            <wsse:UsernameToken wsu:Id="UsernameToken-1">
                <wsse:Username>{$this->username}</wsse:Username>
                <wsse:Nonce EncodingType="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-soap-message-security-1.0#Base64Binary">{$encodedNonce}</wsse:Nonce>
                <wsse:Password Type="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-username-token-profile-1.0#PasswordDigest">{$passDigest}</wsse:Password>
                <wsu:Created>{$timestamp}</wsu:Created>
            </wsse:UsernameToken>
        </wsse:Security>
        <sec:AMA_SecurityHostedUser>
            <sec:UserID AgentDutyCode="SU" RequestorType="U" PseudoCityCode="{$this->office}" POS_Type="1"/>
        </sec:AMA_SecurityHostedUser>
        <ses:Session TransactionStatusCode="Start"/>
    </soapenv:Header>
    <soapenv:Body>
        {$pnrRetrieveBody}
    </soapenv:Body>
</soapenv:Envelope>
XML;
    }

    protected function buildFopCreateFormOfPaymentSoapRequest(string $messageId, array $session, array $params): string
    {
        $fopCode = $params['fopCode'] ?? 'CASH';
        $sequenceNumber = $params['fopSequenceNumber'] ?? '1';

        $fopBody = <<<XML
<ns1:FOP_CreateFormOfPayment xmlns:ns1="http://xml.amadeus.com/TFOPCQ_19_2_1A">
    <ns1:transactionContext>
        <ns1:transactionDetails>
            <ns1:code>FP</ns1:code>
        </ns1:transactionDetails>
    </ns1:transactionContext>
    <ns1:fopGroup>
        <ns1:fopReference/>
        <ns1:mopDescription>
            <ns1:fopSequenceNumber>
                <ns1:sequenceDetails>
                    <ns1:number>{$sequenceNumber}</ns1:number>
                </ns1:sequenceDetails>
            </ns1:fopSequenceNumber>
            <ns1:mopDetails>
                <ns1:fopPNRDetails>
                    <ns1:fopDetails>
                        <ns1:fopCode>{$fopCode}</ns1:fopCode>
                    </ns1:fopDetails>
                </ns1:fopPNRDetails>
            </ns1:mopDetails>
        </ns1:mopDescription>
    </ns1:fopGroup>
</ns1:FOP_CreateFormOfPayment>
XML;

        return <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<soapenv:Envelope
    xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/"
    xmlns:sec="http://xml.amadeus.com/2010/06/Security_v1"
    xmlns:wsa="http://www.w3.org/2005/08/addressing"
    xmlns:ses="http://xml.amadeus.com/2010/06/Session_v3">
    <soapenv:Header>
        <wsa:MessageID>{$messageId}</wsa:MessageID>
        <wsa:Action>http://webservices.amadeus.com/TFOPCQ_19_2_1A</wsa:Action>
        <wsa:To>{$this->endpoint}</wsa:To>
        <ses:Session TransactionStatusCode="InSeries">
            <ses:SessionId>{$session['sessionId']}</ses:SessionId>
            <ses:SequenceNumber>{$session['sequenceNumber']}</ses:SequenceNumber>
            <ses:SecurityToken>{$session['securityToken']}</ses:SecurityToken>
        </ses:Session>
    </soapenv:Header>
    <soapenv:Body>
        {$fopBody}
    </soapenv:Body>
</soapenv:Envelope>
XML;
    }

    protected function sendPnrRetrieveForFopRequest(string $soap): string
    {

        $ch = curl_init($this->endpoint);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                "Content-Type: text/xml; charset=utf-8",
                "SOAPAction: http://webservices.amadeus.com/PNRRET_21_1_1A",
                "Content-Length: " . strlen($soap),
            ],
            CURLOPT_POSTFIELDS => $soap,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
        ]);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            $error = curl_error($ch);
            Log::error('PNR_Retrieve SOAP request failed', ['error' => $error]);
            throw new Exception('PNR_Retrieve SOAP request failed: ' . $error);
        }

        curl_close($ch);

        $this->logSoapRequestResponse('PNR_Retrieve for FOP', $soap, $response);

        return $response;
    }

    protected function sendFopCreateFormOfPaymentRequest(string $soap): string
    {

        $ch = curl_init($this->endpoint);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                "Content-Type: text/xml; charset=utf-8",
                "SOAPAction: http://webservices.amadeus.com/TFOPCQ_19_2_1A",
                "Content-Length: " . strlen($soap),
            ],
            CURLOPT_POSTFIELDS => $soap,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
        ]);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            $error = curl_error($ch);
            Log::error('FOP_CreateFormOfPayment SOAP request failed', ['error' => $error]);
            throw new Exception('FOP_CreateFormOfPayment SOAP request failed: ' . $error);
        }

        curl_close($ch);

        $this->logSoapRequestResponse('FOP_CreateFormOfPayment', $soap, $response);

        return $response;
    }

    protected function xmlToJson(string $xmlString): array
    {
        // Remove namespaces for simpler parsing
        $xmlWithoutNs = preg_replace('/(<\/?)(\w+):([^>]*>)/', '$1$2$3', $xmlString);

        $xml = simplexml_load_string($xmlWithoutNs, SimpleXMLElement::class, LIBXML_NOCDATA);

        if (!$xml) {
            // Log the XML response for debugging
            Log::error('Failed to parse XML response', ['xml' => $xmlString]);
            throw new Exception('Failed to parse XML response. Check logs for details.');
        }

        return json_decode(json_encode($xml, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), true);
    }

    public function ticketCreateTSTFromPricing(array $params = []): array
    {
        try {
            // Generate WS-Security credentials
            $nonce = random_bytes(16);
            $timestamp = gmdate("Y-m-d\TH:i:s\Z");
            $encodedNonce = base64_encode($nonce);
            $passDigest = base64_encode(sha1($nonce . $timestamp . sha1($this->password, true), true));

            // Generate unique MessageID
            $messageId = sprintf('urn:uuid:%s', bin2hex(random_bytes(16)));

            // STEP 1: PNR_Retrieve to initiate session
            $soap1 = $this->buildPnrRetrieveForTstSoapRequest($encodedNonce, $passDigest, $timestamp, $messageId, $params);
            $response1 = $this->sendPnrRetrieveForTstRequest($soap1);

            // Extract session
            $session = $this->extractSessionInfo($response1);
            if (!$session['sessionId']) {
                throw new Exception('Failed to extract session information from PNR_Retrieve response.');
            }

            // STEP 2: Fare_PricePNRWithBookingClass to price the PNR
            $session['sequenceNumber'] = (int)$session['sequenceNumber'] + 1;
            $soap2 = $this->buildFarePricePnrWithBookingClassSoapRequest($messageId, $session, $params);
            $response2 = $this->sendFarePricePnrWithBookingClassRequest($soap2);

            // STEP 3: Ticket_CreateTSTFromPricing using existing session
            $session['sequenceNumber'] = (int)$session['sequenceNumber'] + 1;
            $soap3 = $this->buildTicketCreateTstFromPricingSoapRequest($messageId, $session, $params);
            $response3 = $this->sendTicketCreateTstFromPricingRequest($soap3);

            // Base payload with TST creation response
            $result = [
                'Ticket_CreateTSTFromPricing' => $this->xmlToJson($response3),
            ];

            // STEP 4: PNR_AddMultiElements with optionCode=11 to END TRANSACTION and SAVE TST to PNR
            // This is CRITICAL - without this step, the TST will NOT be persisted/locked
            try {
                $session['sequenceNumber'] = (int)$session['sequenceNumber'] + 1;
                $soap4 = $this->buildPnrCommitSoapRequest($messageId, $session);
                $response4 = $this->sendPnrAddMultiElementsRequest($soap4);
                $result['PNR_Commit'] = $this->xmlToJson($response4);
            } catch (\Throwable $e) {
                $result['PNR_Commit'] = [
                    'success' => false,
                    'error' => $e->getMessage(),
                ];
            }

            // STEP 5: Ticket_DisplayTST using existing session (attempt; include even if it fails)
            try {
                $session['sequenceNumber'] = (int)$session['sequenceNumber'] + 1;
                $soap5 = $this->buildTicketDisplayTstSoapRequest($messageId, $session, $params);
                $response5 = $this->sendTicketDisplayTstRequest($soap5);
                $result['Ticket_DisplayTST'] = $this->xmlToJson($response5);
            } catch (\Throwable $e) {
                $result['Ticket_DisplayTST'] = [
                    'success' => false,
                    'error' => $e->getMessage(),
                ];
            }

            return $result;
        } catch (\Throwable $e) {
            Log::error('ticketCreateTSTFromPricing failed', [
                'error' => $e->getMessage(),
                'params' => $params
            ]);

            // If the first call flow fails at any point, return only Ticket_CreateTSTFromPricing with error
            return [
                'Ticket_CreateTSTFromPricing' => [
                    'success' => false,
                    'error' => $e->getMessage(),
                ],
            ];
        }
    }

    protected function buildPnrRetrieveForTstSoapRequest(string $encodedNonce, string $passDigest, string $timestamp, string $messageId, array $params): string
    {
        $pnrNumber = $params['pnrNumber'] ?? '';

        $pnrRetrieveBody = <<<XML
<ns1:PNR_Retrieve xmlns:ns1="http://xml.amadeus.com/PNRRET_21_1_1A">
    <ns1:retrievalFacts>
        <ns1:retrieve>
            <ns1:type>2</ns1:type>
        </ns1:retrieve>
        <ns1:reservationOrProfileIdentifier>
            <ns1:reservation>
                <ns1:controlNumber>{$pnrNumber}</ns1:controlNumber>
            </ns1:reservation>
        </ns1:reservationOrProfileIdentifier>
    </ns1:retrievalFacts>
</ns1:PNR_Retrieve>
XML;

        return <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<soapenv:Envelope
    xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/"
    xmlns:sec="http://xml.amadeus.com/2010/06/Security_v1"
    xmlns:wsse="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-secext-1.0.xsd"
    xmlns:wsu="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-utility-1.0.xsd"
    xmlns:wsa="http://www.w3.org/2005/08/addressing"
    xmlns:ses="http://xml.amadeus.com/2010/06/Session_v3">
    <soapenv:Header>
        <wsa:MessageID>{$messageId}</wsa:MessageID>
        <wsa:Action>http://webservices.amadeus.com/PNRRET_21_1_1A</wsa:Action>
        <wsa:To>{$this->endpoint}</wsa:To>
        <wsse:Security>
            <wsse:UsernameToken wsu:Id="UsernameToken-1">
                <wsse:Username>{$this->username}</wsse:Username>
                <wsse:Nonce EncodingType="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-soap-message-security-1.0#Base64Binary">{$encodedNonce}</wsse:Nonce>
                <wsse:Password Type="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-username-token-profile-1.0#PasswordDigest">{$passDigest}</wsse:Password>
                <wsu:Created>{$timestamp}</wsu:Created>
            </wsse:UsernameToken>
        </wsse:Security>
        <sec:AMA_SecurityHostedUser>
            <sec:UserID AgentDutyCode="SU" RequestorType="U" PseudoCityCode="{$this->office}" POS_Type="1"/>
        </sec:AMA_SecurityHostedUser>
        <ses:Session TransactionStatusCode="Start"/>
    </soapenv:Header>
    <soapenv:Body>
        {$pnrRetrieveBody}
    </soapenv:Body>
</soapenv:Envelope>
XML;
    }

    /**
     * Build PNR_AddMultiElements SOAP request with optionCode=11 to End Transaction and save changes
     * This is used to commit/lock the TST to the PNR
     * Optionally includes FM element for commission when commission params are provided
     */
    protected function buildPnrCommitSoapRequest(string $messageId, array $session, array $params = []): string
    {
        // optionCode meanings:
        // 0 = No special processing
        // 10 = End transaction and commit
        // 11 = End transaction, save but keep PNR in session
        // 20 = Ignore changes

        // RF (Received From) element is REQUIRED when ending transaction
        $reference = $this->office;

        // Build FM (Commission) element if commission is provided
        // Commission format: FM*M5 = 5% commission, FM*A100 = fixed amount 100
        $commissionElement = '';
        $commissionValue = $params['commissionValue'] ?? null;
        $commissionType = $params['commissionType'] ?? 'P'; // P = Percentage, A = Amount

        if ($commissionValue !== null) {
            // Map commission type to Amadeus format
            // M = Percentage commission (use percentage field)
            // A = Fixed amount commission (use amount field)
            if ($commissionType === 'A') {
                // Fixed amount commission
                $commissionElement = <<<XML
    <ns1:dataElementsIndiv>
      <ns1:elementManagementData>
        <ns1:segmentName>FM</ns1:segmentName>
      </ns1:elementManagementData>
      <ns1:commission>
        <ns1:passengerType>PAX</ns1:passengerType>
        <ns1:commissionInfo>
          <ns1:amount>{$commissionValue}</ns1:amount>
        </ns1:commissionInfo>
      </ns1:commission>
    </ns1:dataElementsIndiv>
XML;
            } else {
                // Percentage commission (default)
                $commissionElement = <<<XML
    <ns1:dataElementsIndiv>
      <ns1:elementManagementData>
        <ns1:segmentName>FM</ns1:segmentName>
      </ns1:elementManagementData>
      <ns1:commission>
        <ns1:passengerType>PAX</ns1:passengerType>
        <ns1:commissionInfo>
          <ns1:percentage>{$commissionValue}</ns1:percentage>
        </ns1:commissionInfo>
      </ns1:commission>
    </ns1:dataElementsIndiv>
XML;
            }
        }

        $pnrCommitBody = <<<XML
<ns1:PNR_AddMultiElements xmlns:ns1="http://xml.amadeus.com/PNRADD_22_1_1A">
  <ns1:pnrActions>
    <ns1:optionCode>11</ns1:optionCode>
  </ns1:pnrActions>
  <ns1:dataElementsMaster>
    <ns1:marker1/>
    <ns1:dataElementsIndiv>
      <ns1:elementManagementData>
        <ns1:segmentName>RF</ns1:segmentName>
      </ns1:elementManagementData>
      <ns1:freetextData>
        <ns1:freetextDetail>
          <ns1:subjectQualifier>3</ns1:subjectQualifier>
          <ns1:type>P22</ns1:type>
        </ns1:freetextDetail>
        <ns1:longFreetext>TST LOCK/{$reference}</ns1:longFreetext>
      </ns1:freetextData>
    </ns1:dataElementsIndiv>
{$commissionElement}
  </ns1:dataElementsMaster>
</ns1:PNR_AddMultiElements>
XML;

        return <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<soapenv:Envelope
    xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/"
    xmlns:wsa="http://www.w3.org/2005/08/addressing"
    xmlns:ses="http://xml.amadeus.com/2010/06/Session_v3">
    <soapenv:Header>
        <wsa:MessageID>{$messageId}</wsa:MessageID>
        <wsa:Action>http://webservices.amadeus.com/PNRADD_22_1_1A</wsa:Action>
        <wsa:To>{$this->endpoint}</wsa:To>
        <ses:Session TransactionStatusCode="InSeries">
            <ses:SessionId>{$session['sessionId']}</ses:SessionId>
            <ses:SequenceNumber>{$session['sequenceNumber']}</ses:SequenceNumber>
            <ses:SecurityToken>{$session['securityToken']}</ses:SecurityToken>
        </ses:Session>
    </soapenv:Header>
    <soapenv:Body>
        {$pnrCommitBody}
    </soapenv:Body>
</soapenv:Envelope>
XML;
    }

    protected function buildTicketCreateTstFromPricingSoapRequest(string $messageId, array $session, array $params): string
    {
        $tstReferences = $params['tstReferences'] ?? ['1'];
        if (!is_array($tstReferences) || empty($tstReferences)) {
            $tstReferences = ['1'];
        }

        $psaListXml = '';
        foreach ($tstReferences as $tstRef) {
            $safeRef = htmlspecialchars((string)$tstRef, ENT_QUOTES | ENT_XML1);
            $psaListXml .= "            <psaList>\n" .
                "                <itemReference>\n" .
                "                    <referenceType>TST</referenceType>\n" .
                "                    <uniqueReference>{$safeRef}</uniqueReference>\n" .
                "                </itemReference>\n" .
                "            </psaList>\n";
        }

        $tstBody = <<<XML
<ns1:Ticket_CreateTSTFromPricing xmlns:ns1="http://xml.amadeus.com/TAUTCQ_04_1_1A">
{$psaListXml}
</ns1:Ticket_CreateTSTFromPricing>
XML;

        return <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<soapenv:Envelope
    xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/"
    xmlns:sec="http://xml.amadeus.com/2010/06/Security_v1"
    xmlns:wsa="http://www.w3.org/2005/08/addressing"
    xmlns:ses="http://xml.amadeus.com/2010/06/Session_v3">
    <soapenv:Header>
        <wsa:MessageID>{$messageId}</wsa:MessageID>
        <wsa:Action>http://webservices.amadeus.com/TAUTCQ_04_1_1A</wsa:Action>
        <wsa:To>{$this->endpoint}</wsa:To>
        <ses:Session TransactionStatusCode="InSeries">
            <ses:SessionId>{$session['sessionId']}</ses:SessionId>
            <ses:SequenceNumber>{$session['sequenceNumber']}</ses:SequenceNumber>
            <ses:SecurityToken>{$session['securityToken']}</ses:SecurityToken>
        </ses:Session>
    </soapenv:Header>
    <soapenv:Body>
{$tstBody}
    </soapenv:Body>
</soapenv:Envelope>
XML;
    }

    protected function sendPnrRetrieveForTstRequest(string $soap): string
    {

        $ch = curl_init($this->endpoint);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                "Content-Type: text/xml; charset=utf-8",
                "SOAPAction: http://webservices.amadeus.com/PNRRET_21_1_1A",
                "Content-Length: " . strlen($soap),
            ],
            CURLOPT_POSTFIELDS => $soap,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
        ]);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            $error = curl_error($ch);
            Log::error('PNR_Retrieve SOAP request failed', ['error' => $error]);
            throw new Exception('PNR_Retrieve SOAP request failed: ' . $error);
        }

        curl_close($ch);

        $this->logSoapRequestResponse('PNR_Retrieve for TST', $soap, $response);

        return $response;
    }

    protected function sendTicketCreateTstFromPricingRequest(string $soap): string
    {

        $ch = curl_init($this->endpoint);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                "Content-Type: text/xml; charset=utf-8",
                "SOAPAction: http://webservices.amadeus.com/TAUTCQ_04_1_1A",
                "Content-Length: " . strlen($soap),
            ],
            CURLOPT_POSTFIELDS => $soap,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
        ]);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            $error = curl_error($ch);
            Log::error('Ticket_CreateTSTFromPricing SOAP request failed', ['error' => $error]);
            throw new Exception('Ticket_CreateTSTFromPricing SOAP request failed: ' . $error);
        }

        curl_close($ch);

        $this->logSoapRequestResponse('Ticket_CreateTSTFromPricing', $soap, $response);

        return $response;
    }

    protected function buildTicketDisplayTstSoapRequest(string $messageId, array $session, array $params): string
    {
        $displayMode = $params['displayMode'] ?? 'ALL';

        $displayBody = <<<XML
<ns1:Ticket_DisplayTST xmlns:ns1="http://xml.amadeus.com/TTSTRQ_15_1_1A">
    <ns1:displayMode>
        <ns1:attributeDetails>
            <ns1:attributeType>{$displayMode}</ns1:attributeType>
        </ns1:attributeDetails>
    </ns1:displayMode>
</ns1:Ticket_DisplayTST>
XML;

        return <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<soapenv:Envelope
    xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/"
    xmlns:sec="http://xml.amadeus.com/2010/06/Security_v1"
    xmlns:wsa="http://www.w3.org/2005/08/addressing"
    xmlns:ses="http://xml.amadeus.com/2010/06/Session_v3">
    <soapenv:Header>
        <wsa:MessageID>{$messageId}</wsa:MessageID>
        <wsa:Action>http://webservices.amadeus.com/TTSTRQ_15_1_1A</wsa:Action>
        <wsa:To>{$this->endpoint}</wsa:To>
        <ses:Session TransactionStatusCode="InSeries">
            <ses:SessionId>{$session['sessionId']}</ses:SessionId>
            <ses:SequenceNumber>{$session['sequenceNumber']}</ses:SequenceNumber>
            <ses:SecurityToken>{$session['securityToken']}</ses:SecurityToken>
        </ses:Session>
    </soapenv:Header>
    <soapenv:Body>
        {$displayBody}
    </soapenv:Body>
</soapenv:Envelope>
XML;
    }

    protected function sendTicketDisplayTstRequest(string $soap): string
    {

        $ch = curl_init($this->endpoint);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                "Content-Type: text/xml; charset=utf-8",
                "SOAPAction: http://webservices.amadeus.com/TTSTRQ_15_1_1A",
                "Content-Length: " . strlen($soap),
            ],
            CURLOPT_POSTFIELDS => $soap,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
        ]);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            $error = curl_error($ch);
            Log::error('Ticket_DisplayTST SOAP request failed', ['error' => $error]);
            throw new Exception('Ticket_DisplayTST SOAP request failed: ' . $error);
        }

        curl_close($ch);

        $this->logSoapRequestResponse('Ticket_DisplayTST', $soap, $response);

        return $response;
    }

    public function issueTicket(array $params = []): array
    {
        try {
            // Generate WS-Security credentials
            $nonce = random_bytes(16);
            $timestamp = gmdate("Y-m-d\TH:i:s\Z");
            $encodedNonce = base64_encode($nonce);
            $passDigest = base64_encode(sha1($nonce . $timestamp . sha1($this->password, true), true));

            // Generate unique MessageID
            $messageId = sprintf('urn:uuid:%s', bin2hex(random_bytes(16)));

            // STEP 1: PNR_Retrieve to initiate session
            $soap1 = $this->buildPnrRetrieveForTicketIssuanceSoapRequest($encodedNonce, $passDigest, $timestamp, $messageId, $params);
            $response1 = $this->sendPnrRetrieveForTicketIssuanceRequest($soap1);

            // Extract session
            $session = $this->extractSessionInfo($response1);
            if (!$session['sessionId']) {
                throw new Exception('Failed to extract session information from PNR_Retrieve response.');
            }

            // STEP 2: Ticket_DisplayTST to get existing stored TST references
            // We use this instead of creating new TST since the TST was already stored via ticketCreateTSTFromPricing
            $session['sequenceNumber'] = (int)$session['sequenceNumber'] + 1;
            $soap2 = $this->buildTicketDisplayTstSoapRequest($messageId, $session, $params);
            $response2 = $this->sendTicketDisplayTstRequest($soap2);

            // Parse TST display response to get TST references
            $tstDisplayResponse = $this->xmlToJson($response2);
            $tstReferences = $this->extractTstReferencesFromDisplay($tstDisplayResponse);

            if (empty($tstReferences)) {
                throw new Exception('No TST found in PNR. Please run Ticket_CreateTSTFromPricing first.');
            }

            // STEP 3: FOP_CreateFormOfPayment using existing session
            $session['sequenceNumber'] = (int)$session['sequenceNumber'] + 1;
            $soap3 = $this->buildFopCreateFormOfPaymentSoapRequest($messageId, $session, $params);
            $response3 = $this->sendFopCreateFormOfPaymentRequest($soap3);

            // STEP 4: PNR_AddMultiElements with RF and optional FM (commission) to commit FOP changes
            // This is REQUIRED - "NEED RECEIVED FROM" error occurs without this
            // Commission (FM element) is also added here if commission params are provided
            $session['sequenceNumber'] = (int)$session['sequenceNumber'] + 1;
            $soap4 = $this->buildPnrCommitSoapRequest($messageId, $session, $params);
            $response4 = $this->sendPnrAddMultiElementsRequest($soap4);

            // STEP 5: DocIssuance_IssueTicket using existing session
            $session['sequenceNumber'] = (int)$session['sequenceNumber'] + 1;
            $params['tstReferences'] = $tstReferences; // Use extracted TST references from display
            $soap5 = $this->buildDocIssuanceIssueTicketSoapRequest($messageId, $session, $params);
            $response5 = $this->sendDocIssuanceIssueTicketRequest($soap5);

            // Return the ticket issuance response as JSON
            return [
                'success' => true,
                'DocIssuance_IssueTicketReply' => $this->xmlToJson($response5),
                'tstReferencesUsed' => $tstReferences,
                'session' => [
                    'sessionId' => $session['sessionId'],
                    'sequenceNumber' => $session['sequenceNumber'],
                    'securityToken' => $session['securityToken']
                ]
            ];
        } catch (\Throwable $e) {
            Log::error('issueTicket failed', [
                'error' => $e->getMessage(),
                'params' => $params
            ]);
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Extract TST references from Ticket_DisplayTST response
     */
    protected function extractTstReferencesFromDisplay(array $tstDisplayResponse): array
    {
        $references = [];

        // Navigate to the TST list in the response
        $fareList = $tstDisplayResponse['soapenvBody']['Ticket_DisplayTSTReply']['fareList'] ?? null;

        if (!$fareList) {
            Log::warning('extractTstReferencesFromDisplay - No fareList found in response');
            return $references;
        }

        // Handle single or multiple fare lists
        // The TST reference is in fareReference.uniqueReference (not tstReference)
        if (isset($fareList['fareReference'])) {
            // Single TST - fareReference contains the TST number
            $ref = $fareList['fareReference']['uniqueReference'] ?? null;
            if ($ref) {
                $references[] = $ref;
                Log::info('extractTstReferencesFromDisplay - Single TST found', ['ref' => $ref]);
            }
        } elseif (is_array($fareList) && !isset($fareList['fareReference'])) {
            // Multiple TSTs - array of fares
            foreach ($fareList as $key => $fare) {
                if (is_array($fare) && isset($fare['fareReference'])) {
                    $ref = $fare['fareReference']['uniqueReference'] ?? null;
                    if ($ref) {
                        $references[] = $ref;
                        Log::info('extractTstReferencesFromDisplay - Multiple TST found', ['key' => $key, 'ref' => $ref]);
                    }
                }
            }
        }

        Log::info('extractTstReferencesFromDisplay - Final references', ['references' => $references]);

        return $references;
    }

    protected function extractTstReferences(array $tstResponse): array
    {
        $tstReferences = [];

        // Try to extract TST references from the response
        if (isset($tstResponse['soapenvBody']['Ticket_CreateTSTFromPricingReply']['tstReference'])) {
            $tstRefs = $tstResponse['soapenvBody']['Ticket_CreateTSTFromPricingReply']['tstReference'];

            // Handle single TST reference
            if (isset($tstRefs['reference']['uniqueReference'])) {
                $tstReferences[] = $tstRefs['reference']['uniqueReference'];
            }
            // Handle multiple TST references
            elseif (is_array($tstRefs)) {
                foreach ($tstRefs as $ref) {
                    if (isset($ref['reference']['uniqueReference'])) {
                        $tstReferences[] = $ref['reference']['uniqueReference'];
                    }
                }
            }
        }

        // If no TST references found, default to ['1']
        if (empty($tstReferences)) {
            $tstReferences = ['1'];
        }

        return $tstReferences;
    }

    protected function buildPnrRetrieveForTicketIssuanceSoapRequest(string $encodedNonce, string $passDigest, string $timestamp, string $messageId, array $params): string
    {
        $pnrNumber = $params['pnrNumber'] ?? '';

        $pnrRetrieveBody = <<<XML
<ns1:PNR_Retrieve xmlns:ns1="http://xml.amadeus.com/PNRRET_21_1_1A">
    <ns1:retrievalFacts>
        <ns1:retrieve>
            <ns1:type>2</ns1:type>
        </ns1:retrieve>
        <ns1:reservationOrProfileIdentifier>
            <ns1:reservation>
                <ns1:controlNumber>{$pnrNumber}</ns1:controlNumber>
            </ns1:reservation>
        </ns1:reservationOrProfileIdentifier>
    </ns1:retrievalFacts>
</ns1:PNR_Retrieve>
XML;

        return <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<soapenv:Envelope
    xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/"
    xmlns:sec="http://xml.amadeus.com/2010/06/Security_v1"
    xmlns:wsse="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-secext-1.0.xsd"
    xmlns:wsu="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-utility-1.0.xsd"
    xmlns:wsa="http://www.w3.org/2005/08/addressing"
    xmlns:ses="http://xml.amadeus.com/2010/06/Session_v3">
    <soapenv:Header>
        <wsa:MessageID>{$messageId}</wsa:MessageID>
        <wsa:Action>http://webservices.amadeus.com/PNRRET_21_1_1A</wsa:Action>
        <wsa:To>{$this->endpoint}</wsa:To>
        <wsse:Security>
            <wsse:UsernameToken wsu:Id="UsernameToken-1">
                <wsse:Username>{$this->username}</wsse:Username>
                <wsse:Nonce EncodingType="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-soap-message-security-1.0#Base64Binary">{$encodedNonce}</wsse:Nonce>
                <wsse:Password Type="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-username-token-profile-1.0#PasswordDigest">{$passDigest}</wsse:Password>
                <wsu:Created>{$timestamp}</wsu:Created>
            </wsse:UsernameToken>
        </wsse:Security>
        <sec:AMA_SecurityHostedUser>
            <sec:UserID AgentDutyCode="SU" RequestorType="U" PseudoCityCode="{$this->office}" POS_Type="1"/>
        </sec:AMA_SecurityHostedUser>
        <ses:Session TransactionStatusCode="Start"/>
    </soapenv:Header>
    <soapenv:Body>
        {$pnrRetrieveBody}
    </soapenv:Body>
</soapenv:Envelope>
XML;
    }

    protected function buildDocIssuanceIssueTicketSoapRequest(string $messageId, array $session, array $params): string
    {
        $tstReferences = $params['tstReferences'] ?? ['1'];
        if (!is_array($tstReferences) || empty($tstReferences)) {
            $tstReferences = ['1'];
        }

        // Build selection entries for TST references
        $selectionXml = '';
        if (!empty($tstReferences)) {
            $referenceDetailsXml = '';
            foreach ($tstReferences as $tstNum) {
                $referenceDetailsXml .= "            <referenceDetails>\n" .
                    "                <type>TST</type>\n" .
                    "                <value>" . htmlspecialchars($tstNum) . "</value>\n" .
                    "            </referenceDetails>\n";
            }

            $selectionXml = "    <selection>\n" .
                $referenceDetailsXml .
                "    </selection>\n";
        }

        // Build commission element if commission is provided
        // commissionType: 'P' for percentage, 'A' for amount
        // commissionValue: the commission value (e.g., '5' for 5% or '100' for 100 amount)
        // Format: attributeDescription should be like "P5" for 5% or "A100" for 100 amount
        $commissionXml = '';
        $commissionValue = $params['commissionValue'] ?? null;
        $commissionType = $params['commissionType'] ?? 'P'; // Default to percentage

        if ($commissionValue !== null) {
            // CMR = Commission element
            // attributeDescription format: P5 = 5% percentage, A100 = 100 fixed amount
            $commissionDescription = $commissionType . $commissionValue;
            $commissionXml = <<<XML
    <otherCompoundOptions>
        <attributeDetails>
            <attributeType>CMR</attributeType>
            <attributeDescription>{$commissionDescription}</attributeDescription>
        </attributeDetails>
    </otherCompoundOptions>
XML;
        }

        // Use the correct namespace for DocIssuance_IssueTicket
        $ticketIssuanceBody = <<<XML
<DocIssuance_IssueTicket xmlns="http://xml.amadeus.com/TTKTIQ_15_1_1A">
{$selectionXml}{$commissionXml}
</DocIssuance_IssueTicket>
XML;

        return <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<soapenv:Envelope
    xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/"
    xmlns:sec="http://xml.amadeus.com/2010/06/Security_v1"
    xmlns:wsa="http://www.w3.org/2005/08/addressing"
    xmlns:ses="http://xml.amadeus.com/2010/06/Session_v3">
    <soapenv:Header>
        <wsa:MessageID>{$messageId}</wsa:MessageID>
        <wsa:Action>http://webservices.amadeus.com/TTKTIQ_15_1_1A</wsa:Action>
        <wsa:To>{$this->endpoint}</wsa:To>
        <ses:Session TransactionStatusCode="InSeries">
            <ses:SessionId>{$session['sessionId']}</ses:SessionId>
            <ses:SequenceNumber>{$session['sequenceNumber']}</ses:SequenceNumber>
            <ses:SecurityToken>{$session['securityToken']}</ses:SecurityToken>
        </ses:Session>
    </soapenv:Header>
    <soapenv:Body>
        {$ticketIssuanceBody}
    </soapenv:Body>
</soapenv:Envelope>
XML;
    }

    protected function sendPnrRetrieveForTicketIssuanceRequest(string $soap): string
    {

        $ch = curl_init($this->endpoint);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                "Content-Type: text/xml; charset=utf-8",
                "SOAPAction: http://webservices.amadeus.com/PNRRET_21_1_1A",
                "Content-Length: " . strlen($soap),
            ],
            CURLOPT_POSTFIELDS => $soap,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
        ]);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            $error = curl_error($ch);
            Log::error('PNR_Retrieve for ticket issuance SOAP request failed', ['error' => $error]);
            throw new Exception('PNR_Retrieve for ticket issuance SOAP request failed: ' . $error);
        }

        curl_close($ch);

        $this->logSoapRequestResponse('PNR_Retrieve for ticket issuance', $soap, $response);

        return $response;
    }

    protected function sendDocIssuanceIssueTicketRequest(string $soap): string
    {

        $ch = curl_init($this->endpoint);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                "Content-Type: text/xml; charset=utf-8",
                "SOAPAction: http://webservices.amadeus.com/TTKTIQ_15_1_1A",
                "Content-Length: " . strlen($soap),
            ],
            CURLOPT_POSTFIELDS => $soap,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
        ]);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            $error = curl_error($ch);
            Log::error('DocIssuance_IssueTicket SOAP request failed', ['error' => $error]);
            throw new Exception('DocIssuance_IssueTicket SOAP request failed: ' . $error);
        }

        curl_close($ch);

        $this->logSoapRequestResponse('DocIssuance_IssueTicket', $soap, $response);

        return $response;
    }

    protected function logSoapRequestResponse(string $step, string $request, string $response): void
    {
        Log::info("Amadeus SOAP Request - {$step}", [
            'request' => $request,
            'response' => $response
        ]);
    }

    /**
     * Get Fare Family Description from Amadeus
     *
     * @param array $params - fareFamilyName, origin, destination, carrier, flightDate (optional)
     * @return array
     */
    public function getFareFamilyDescription(array $params = []): array
    {
        try {
            // Generate WS-Security credentials
            $nonce = random_bytes(16);
            $timestamp = gmdate("Y-m-d\TH:i:s\Z");
            $encodedNonce = base64_encode($nonce);
            $passDigest = base64_encode(sha1($nonce . $timestamp . sha1($this->password, true), true));
            $messageId = uniqid('gfd_');

            // Build SOAP Envelope
            $soap = $this->buildFareFamilyDescriptionSoapRequest($encodedNonce, $passDigest, $timestamp, $messageId, $params);

            // Send Request
            $response = $this->sendFareFamilyDescriptionRequest($soap);

            // Convert XML to JSON Array
            return $this->xmlToJson($response);
        } catch (\Throwable $e) {
            Log::error('Fare_GetFareFamilyDescription failed', [
                'error' => $e->getMessage(),
                'params' => $params
            ]);
            throw $e;
        }
    }

    /**
     * Build SOAP request for Fare_GetFareFamilyDescription
     */
    protected function buildFareFamilyDescriptionSoapRequest(
        string $encodedNonce,
        string $passDigest,
        string $timestamp,
        string $messageId,
        array $params
    ): string {
        $fareFamilyName = $params['fareFamilyName'] ?? '';
        $origin = $params['origin'] ?? '';
        $destination = $params['destination'] ?? '';
        $carrier = $params['carrier'] ?? '';
        $flightDate = $params['flightDate'] ?? null;

        // Build date element if provided
        $dateElement = '';
        if ($flightDate) {
            $date = \DateTime::createFromFormat('Y-m-d', $flightDate);
            if ($date) {
                $dateElement = "
                <flightDateInformation>
                    <dateTime>
                        <year>{$date->format('Y')}</year>
                        <month>{$date->format('n')}</month>
                        <day>{$date->format('j')}</day>
                    </dateTime>
                </flightDateInformation>";
            }
        }

        return <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/"
                  xmlns:sec="http://xml.amadeus.com/2010/06/Security_v1"
                  xmlns:typ="http://xml.amadeus.com/2010/06/Types_v1"
                  xmlns:iat="http://www.iata.org/IATA/2007/00/IATA2010.1"
                  xmlns:app="http://xml.amadeus.com/2010/06/AppMdw_CommonTypes_v3"
                  xmlns:link="http://wsdl.amadeus.com/2010/06/ws/Link_v1"
                  xmlns:ses="http://xml.amadeus.com/2010/06/Session_v3"
                  xmlns:gfd="http://xml.amadeus.com/TFQFRQ_18_1_1A">
    <soapenv:Header>
        <add:MessageID xmlns:add="http://www.w3.org/2005/08/addressing">{$messageId}</add:MessageID>
        <add:Action xmlns:add="http://www.w3.org/2005/08/addressing">http://webservices.amadeus.com/TFQFRQ_18_1_1A</add:Action>
        <add:To xmlns:add="http://www.w3.org/2005/08/addressing">{$this->endpoint}</add:To>
        <link:TransactionFlowLink>
            <link:Consumer>
                <link:UniqueID>TRAVELDATA_FFD</link:UniqueID>
            </link:Consumer>
        </link:TransactionFlowLink>
        <oas:Security xmlns:oas="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-secext-1.0.xsd">
            <oas:UsernameToken xmlns:oas1="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-utility-1.0.xsd" oas1:Id="UsernameToken-1">
                <oas:Username>{$this->username}</oas:Username>
                <oas:Nonce EncodingType="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-soap-message-security-1.0#Base64Binary">{$encodedNonce}</oas:Nonce>
                <oas:Password Type="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-username-token-profile-1.0#PasswordDigest">{$passDigest}</oas:Password>
                <oas1:Created>{$timestamp}</oas1:Created>
            </oas:UsernameToken>
        </oas:Security>
        <AMA_SecurityHostedUser xmlns="http://xml.amadeus.com/2010/06/Security_v1">
            <UserID POS_Type="1" PseudoCityCode="{$this->office}" AgentDutyCode="SU" RequestorType="U"/>
        </AMA_SecurityHostedUser>
    </soapenv:Header>
    <soapenv:Body>
        <Fare_GetFareFamilyDescription xmlns="http://xml.amadeus.com/TFQFRQ_18_1_1A">
            <standaloneDescriptionRequest>
                <fareInformation>
                    <discountDetails>
                        <rateCategory>{$fareFamilyName}</rateCategory>
                    </discountDetails>
                </fareInformation>
                <itineraryInformation>
                    <origin>{$origin}</origin>
                    <destination>{$destination}</destination>
                </itineraryInformation>
                <carrierInformation>
                    <companyIdentification>
                        <otherCompany>{$carrier}</otherCompany>
                    </companyIdentification>
                </carrierInformation>
                {$dateElement}
            </standaloneDescriptionRequest>
        </Fare_GetFareFamilyDescription>
    </soapenv:Body>
</soapenv:Envelope>
XML;
    }

    /**
     * Send Fare_GetFareFamilyDescription SOAP request
     */
    protected function sendFareFamilyDescriptionRequest(string $soap): string
    {
        $ch = curl_init();

        curl_setopt_array($ch, [
            CURLOPT_URL => $this->endpoint,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                'Content-Type: text/xml; charset=utf-8',
                'SOAPAction: http://webservices.amadeus.com/TFQFRQ_18_1_1A',
            ],
            CURLOPT_POSTFIELDS => $soap,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
        ]);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            $error = curl_error($ch);
            Log::error('Fare_GetFareFamilyDescription SOAP request failed', ['error' => $error]);
            throw new Exception('Fare_GetFareFamilyDescription SOAP request failed: ' . $error);
        }

        curl_close($ch);

        $this->logSoapRequestResponse('Fare_GetFareFamilyDescription', $soap, $response);

        return $response;
    }

}


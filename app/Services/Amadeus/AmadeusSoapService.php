<?php

namespace App\Services\Amadeus;

use Exception;
use Illuminate\Support\Facades\Log;

class AmadeusSoapService
{
    protected string $endpoint;
    protected string $username;
    protected string $password;
    protected string $office;
    protected string $dutyCode;
    protected string $orgId;
    protected int $timeout;

    public function __construct()
    {
        $this->endpoint = config('amadeus.endpoint');
        $this->username = config('amadeus.user_id');
        $this->password = config('amadeus.password');
        $this->office = config('amadeus.office_id');
        $this->dutyCode = config('amadeus.duty_code', 'SU');
        $this->orgId = config('amadeus.org_id', '');
        $this->timeout = config('amadeus.timeout', 60);
    }

    // ─── CREDENTIALS ────────────────────────────────────────────────
    protected function generateCredentials(): array
    {
        $nonce = random_bytes(16);
        $timestamp = gmdate("Y-m-d\TH:i:s\Z");
        $encodedNonce = base64_encode($nonce);
        $passDigest = base64_encode(sha1($nonce . $timestamp . sha1($this->password, true), true));
        $messageId = sprintf('urn:uuid:%s', bin2hex(random_bytes(16)));
        return compact('encodedNonce', 'passDigest', 'timestamp', 'messageId');
    }

    // ─── SOAP HEADERS ───────────────────────────────────────────────
    protected function buildSecurityHeader(string $encodedNonce, string $passDigest, string $timestamp): string
    {
        return <<<XML
    <wsse:Security>
      <wsse:UsernameToken wsu:Id="UsernameToken-1">
        <wsse:Username>{$this->username}</wsse:Username>
        <wsse:Nonce>{$encodedNonce}</wsse:Nonce>
        <wsse:Password Type="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-username-token-profile-1.0#PasswordDigest">{$passDigest}</wsse:Password>
        <wsu:Created>{$timestamp}</wsu:Created>
      </wsse:UsernameToken>
    </wsse:Security>
    <sec:AMA_SecurityHostedUser>
      <sec:UserID AgentDutyCode="{$this->dutyCode}" RequestorType="U" PseudoCityCode="{$this->office}" POS_Type="1"/>
    </sec:AMA_SecurityHostedUser>
XML;
    }

    protected function buildStatelessEnvelope(string $messageId, string $action, string $securityHeader, string $body): string
    {
        return <<<XML
<soapenv:Envelope
  xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/"
  xmlns:sec="http://xml.amadeus.com/2010/06/Security_v1"
  xmlns:wsse="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-secext-1.0.xsd"
  xmlns:wsu="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-utility-1.0.xsd"
  xmlns:wsa="http://www.w3.org/2005/08/addressing">
  <soapenv:Header>
    <wsa:MessageID>{$messageId}</wsa:MessageID>
    <add:Action xmlns:add="http://www.w3.org/2005/08/addressing">{$action}</add:Action>
    <wsa:To>{$this->endpoint}</wsa:To>
    {$securityHeader}
  </soapenv:Header>
  <soapenv:Body>{$body}</soapenv:Body>
</soapenv:Envelope>
XML;
    }

    protected function buildSessionStartEnvelope(string $messageId, string $action, string $securityHeader, string $body): string
    {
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
    <add:Action xmlns:add="http://www.w3.org/2005/08/addressing">{$action}</add:Action>
    <wsa:To>{$this->endpoint}</wsa:To>
    {$securityHeader}
    <awsse:Session TransactionStatusCode="Start"/>
  </soapenv:Header>
  <soapenv:Body>{$body}</soapenv:Body>
</soapenv:Envelope>
XML;
    }

    protected function buildSessionContinueEnvelope(string $messageId, string $action, array $session, string $body, string $txStatus = 'InSeries'): string
    {
        $sessionId = $session['sessionId'];
        $seqNum = $session['sequenceNumber'];
        $token = $session['securityToken'];
        return <<<XML
<soapenv:Envelope
  xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/"
  xmlns:wsa="http://www.w3.org/2005/08/addressing"
  xmlns:awsse="http://xml.amadeus.com/2010/06/Session_v3">
  <soapenv:Header>
    <wsa:MessageID>{$messageId}</wsa:MessageID>
    <add:Action xmlns:add="http://www.w3.org/2005/08/addressing">{$action}</add:Action>
    <wsa:To>{$this->endpoint}</wsa:To>
    <awsse:Session TransactionStatusCode="{$txStatus}">
      <awsse:SessionId>{$sessionId}</awsse:SessionId>
      <awsse:SequenceNumber>{$seqNum}</awsse:SequenceNumber>
      <awsse:SecurityToken>{$token}</awsse:SecurityToken>
    </awsse:Session>
  </soapenv:Header>
  <soapenv:Body>{$body}</soapenv:Body>
</soapenv:Envelope>
XML;
    }

    // ─── HTTP SEND ──────────────────────────────────────────────────
    protected function sendSoapRequest(string $soap, string $soapAction): string
    {
        $ch = curl_init($this->endpoint);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                "Content-Type: text/xml; charset=utf-8",
                "SOAPAction: {$soapAction}",
                "Content-Length: " . strlen($soap),
            ],
            CURLOPT_POSTFIELDS => $soap,
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
        ]);

        $response = curl_exec($ch);
        if (curl_errno($ch)) {
            $error = curl_error($ch);
            curl_close($ch);
            Log::channel('flight_booking')->error('SOAP request failed', ['action' => $soapAction, 'error' => $error]);
            throw new Exception("SOAP request failed: {$error}");
        }
        curl_close($ch);
        return $response;
    }

    // ─── SESSION EXTRACTION ─────────────────────────────────────────
    protected function cleanXml(string $response): string
    {
        $response = trim($response);
        // Remove UTF-8 BOM if present
        if (str_starts_with($response, "\xef\xbb\xbf")) {
            $response = substr($response, 3);
        }
        // Ensure it starts with <
        $pos = strpos($response, '<');
        if ($pos !== false && $pos > 0) {
            $response = substr($response, $pos);
        }
        // Remove null bytes
        $response = str_replace("\x00", "", $response);
        return $response;
    }

    protected function extractSession(string $response): array
    {
        $response = $this->cleanXml($response);

        libxml_use_internal_errors(true);
        $xml = simplexml_load_string($response);

        if (!$xml) {
            $errors = libxml_get_errors();
            libxml_clear_errors();
            $errStr = '';
            foreach ($errors as $e) {
                $errStr .= trim($e->message) . " (line {$e->line}); ";
            }

            // Regex Fallback for Session Extraction
            $sessionId = null;
            $sequenceNumber = 1;
            $securityToken = null;

            if (preg_match('/<awsse:SessionId>(.*?)<\/awsse:SessionId>/i', $response, $m)) {
                $sessionId = $m[1];
            }
            if (preg_match('/<awsse:SequenceNumber>(.*?)<\/awsse:SequenceNumber>/i', $response, $m)) {
                $sequenceNumber = (int) $m[1];
            }
            if (preg_match('/<awsse:SecurityToken>(.*?)<\/awsse:SecurityToken>/i', $response, $m)) {
                $securityToken = $m[1];
            }

            if ($sessionId) {
                Log::channel('flight_booking')->warning('XML parse failed but session extracted via regex', [
                    'sessionId' => $sessionId,
                    'sequence' => $sequenceNumber
                ]);
                return [
                    'sessionId' => $sessionId,
                    'sequenceNumber' => $sequenceNumber,
                    'securityToken' => $securityToken,
                ];
            }

            Log::channel('flight_booking')->error('Failed to parse SOAP response XML and regex fallback failed', [
                'errors' => $errStr,
                'response_preview' => substr($response, 0, 1000),
                'full_response' => $response
            ]);
            throw new Exception('Failed to parse SOAP response XML: ' . $errStr);
        }

        $xml->registerXPathNamespace('awsse', 'http://xml.amadeus.com/2010/06/Session_v3');
        $nodes = $xml->xpath('//awsse:Session');
        if (!$nodes || count($nodes) === 0) {
            Log::channel('flight_booking')->error('No session info in response', [
                'response' => $response
            ]);
            throw new Exception('No session info in response');
        }
        $s = $nodes[0];
        $s->registerXPathNamespace('awsse', 'http://xml.amadeus.com/2010/06/Session_v3');
        return [
            'sessionId' => (string) ($s->xpath('.//awsse:SessionId')[0] ?? ''),
            'sequenceNumber' => (int) ($s->xpath('.//awsse:SequenceNumber')[0] ?? 0),
            'securityToken' => (string) ($s->xpath('.//awsse:SecurityToken')[0] ?? ''),
        ];
    }

    protected function bumpSequence(array $session): array
    {
        $session['sequenceNumber']++;
        return $session;
    }

    // ─── XML→JSON ───────────────────────────────────────────────────
    public function xmlToJson(string $xmlString): array
    {
        $xmlString = $this->cleanXml($xmlString);
        $clean = preg_replace('/(<\/?)(\w+):([^>]*>)/', '$1$2_$3', $xmlString);
        $xml = @simplexml_load_string($clean, 'SimpleXMLElement', LIBXML_NOCDATA);
        if (!$xml) {
            // Regex Fallback if clean XML also fails
            return ['error' => 'Failed to parse XML'];
        }
        $body = $xml->xpath('//soapenv_Body');
        if (!empty($body)) {
            return json_decode(json_encode($body[0]), true);
        }
        return json_decode(json_encode($xml), true);
    }

    protected function throwIfSoapFault(string $response, string $step): void
    {
        // Check for both types of fault signatures
        if (
            stripos($response, '<faultcode>') !== false ||
            stripos($response, '<soap:Fault') !== false ||
            stripos($response, '<soapenv:Fault') !== false
        ) {

            preg_match('/<faultstring>(.*?)<\/faultstring>/is', $response, $m);
            $msg = $m[1] ?? 'Unknown SOAP fault';

            Log::channel('flight_booking')->error("SOAP fault in {$step}", [
                'step' => $step,
                'fault' => $msg,
                'response' => $response
            ]);

            throw new Exception("{$step} SOAP fault: {$msg}");
        }
    }

    // ─── CABIN MAPPING ──────────────────────────────────────────────
    protected function mapRbdToCabin(string $rbd): string
    {
        $rbd = strtoupper($rbd);
        $valid = ['Y', 'W', 'C', 'F', 'M'];
        if (in_array($rbd, $valid))
            return $rbd;
        $eco = ['B', 'H', 'K', 'L', 'M', 'N', 'Q', 'S', 'V', 'G', 'U', 'X'];
        $prem = ['E', 'O', 'T', 'R'];
        $biz = ['J', 'D', 'I', 'Z'];
        $first = ['A', 'P'];
        if (in_array($rbd, $eco))
            return 'Y';
        if (in_array($rbd, $prem))
            return 'W';
        if (in_array($rbd, $biz))
            return 'C';
        if (in_array($rbd, $first))
            return 'F';
        return 'Y';
    }

    // ═══════════════════════════════════════════════════════════════
    // 1. SEARCH FLIGHTS
    // ═══════════════════════════════════════════════════════════════
    public function searchFlights(array $params): array
    {
        try {
            $creds = $this->generateCredentials();
            $body = $this->buildSearchBody($params);
            $secHeader = $this->buildSecurityHeader($creds['encodedNonce'], $creds['passDigest'], $creds['timestamp']);
            $soap = $this->buildStatelessEnvelope($creds['messageId'], 'http://webservices.amadeus.com/FMPTBQ_24_1_1A', $secHeader, $body);
            $response = $this->sendSoapRequest($soap, 'http://webservices.amadeus.com/FMPTBQ_24_1_1A');
            $this->throwIfSoapFault($response, 'Search');
            return $this->xmlToJson($response);
        } catch (\Throwable $e) {
            Log::channel('flight_booking')->error('searchFlights failed', ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    protected function buildSearchBody(array $params): string
    {
        $departure = $params['departure'] ?? 'CMB';
        $arrival = $params['arrival'] ?? 'DXB';
        $date = $params['date'] ?? date('dmy');
        $passengers = $params['passengers'] ?? ['ADT' => 1];
        $classType = $params['class_type'] ?? null;
        $returnDate = $params['return_date'] ?? null;
        $multiway = $params['ismultiway'] ?? null;

        // Passenger references
        $paxRefs = '';
        $ref = 1;
        $total = 0;
        foreach ($passengers as $ptc => $count) {
            for ($i = 0; $i < $count; $i++) {
                $paxRefs .= "<paxReference><ptc>{$ptc}</ptc><traveller><ref>{$ref}</ref></traveller></paxReference>";
                $ref++;
                $total++;
            }
        }

        // Cabin class
        $classBlock = '';
        if (!empty($classType)) {
            $cabin = $this->mapRbdToCabin($classType);
            $classBlock = "<travelFlightInfo><cabinId><cabinQualifier>MD</cabinQualifier><cabin>{$cabin}</cabin></cabinId></travelFlightInfo>";
        }

        $itineraries = '';
        if (!empty($multiway) && is_array($multiway)) {
            $segRef = 1;
            foreach ($multiway as $seg) {
                $d = $seg['departure'] ?? '';
                $a = $seg['arrival'] ?? '';
                $dt = $seg['date'] ?? '';
                $itineraries .= "<itinerary><requestedSegmentRef><segRef>{$segRef}</segRef></requestedSegmentRef><departureLocalization><departurePoint><locationId>{$d}</locationId></departurePoint></departureLocalization><arrivalLocalization><arrivalPointDetails><locationId>{$a}</locationId></arrivalPointDetails></arrivalLocalization><timeDetails><firstDateTimeDetail><date>{$dt}</date></firstDateTimeDetail></timeDetails></itinerary>";
                $segRef++;
            }
        } else {
            $itineraries = "<itinerary><requestedSegmentRef><segRef>1</segRef></requestedSegmentRef><departureLocalization><departurePoint><locationId>{$departure}</locationId></departurePoint></departureLocalization><arrivalLocalization><arrivalPointDetails><locationId>{$arrival}</locationId></arrivalPointDetails></arrivalLocalization><timeDetails><firstDateTimeDetail><date>{$date}</date></firstDateTimeDetail></timeDetails></itinerary>";
            if (!empty($returnDate)) {
                $itineraries .= "<itinerary><requestedSegmentRef><segRef>2</segRef></requestedSegmentRef><departureLocalization><departurePoint><locationId>{$arrival}</locationId></departurePoint></departureLocalization><arrivalLocalization><arrivalPointDetails><locationId>{$departure}</locationId></arrivalPointDetails></arrivalLocalization><timeDetails><firstDateTimeDetail><date>{$returnDate}</date></firstDateTimeDetail></timeDetails></itinerary>";
            }
        }

        return <<<XML
<Fare_MasterPricerTravelBoardSearch>
  <numberOfUnit>
    <unitNumberDetail><numberOfUnits>50</numberOfUnits><typeOfUnit>RC</typeOfUnit></unitNumberDetail>
    <unitNumberDetail><numberOfUnits>{$total}</numberOfUnits><typeOfUnit>PX</typeOfUnit></unitNumberDetail>
  </numberOfUnit>
  {$paxRefs}
  {$classBlock}
  {$itineraries}
</Fare_MasterPricerTravelBoardSearch>
XML;
    }

    // ═══════════════════════════════════════════════════════════════
    // 2. PRICING RULES (Fare_InformativePricingWithoutPNR + Fare_CheckRules)
    // ═══════════════════════════════════════════════════════════════
    public function getPricingRules(array $params): array
    {
        try {
            $creds = $this->generateCredentials();
            $secHeader = $this->buildSecurityHeader($creds['encodedNonce'], $creds['passDigest'], $creds['timestamp']);

            // Step 1: Fare_InformativePricingWithoutPNR (starts session)
            $pricingBody = $this->buildInformativePricingBody($params);
            $soap1 = $this->buildSessionStartEnvelope($creds['messageId'], 'http://webservices.amadeus.com/TIPNRQ_23_1_1A', $secHeader, $pricingBody);
            $resp1 = $this->sendSoapRequest($soap1, 'http://webservices.amadeus.com/TIPNRQ_23_1_1A');
            $this->throwIfSoapFault($resp1, 'InformativePricing');
            $session = $this->extractSession($resp1);

            // Step 2: Fare_CheckRules (continues session)
            $session = $this->bumpSequence($session);
            $rulesBody = $this->buildCheckRulesBody($params);
            $soap2 = $this->buildSessionContinueEnvelope($creds['messageId'], 'http://webservices.amadeus.com/FARQNQ_07_1_1A', $session, $rulesBody);
            $resp2 = $this->sendSoapRequest($soap2, 'http://webservices.amadeus.com/FARQNQ_07_1_1A');

            return [
                'success' => true,
                'pricing' => $this->xmlToJson($resp1),
                'fareRules' => $this->xmlToJson($resp2),
                'session' => $session,
            ];
        } catch (\Throwable $e) {
            Log::channel('flight_booking')->error('getPricingRules failed', ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    protected function buildInformativePricingBody(array $params): string
    {
        $segments = $params['segments'] ?? []; // array of segment data
        $passengers = $params['passengers'] ?? ['ADT' => 1];

        $paxGroupsXml = '';
        $ref = 1;
        foreach ($passengers as $ptc => $count) {
            $count = (int) $count;
            if ($count <= 0)
                continue;
            $travellers = '';
            for ($i = 0; $i < $count; $i++) {
                $travellers .= "<ns1:travellerDetails><ns1:measurementValue>{$ref}</ns1:measurementValue></ns1:travellerDetails>";
                $ref++;
            }
            $paxGroupsXml .= "<ns1:passengersGroup><ns1:segmentRepetitionControl><ns1:segmentControlDetails><ns1:quantity>{$count}</ns1:quantity><ns1:numberOfUnits>{$count}</ns1:numberOfUnits></ns1:segmentControlDetails></ns1:segmentRepetitionControl><ns1:travellersID>{$travellers}</ns1:travellersID><ns1:discountPtc><ns1:valueQualifier>{$ptc}</ns1:valueQualifier></ns1:discountPtc></ns1:passengersGroup>";
        }

        $segmentsXml = '';
        $itemNum = 1;
        foreach ($segments as $seg) {
            $origin = $seg['origin'] ?? '';
            $dest = $seg['destination'] ?? '';
            $depDate = $seg['departureDate'] ?? '';
            $depTime = $seg['departureTime'] ?? '';
            $arrDate = $seg['arrivalDate'] ?? $depDate;
            $arrTime = $seg['arrivalTime'] ?? '';
            $carrier = $seg['marketingCompany'] ?? '';
            $flNum = $seg['flightNumber'] ?? '';
            $bkClass = $seg['bookingClass'] ?? 'Y';

            $segmentsXml .= "<ns1:segmentGroup><ns1:segmentInformation><ns1:flightDate><ns1:departureDate>{$depDate}</ns1:departureDate><ns1:departureTime>{$depTime}</ns1:departureTime><ns1:arrivalDate>{$arrDate}</ns1:arrivalDate><ns1:arrivalTime>{$arrTime}</ns1:arrivalTime></ns1:flightDate><ns1:boardPointDetails><ns1:trueLocationId>{$origin}</ns1:trueLocationId></ns1:boardPointDetails><ns1:offpointDetails><ns1:trueLocationId>{$dest}</ns1:trueLocationId></ns1:offpointDetails><ns1:companyDetails><ns1:marketingCompany>{$carrier}</ns1:marketingCompany></ns1:companyDetails><ns1:flightIdentification><ns1:flightNumber>{$flNum}</ns1:flightNumber><ns1:bookingClass>{$bkClass}</ns1:bookingClass></ns1:flightIdentification><ns1:flightTypeDetails><ns1:flightIndicator>1</ns1:flightIndicator></ns1:flightTypeDetails><ns1:itemNumber>{$itemNum}</ns1:itemNumber></ns1:segmentInformation></ns1:segmentGroup>";
            $itemNum++;
        }

        return <<<XML
<ns1:Fare_InformativePricingWithoutPNR xmlns:ns1="http://xml.amadeus.com/TIPNRQ_23_1_1A">
  {$paxGroupsXml}
  {$segmentsXml}
  <ns1:pricingOptionGroup><ns1:pricingOptionKey><ns1:pricingOptionKey>RP</ns1:pricingOptionKey></ns1:pricingOptionKey></ns1:pricingOptionGroup>
  <ns1:pricingOptionGroup><ns1:pricingOptionKey><ns1:pricingOptionKey>RU</ns1:pricingOptionKey></ns1:pricingOptionKey></ns1:pricingOptionGroup>
</ns1:Fare_InformativePricingWithoutPNR>
XML;
    }

    protected function buildCheckRulesBody(array $params): string
    {
        $sections = $params['ruleSections'] ?? [7, 8, 14, 15, 16];
        $sxml = '';
        foreach ($sections as $s) {
            $sxml .= "<ns1:ruleSectionId>{$s}</ns1:ruleSectionId>";
        }
        return <<<XML
<ns1:Fare_CheckRules xmlns:ns1="http://xml.amadeus.com/FARQNQ_07_1_1A">
  <ns1:msgType><ns1:messageFunctionDetails><ns1:messageFunction>712</ns1:messageFunction></ns1:messageFunctionDetails></ns1:msgType>
  <ns1:itemNumber><ns1:itemNumberDetails><ns1:number>1</ns1:number></ns1:itemNumberDetails><ns1:itemNumberDetails><ns1:number>1</ns1:number><ns1:type>FC</ns1:type></ns1:itemNumberDetails></ns1:itemNumber>
  <ns1:fareRule><ns1:tarifFareRule>{$sxml}</ns1:tarifFareRule></ns1:fareRule>
</ns1:Fare_CheckRules>
XML;
    }

    // ═══════════════════════════════════════════════════════════════
    // 3. MINI RULES
    // ═══════════════════════════════════════════════════════════════
    public function getMiniRules(array $params): array
    {
        try {
            $creds = $this->generateCredentials();
            $secHeader = $this->buildSecurityHeader($creds['encodedNonce'], $creds['passDigest'], $creds['timestamp']);

            // Start session with pricing first if no session provided
            if (!empty($params['session'])) {
                $session = $params['session'];
            } else {
                $pricingBody = $this->buildInformativePricingBody($params);
                $soap1 = $this->buildSessionStartEnvelope($creds['messageId'], 'http://webservices.amadeus.com/TIPNRQ_23_1_1A', $secHeader, $pricingBody);
                $resp1 = $this->sendSoapRequest($soap1, 'http://webservices.amadeus.com/TIPNRQ_23_1_1A');
                $this->throwIfSoapFault($resp1, 'MiniRules-Pricing');
                $session = $this->extractSession($resp1);
            }

            $session = $this->bumpSequence($session);
            $body = '<MiniRule_GetFromRec xmlns="http://xml.amadeus.com/TMRECQ_23_1_1A"><groupRecords><recordID><referenceType>TST</referenceType><uniqueReference>1</uniqueReference></recordID></groupRecords></MiniRule_GetFromRec>';
            $soap = $this->buildSessionContinueEnvelope($creds['messageId'], 'http://webservices.amadeus.com/TMRECQ_23_1_1A', $session, $body);
            $resp = $this->sendSoapRequest($soap, 'http://webservices.amadeus.com/TMRECQ_23_1_1A');
            return ['success' => true, 'miniRules' => $this->xmlToJson($resp)];
        } catch (\Throwable $e) {
            Log::channel('flight_booking')->error('getMiniRules failed', ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    // ═══════════════════════════════════════════════════════════════
    // 4. CREATE PNR (Air_Sell → PNR_AddMulti → TST → EOT)
    // ═══════════════════════════════════════════════════════════════
    public function createPNR(array $params): array
    {
        try {
            $creds = $this->generateCredentials();
            $secHeader = $this->buildSecurityHeader($creds['encodedNonce'], $creds['passDigest'], $creds['timestamp']);

            // Step 1: Air_SellFromRecommendation
            $sellBody = $this->buildAirSellBody($params);
            $soap1 = $this->buildSessionStartEnvelope($creds['messageId'], 'http://webservices.amadeus.com/ITAREQ_05_2_IA', $secHeader, $sellBody);
            $resp1 = $this->sendSoapRequest($soap1, 'http://webservices.amadeus.com/ITAREQ_05_2_IA');
            $this->throwIfSoapFault($resp1, 'AirSell');
            $session = $this->extractSession($resp1);

            // Step 2: PNR_AddMultiElements (Add names and contact)
            $session = $this->bumpSequence($session);
            $pnrBody = $this->buildPnrAddMultiBody($params);
            $soap2 = $this->buildSessionContinueEnvelope($creds['messageId'], 'http://webservices.amadeus.com/PNRADD_21_1_1A', $session, $pnrBody);
            $resp2 = $this->sendSoapRequest($soap2, 'http://webservices.amadeus.com/PNRADD_21_1_1A');
            $this->throwIfSoapFault($resp2, 'PNR_Add');
            $session = $this->extractSession($resp2);

            // Step 3: Fare_PricePNRWithBookingClass (Create pricing)
            $session = $this->bumpSequence($session);
            $pricingBody = '<ns1:Fare_PricePNRWithBookingClass xmlns:ns1="http://xml.amadeus.com/TPCBRQ_23_1_1A"><ns1:pricingOptionGroup><ns1:pricingOptionKey><ns1:pricingOptionKey>RP</ns1:pricingOptionKey></ns1:pricingOptionKey></ns1:pricingOptionGroup><ns1:pricingOptionGroup><ns1:pricingOptionKey><ns1:pricingOptionKey>RU</ns1:pricingOptionKey></ns1:pricingOptionKey></ns1:pricingOptionGroup></ns1:Fare_PricePNRWithBookingClass>';
            $soap3 = $this->buildSessionContinueEnvelope($creds['messageId'], 'http://webservices.amadeus.com/TPCBRQ_23_1_1A', $session, $pricingBody);
            $resp3 = $this->sendSoapRequest($soap3, 'http://webservices.amadeus.com/TPCBRQ_23_1_1A');
            $this->throwIfSoapFault($resp3, 'Fare_Price');
            $session = $this->extractSession($resp3);

            // Step 4: Ticket_CreateTSTFromPricing (Create TST)
            $session = $this->bumpSequence($session);
            $tstBody = '<ns1:Ticket_CreateTSTFromPricing xmlns:ns1="http://xml.amadeus.com/TAUTCQ_04_1_1A"><ns1:psaList><ns1:itemReference><ns1:referenceType>TST</ns1:referenceType><ns1:uniqueReference>1</ns1:uniqueReference></ns1:itemReference></ns1:psaList></ns1:Ticket_CreateTSTFromPricing>';
            $soap4 = $this->buildSessionContinueEnvelope($creds['messageId'], 'http://webservices.amadeus.com/TAUTCQ_04_1_1A', $session, $tstBody);
            $resp4 = $this->sendSoapRequest($soap4, 'http://webservices.amadeus.com/TAUTCQ_04_1_1A');
            $this->throwIfSoapFault($resp4, 'TST_Create');
            $session = $this->extractSession($resp4);

            // Step 5: PNR_AddMultiElements with optionCode 11 (End of Transaction / Save)
            $session = $this->bumpSequence($session);
            $eotBody = '<ns1:PNR_AddMultiElements xmlns:ns1="http://xml.amadeus.com/PNRADD_21_1_1A"><ns1:pnrActions><ns1:optionCode>11</ns1:optionCode></ns1:pnrActions></ns1:PNR_AddMultiElements>';
            $soap5 = $this->buildSessionContinueEnvelope($creds['messageId'], 'http://webservices.amadeus.com/PNRADD_21_1_1A', $session, $eotBody, 'End');
            $resp5 = $this->sendSoapRequest($soap5, 'http://webservices.amadeus.com/PNRADD_21_1_1A');
            $this->throwIfSoapFault($resp5, 'PNR_Save');

            return $this->xmlToJson($resp5);
        } catch (\Throwable $e) {
            Log::channel('flight_booking')->error('createPNR failed', ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    protected function buildAirSellBody(array $params): string
    {
        $segments = $params['segments'] ?? [];
        $passengers = $params['passengers'] ?? [];
        $paxCount = count($passengers) > 0 ? count($passengers) : 1;

        $itineraryXml = '';
        foreach ($segments as $seg) {
            $origin = $seg['origin'] ?? '';
            $dest = $seg['destination'] ?? '';
            $depDate = $seg['departureDate'] ?? '';
            $depTime = $seg['departureTime'] ?? '';
            $arrDate = $seg['arrivalDate'] ?? $depDate;
            $arrTime = $seg['arrivalTime'] ?? '';
            $carrier = $seg['marketingCompany'] ?? '';
            $flNum = $seg['flightNumber'] ?? '';
            $bkClass = $seg['bookingClass'] ?? 'Y';

            $itineraryXml .= <<<XML
<ns1:itineraryDetails>
  <ns1:originDestinationDetails>
    <ns1:origin>{$origin}</ns1:origin>
    <ns1:destination>{$dest}</ns1:destination>
  </ns1:originDestinationDetails>
  <ns1:message>
    <ns1:messageFunctionDetails>
      <ns1:messageFunction>183</ns1:messageFunction>
    </ns1:messageFunctionDetails>
  </ns1:message>
  <ns1:segmentInformation>
    <ns1:travelProductInformation>
      <ns1:flightDate><ns1:departureDate>{$depDate}</ns1:departureDate><ns1:departureTime>{$depTime}</ns1:departureTime><ns1:arrivalDate>{$arrDate}</ns1:arrivalDate><ns1:arrivalTime>{$arrTime}</ns1:arrivalTime></ns1:flightDate>
      <ns1:boardPointDetails><ns1:trueLocationId>{$origin}</ns1:trueLocationId></ns1:boardPointDetails>
      <ns1:offpointDetails><ns1:trueLocationId>{$dest}</ns1:trueLocationId></ns1:offpointDetails>
      <ns1:companyDetails><ns1:marketingCompany>{$carrier}</ns1:marketingCompany></ns1:companyDetails>
      <ns1:flightIdentification><ns1:flightNumber>{$flNum}</ns1:flightNumber><ns1:bookingClass>{$bkClass}</ns1:bookingClass></ns1:flightIdentification>
    </ns1:travelProductInformation>
    <ns1:relatedproductInformation><ns1:quantity>{$paxCount}</ns1:quantity><ns1:statusCode>NN</ns1:statusCode></ns1:relatedproductInformation>
  </ns1:segmentInformation>
</ns1:itineraryDetails>
XML;
        }

        return <<<XML
<ns1:Air_SellFromRecommendation xmlns:ns1="http://xml.amadeus.com/ITAREQ_05_2_IA">
  <ns1:messageActionDetails><ns1:messageFunctionDetails><ns1:messageFunction>183</ns1:messageFunction><ns1:additionalMessageFunction>M1</ns1:additionalMessageFunction></ns1:messageFunctionDetails></ns1:messageActionDetails>
  {$itineraryXml}
</ns1:Air_SellFromRecommendation>
XML;
    }

    protected function buildPnrAddMultiBody(array $params): string
    {
        $passengers = $params['passengers'] ?? [];
        $contactEmail = $params['email'] ?? '';
        $contactPhone = $params['phone'] ?? '';

        // Travellers
        $travXml = '';
        $paxNum = 1;
        $segCount = count($params['segments'] ?? []);
        $segRefs = '';
        for ($i = 1; $i <= $segCount; $i++) {
            $segRefs .= "<ns1:references><ns1:qualifier>ST</ns1:qualifier><ns1:number>{$i}</ns1:number></ns1:references>";
        }

        foreach ($passengers as $pax) {
            $type = strtoupper($pax['type'] ?? 'ADT');
            $lastName = strtoupper($pax['last_name'] ?? '');
            $firstName = strtoupper($pax['first_name'] ?? '');
            $nameType = $type === 'INF' ? 'IN' : '';
            $nameTypeAttr = $nameType ? " nameType=\"{$nameType}\"" : '';

            $travXml .= <<<XML
<ns1:travellerInfo>
  <ns1:elementManagementPassenger><ns1:reference><ns1:qualifier>PR</ns1:qualifier><ns1:number>{$paxNum}</ns1:number></ns1:reference><ns1:segmentName>NM</ns1:segmentName></ns1:elementManagementPassenger>
  <ns1:passengerData>
    <ns1:travellerInformation>
      <ns1:traveller{$nameTypeAttr}><ns1:surname>{$lastName}</ns1:surname><ns1:quantity>1</ns1:quantity></ns1:traveller>
      <ns1:passenger><ns1:firstName>{$firstName}</ns1:firstName><ns1:type>{$type}</ns1:type></ns1:passenger>
    </ns1:travellerInformation>
  </ns1:passengerData>
</ns1:travellerInfo>
XML;
            $paxNum++;
        }

        // Contact elements
        $dataElements = "<ns1:dataElementsMaster><ns1:marker1/>";

        // Phone
        if ($contactPhone) {
            $dataElements .= <<<XML
<ns1:dataElementsIndiv>
  <ns1:elementManagementData><ns1:segmentName>AP</ns1:segmentName></ns1:elementManagementData>
  <ns1:freetextData><ns1:freetextDetail><ns1:subjectQualifier>3</ns1:subjectQualifier><ns1:type>5</ns1:type></ns1:freetextDetail><ns1:longFreetext>{$contactPhone}</ns1:longFreetext></ns1:freetextData>
</ns1:dataElementsIndiv>
XML;
        }

        // Email
        if ($contactEmail) {
            $dataElements .= <<<XML
<ns1:dataElementsIndiv>
  <ns1:elementManagementData><ns1:segmentName>AP</ns1:segmentName></ns1:elementManagementData>
  <ns1:freetextData><ns1:freetextDetail><ns1:subjectQualifier>3</ns1:subjectQualifier><ns1:type>P02</ns1:type></ns1:freetextDetail><ns1:longFreetext>{$contactEmail}</ns1:longFreetext></ns1:freetextData>
</ns1:dataElementsIndiv>
XML;
        }

        // Ticketing arrangement (TK)
        $dataElements .= <<<XML
<ns1:dataElementsIndiv>
  <ns1:elementManagementData><ns1:segmentName>TK</ns1:segmentName></ns1:elementManagementData>
  <ns1:ticketElement><ns1:ticket><ns1:indicator>TL</ns1:indicator></ns1:ticket></ns1:ticketElement>
</ns1:dataElementsIndiv>
XML;

        // DOCS SSR for each passenger
        $paxNum = 1;
        foreach ($passengers as $pax) {
            $type = strtoupper($pax['type'] ?? 'ADT');
            $lastName = strtoupper($pax['last_name'] ?? '');
            $firstName = strtoupper($pax['first_name'] ?? '');
            $gender = strtoupper(substr($pax['gender'] ?? 'M', 0, 1));
            $dob = $pax['date_of_birth'] ?? '';
            $passport = $pax['passport_number'] ?? '';
            $passportExpiry = $pax['passport_expiry'] ?? '';
            $passportCountry = strtoupper($pax['passport_country'] ?? '');
            $nationality = strtoupper($pax['nationality'] ?? $passportCountry);

            $genderCode = ($gender === 'F') ? 'F' : 'M';
            $infantInd = ($type === 'INF') ? 'Y' : '';

            $docsText = "P-{$passportCountry}-{$passport}-{$nationality}-{$dob}-{$genderCode}-{$passportExpiry}-{$lastName}-{$firstName}";
            if ($infantInd) {
                $docsText .= "-I";
            }

            $dataElements .= <<<XML
<ns1:dataElementsIndiv>
  <ns1:elementManagementData><ns1:segmentName>SSR</ns1:segmentName></ns1:elementManagementData>
  <ns1:serviceRequest><ns1:ssr><ns1:type>DOCS</ns1:type><ns1:status>HK</ns1:status><ns1:quantity>1</ns1:quantity><ns1:freetext>{$docsText}</ns1:freetext></ns1:ssr></ns1:serviceRequest>
  <ns1:referenceForDataElement><ns1:reference><ns1:qualifier>PR</ns1:qualifier><ns1:number>{$paxNum}</ns1:number></ns1:reference>{$segRefs}</ns1:referenceForDataElement>
</ns1:dataElementsIndiv>
XML;
            $paxNum++;
        }

        // Received From
        $dataElements .= <<<XML
<ns1:dataElementsIndiv>
  <ns1:elementManagementData><ns1:segmentName>RF</ns1:segmentName></ns1:elementManagementData>
  <ns1:freetextData><ns1:freetextDetail><ns1:subjectQualifier>3</ns1:subjectQualifier><ns1:type>P22</ns1:type></ns1:freetextDetail><ns1:longFreetext>TRAVELDATA</ns1:longFreetext></ns1:freetextData>
</ns1:dataElementsIndiv>
XML;

        $dataElements .= "</ns1:dataElementsMaster>";

        return <<<XML
<ns1:PNR_AddMultiElements xmlns:ns1="http://xml.amadeus.com/PNRADD_21_1_1A">
  <ns1:pnrActions><ns1:optionCode>0</ns1:optionCode></ns1:pnrActions>
  {$travXml}
  {$dataElements}
</ns1:PNR_AddMultiElements>
XML;
    }

    // ═══════════════════════════════════════════════════════════════
    // 5. RETRIEVE PNR
    // ═══════════════════════════════════════════════════════════════
    public function retrievePNR(array $params): array
    {
        try {
            $creds = $this->generateCredentials();
            $secHeader = $this->buildSecurityHeader($creds['encodedNonce'], $creds['passDigest'], $creds['timestamp']);
            $pnr = $params['pnr_locator'] ?? '';
            $body = "<PNR_Retrieve xmlns=\"http://xml.amadeus.com/PNRRET_21_1_1A\"><retrievalFacts><retrieve><type>2</type></retrieve><reservationOrProfileIdentifier><reservation><controlNumber>{$pnr}</controlNumber></reservation></reservationOrProfileIdentifier></retrievalFacts></PNR_Retrieve>";
            $soap = $this->buildStatelessEnvelope($creds['messageId'], 'http://webservices.amadeus.com/PNRRET_21_1_1A', $secHeader, $body);
            $resp = $this->sendSoapRequest($soap, 'http://webservices.amadeus.com/PNRRET_21_1_1A');
            $this->throwIfSoapFault($resp, 'PNR_Retrieve');
            return ['success' => true, 'data' => $this->xmlToJson($resp)];
        } catch (\Throwable $e) {
            Log::channel('flight_booking')->error('retrievePNR failed', ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    // ═══════════════════════════════════════════════════════════════
    // 6. FARE PRICE PNR
    // ═══════════════════════════════════════════════════════════════
    public function farePricePNR(array $params): array
    {
        try {
            $creds = $this->generateCredentials();
            $secHeader = $this->buildSecurityHeader($creds['encodedNonce'], $creds['passDigest'], $creds['timestamp']);
            $pnr = $params['pnr_locator'] ?? '';

            // Step 1: Retrieve PNR (starts session)
            $body1 = "<PNR_Retrieve xmlns=\"http://xml.amadeus.com/PNRRET_21_1_1A\"><retrievalFacts><retrieve><type>2</type></retrieve><reservationOrProfileIdentifier><reservation><controlNumber>{$pnr}</controlNumber></reservation></reservationOrProfileIdentifier></retrievalFacts></PNR_Retrieve>";
            $soap1 = $this->buildSessionStartEnvelope($creds['messageId'], 'http://webservices.amadeus.com/PNRRET_21_1_1A', $secHeader, $body1);
            $resp1 = $this->sendSoapRequest($soap1, 'http://webservices.amadeus.com/PNRRET_21_1_1A');
            $session = $this->extractSession($resp1);

            // Step 2: Fare_PricePNRWithBookingClass
            $session = $this->bumpSequence($session);
            $body2 = '<Fare_PricePNRWithBookingClass xmlns="http://xml.amadeus.com/TPCBRQ_23_1_1A"><pricingOptionGroup><pricingOptionKey><pricingOptionKey>RP</pricingOptionKey></pricingOptionKey></pricingOptionGroup><pricingOptionGroup><pricingOptionKey><pricingOptionKey>RU</pricingOptionKey></pricingOptionKey></pricingOptionGroup></Fare_PricePNRWithBookingClass>';
            $soap2 = $this->buildSessionContinueEnvelope($creds['messageId'], 'http://webservices.amadeus.com/TPCBRQ_23_1_1A', $session, $body2);
            $resp2 = $this->sendSoapRequest($soap2, 'http://webservices.amadeus.com/TPCBRQ_23_1_1A');

            return ['success' => true, 'pricing' => $this->xmlToJson($resp2), 'session' => $this->extractSession($resp2)];
        } catch (\Throwable $e) {
            Log::channel('flight_booking')->error('farePricePNR failed', ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    // ═══════════════════════════════════════════════════════════════
    // 7. ISSUE TICKET
    // ═══════════════════════════════════════════════════════════════
    public function issueTicket(array $params): array
    {
        try {
            $creds = $this->generateCredentials();
            $secHeader = $this->buildSecurityHeader($creds['encodedNonce'], $creds['passDigest'], $creds['timestamp']);
            $pnr = $params['pnr_locator'] ?? '';

            // Step 1: Retrieve PNR
            $body1 = "<PNR_Retrieve xmlns=\"http://xml.amadeus.com/PNRRET_21_1_1A\"><retrievalFacts><retrieve><type>2</type></retrieve><reservationOrProfileIdentifier><reservation><controlNumber>{$pnr}</controlNumber></reservation></reservationOrProfileIdentifier></retrievalFacts></PNR_Retrieve>";
            $soap1 = $this->buildSessionStartEnvelope($creds['messageId'], 'http://webservices.amadeus.com/PNRRET_21_1_1A', $secHeader, $body1);
            $resp1 = $this->sendSoapRequest($soap1, 'http://webservices.amadeus.com/PNRRET_21_1_1A');
            $this->throwIfSoapFault($resp1, 'IssueTicket-Retrieve');
            $session = $this->extractSession($resp1);

            // Step 2: DocIssuance_IssueTicket
            $session = $this->bumpSequence($session);
            $body2 = '<DocIssuance_IssueTicket xmlns="http://xml.amadeus.com/TATREQ_15_2_1A"><optionGroup><switches><statusDetails><indicator>ET</indicator></statusDetails></switches></optionGroup></DocIssuance_IssueTicket>';
            $soap2 = $this->buildSessionContinueEnvelope($creds['messageId'], 'http://webservices.amadeus.com/TATREQ_15_2_1A', $session, $body2, 'End');
            $resp2 = $this->sendSoapRequest($soap2, 'http://webservices.amadeus.com/TATREQ_15_2_1A');

            return ['success' => true, 'data' => $this->xmlToJson($resp2)];
        } catch (\Throwable $e) {
            Log::channel('flight_booking')->error('issueTicket failed', ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    // ═══════════════════════════════════════════════════════════════
    // 8. CANCEL PNR
    // ═══════════════════════════════════════════════════════════════
    public function cancelPNR(array $params): array
    {
        try {
            $creds = $this->generateCredentials();
            $secHeader = $this->buildSecurityHeader($creds['encodedNonce'], $creds['passDigest'], $creds['timestamp']);
            $pnr = $params['pnr_locator'] ?? '';

            // Step 1: PNR_Cancel
            $body1 = "<PNR_Cancel xmlns=\"http://xml.amadeus.com/PNRXCL_21_1_1A\"><reservationInfo><reservation><controlNumber>{$pnr}</controlNumber></reservation></reservationInfo><cancelElements><entryType>I</entryType></cancelElements></PNR_Cancel>";
            $soap1 = $this->buildSessionStartEnvelope($creds['messageId'], 'http://webservices.amadeus.com/PNRXCL_21_1_1A', $secHeader, $body1);
            $resp1 = $this->sendSoapRequest($soap1, 'http://webservices.amadeus.com/PNRXCL_21_1_1A');
            $this->throwIfSoapFault($resp1, 'PNR_Cancel');
            $session = $this->extractSession($resp1);

            // Step 2: EOT (PNR_AddMultiElements with optionCode=11)
            $session = $this->bumpSequence($session);
            $body2 = '<PNR_AddMultiElements xmlns="http://xml.amadeus.com/PNRADD_21_1_1A"><pnrActions><optionCode>11</optionCode></pnrActions></PNR_AddMultiElements>';
            $soap2 = $this->buildSessionContinueEnvelope($creds['messageId'], 'http://webservices.amadeus.com/PNRADD_21_1_1A', $session, $body2, 'End');
            $resp2 = $this->sendSoapRequest($soap2, 'http://webservices.amadeus.com/PNRADD_21_1_1A');

            return ['success' => true, 'data' => $this->xmlToJson($resp2)];
        } catch (\Throwable $e) {
            Log::channel('flight_booking')->error('cancelPNR failed', ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    // ─── TST FROM PRICING ───────────────────────────────────────────
    public function createTSTFromPricing(array $session, string $messageId): array
    {
        $session = $this->bumpSequence($session);
        $body = '<Ticket_CreateTSTFromPricing xmlns="http://xml.amadeus.com/TAUTCQ_04_1_1A"><psaList><itemReference><referenceType>TST</referenceType><uniqueReference>1</uniqueReference></itemReference></psaList></Ticket_CreateTSTFromPricing>';
        $soap = $this->buildSessionContinueEnvelope($messageId, 'http://webservices.amadeus.com/TAUTCQ_04_1_1A', $session, $body);
        $resp = $this->sendSoapRequest($soap, 'http://webservices.amadeus.com/TAUTCQ_04_1_1A');
        return ['response' => $this->xmlToJson($resp), 'session' => $this->extractSession($resp)];
    }

    // ─── COMMIT PNR (EOT) ───────────────────────────────────────────
    public function commitPNR(array $session, string $messageId): array
    {
        $session = $this->bumpSequence($session);
        $body = '<PNR_AddMultiElements xmlns="http://xml.amadeus.com/PNRADD_21_1_1A"><pnrActions><optionCode>11</optionCode></pnrActions></PNR_AddMultiElements>';
        $soap = $this->buildSessionContinueEnvelope($messageId, 'http://webservices.amadeus.com/PNRADD_21_1_1A', $session, $body, 'End');
        $resp = $this->sendSoapRequest($soap, 'http://webservices.amadeus.com/PNRADD_21_1_1A');
        return $this->xmlToJson($resp);
    }
}

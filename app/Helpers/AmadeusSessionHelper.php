<?php

namespace App\Helpers;

class AmadeusSessionHelper
{
    /**
     * Get Amadeus session credentials
     * 
     * @return array
     */
    public static function getSessionData()
    {
        return [
            'awsseSessionId' => 'YOUR_SESSION_ID',
            'awsseSequenceNumber' => 'YOUR_SEQUENCE_NUMBER',
            'awsseSecurityToken' => 'YOUR_SECURITY_TOKEN',
        ];
    }
}

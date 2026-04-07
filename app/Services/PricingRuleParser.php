<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class PricingRuleParser
{
    /**
     * Parse the pricing rules to extract Baggage, Fare Rules, Fare Family, and Taxes.
     *
     * @param array|null $pricingRules The pricing_rules object from the API response.
     * @return array
     */
    public static function parse($pricingRules, $fareRulesTemp, $bsrRate)
    {
        LOG::info('Pricing Rules: ' . json_encode($pricingRules));
        if (empty($pricingRules) || !is_array($pricingRules)) {
            return self::emptyResponse();
        }

        $allGroups = self::getAllFareInfoGroups($pricingRules);
        if (empty($allGroups)) {
            return self::emptyResponse();
        }

        $parsedResults = [];
        $commonBaggage = [];
        $commonWarnings = [];

        foreach ($allGroups as $paxType => $fareInfoGroup) {
            $parsedResults[$paxType] = [
                'baggage' => self::parseBaggageAllowance($fareInfoGroup),
                'fareRules' => self::parseFareRules($fareInfoGroup, $fareRulesTemp, $bsrRate),
                'fareFamily' => self::parseFareFamily($fareInfoGroup),
                'taxes' => self::parseTaxes($fareInfoGroup),
                'warnings' => self::parseWarnings($fareInfoGroup),
            ];
            
            // Collect common baggage and warnings for backward compatibility or general view
            if (empty($commonBaggage)) $commonBaggage = $parsedResults[$paxType]['baggage'];
            $commonWarnings = array_unique(array_merge($commonWarnings, $parsedResults[$paxType]['warnings']));
        }

        // Return first group as top-level for backward compatibility, 
        // but include all groups in 'byPassengerType'
        $firstGroup = reset($parsedResults);
        return array_merge($firstGroup, [
            'byPassengerType' => $parsedResults,
            'allWarnings' => $commonWarnings
        ]);
    }

    private static function emptyResponse()
    {
        return [
            'baggage' => [],
            'fareRules' => [
                'refund' => 'Contact airline',
                'cancellation' => 'Contact airline',
                'change' => 'Contact airline',
                'noShow' => 'Contact airline',
            ],
            'fareFamily' => null,
            'taxes' => [],
            'warnings' => [],
        ];
    }

    private static function getAllFareInfoGroups($pricingRules)
    {
        $pricingGroupLevelGroup = $pricingRules['mainGroup']['pricingGroupLevelGroup'] ?? null;
        if (!$pricingGroupLevelGroup)
            return [];

        if (isset($pricingGroupLevelGroup['numberOfPax'])) {
            $pricingGroupLevelGroup = [$pricingGroupLevelGroup];
        }

        $results = [];
        foreach ($pricingGroupLevelGroup as $group) {
            $fareInfoGroup = $group['fareInfoGroup'] ?? null;
            if (!$fareInfoGroup) continue;

            // fareInfoGroup might be an array
            $actualFareInfoGroup = isset($fareInfoGroup[0]) ? $fareInfoGroup[0] : $fareInfoGroup;
            
            // Try to identify Pax Type for the key
            $paxType = "ADT";
            if (isset($actualFareInfoGroup['segmentLevelGroup'])) {
                $segLvl = $actualFareInfoGroup['segmentLevelGroup'];
                if (isset($segLvl['segmentInformation'])) $segLvl = [$segLvl];
                if (isset($segLvl[0])) {
                    $ptc = $segLvl[0]['ptcSegment']['quantityDetails']['unitQualifier'] ?? null;
                    if ($ptc) $paxType = $ptc;
                }
            }

            // Use PTC or index as key
            $results[$paxType] = $actualFareInfoGroup;
        }

        return $results;
    }

    private static function parseBaggageAllowance($fareInfoGroup)
    {
        $baggage = [];
        $segmentLevelGroup = $fareInfoGroup['segmentLevelGroup'] ?? [];

        // Ensure it's an array of segments
        if (isset($segmentLevelGroup['segmentInformation'])) {
            $segmentLevelGroup = [$segmentLevelGroup];
        }

        foreach ($segmentLevelGroup as $segment) {
            $boardPoint = 'N/A';
            $offPoint = 'N/A';
            $allowanceStr = 'Unknown';

            $segmentInfo = $segment['segmentInformation'] ?? null;
            if ($segmentInfo) {
                $boardPoint = $segmentInfo['boardPointDetails']['trueLocationId'] ?? 'N/A';
                $offPoint = $segmentInfo['offpointDetails']['trueLocationId'] ?? 'N/A';
            }

            $freeAllowance = $segment['baggageAllowance']['baggageDetails']['freeAllowance'] ?? null;
            if ($freeAllowance) {
                $quantityCode = $segment['baggageAllowance']['baggageDetails']['quantityCode'] ?? 'W';
                if ($quantityCode === 'N' || $quantityCode === 'PC') {
                    $allowanceStr = $freeAllowance . ' Pcs';
                } elseif (is_numeric($freeAllowance)) {
                    $allowanceStr = $freeAllowance . ' KG';
                } else {
                    $allowanceStr = $freeAllowance;
                }
            }

            if ($boardPoint !== 'N/A' && $offPoint !== 'N/A') {
                $baggage[] = [
                    'segment' => "{$boardPoint} → {$offPoint}",
                    'allowance' => $allowanceStr,
                ];
            }
        }

        return $baggage;
    }

    private static function parseFareRules($fareInfoGroup, $fareRulesTemp, $bsrRate)
    {
        // LOG::info('Fare Rules Temp: ' . json_encode($fareRulesTemp));

        $rules = [
            'refund' => 'Contact airline',
            'cancellation' => 'Contact airline',
            'change' => 'Contact airline',
            'noShow' => 'Contact airline',
            'maxStay' => 'Not specified',
            'salesRestrictions' => 'Not specified',
            'travelRestrictions' => 'Not specified',
            'stopovers' => 'Not specified',
        ];

        // LKR converter helper
        $formatPenalty = function ($currency, $amount) use ($bsrRate) {
            $currency = strtoupper(trim($currency));
            $amount = (float)$amount;

            if ($currency === 'USD' && $bsrRate > 0) {
                $lkrValue = round($amount * (float)$bsrRate);
                return 'LKR ' . number_format($lkrValue, 2);
            }
            
            return $currency . ' ' . number_format($amount, 2);
        };

        // Word boundary \b prevents matching "HOW" from "SHOW"
        $extractPenalty = function ($text, $keywords) {
            $kw = implode('|', $keywords);
            
            if (preg_match('/(?:CHARGE|FEE|PENALTY)[^\d.]*?\b([A-Z]{3})\b\s*([0-9.]+)[^.]*?(?:' . $kw . ')/i', $text, $m)) {
                if ((float)$m[2] > 0) return [$m[1], $m[2]];
            }
            if (preg_match('/(?:' . $kw . ')[^.]*?(?:CHARGE|FEE|PENALTY|AT A CHARGE OF)[^\d.]*?\b([A-Z]{3})\b\s*([0-9.]+)/i', $text, $m)) {
                if ((float)$m[2] > 0) return [$m[1], $m[2]];
            }
            if (preg_match('/AT A CHARGE OF\s+\b([A-Z]{3})\b\s+([0-9.]+)/i', $text, $m)) {
                if ((float)$m[2] > 0) return [$m[1], $m[2]];
            }

            return null;
        };

        // =========================================================================
        // METHOD 1: Structured Penalties
        // =========================================================================
        $surchargesGroup = $fareInfoGroup['surchargesGroup'] ?? [];
        if (isset($surchargesGroup['penaltiesAmount'])) {
            $penalties = isset($surchargesGroup['penaltiesAmount'][0]) 
                ? $surchargesGroup['penaltiesAmount'] 
                : [$surchargesGroup['penaltiesAmount']];

            foreach ($penalties as $penalty) {
                $amt = $penalty['discountPenaltyDetails']['amount'] ?? null;
                $cur = $penalty['discountPenaltyDetails']['currency'] ?? '';
                $qualifier = $penalty['discountPenaltyQualifier'] ?? '';

                // Ignore OTH or Zero amounts
                if ($amt !== null && strtoupper(trim($cur)) !== 'OTH' && (float)$amt > 0) {
                    $formattedAmount = trim(strtoupper($cur) . ' ' . number_format((float)$amt, 2));
                    
                    if ($qualifier === '700') { 
                        $rules['cancellation'] = $formattedAmount ;
                        $rules['refund'] = $formattedAmount;
                    } elseif ($qualifier === '701' || $qualifier === '702') { 
                        $rules['change'] = 'Change permitted (Penalty: ' . $formattedAmount . ')';
                    } else {
                        if ($rules['change'] === 'Contact airline') $rules['change'] = 'Penalty applies: ' . $formattedAmount;
                        if ($rules['cancellation'] === 'Contact airline') $rules['cancellation'] = 'Penalty applies: ' . $formattedAmount;
                    }
                }
            }
        }

        // =========================================================================
        // METHOD 2: Text Rules Parsing
        // =========================================================================
        $tariffInfo = $fareRulesTemp['tariffInfo'] ?? $fareRulesTemp['Fare_CheckRulesReply']['tariffInfo'] ?? [];

        if (!empty($tariffInfo)) {
            $penaltyTextLines = [];

            foreach ($tariffInfo as $tariff) {
                $categoryCode = $tariff['fareRuleInfo']['ruleCategoryCode'] ?? '';
                $ruleTexts = $tariff['fareRuleText'] ?? [];
                
                $extractedText = '';
                foreach ($ruleTexts as $textObj) {
                    $freeText = $textObj['freeText'] ?? '';
                    if (is_string($freeText)) {
                        $extractedText .= trim($freeText) . " ";
                    } elseif (is_array($freeText)) {
                        $extractedText .= implode(" ", array_map('trim', $freeText)) . " ";
                    }
                }
                
                $extractedText = preg_replace('/-+/', '', $extractedText);
                $extractedText = preg_replace('/\s+/', ' ', $extractedText);
                $upperText = strtoupper(trim($extractedText));

                switch ($categoryCode) {
                    case '(7)': $rules['maxStay'] = str_replace('MX.MAX STAY', '', $upperText); break;
                    case '(15)': $rules['salesRestrictions'] = str_replace('SR.SALES RESTRICT', '', $upperText); break;
                    case '(14)': $rules['travelRestrictions'] = str_replace('TR.TVL RESTRICTION', '', $upperText); break;
                    case '(8)': $rules['stopovers'] = str_replace('SO.STOPOVERS', '', $upperText); break;
                    case '(16)': $penaltyTextLines[] = $upperText; break;
                }
            }

            if (!empty($penaltyTextLines)) {
                $fullPenaltyText = implode(" ", $penaltyTextLines);

                // ------------------------------------------
                // 1. CHANGE / REISSUE PENALTY 
                // ------------------------------------------
                if ($rules['change'] === 'Contact airline' || strpos($rules['change'], 'Penalty applies') !== false) {
                    
                    if (strpos($fullPenaltyText, '1ST CHANGE PERMITTED FOC') !== false) {
                        $rules['change'] = '1st Change Free (Subsequent not permitted)';
                    } else {
                        $changeMatch = $extractPenalty($fullPenaltyText, ['CHANGE', 'REISSUE', 'REVALIDATION', 'REROUTING']);
                        if ($changeMatch) {
                            $rules['change'] = $formatPenalty($changeMatch[0], $changeMatch[1]);
                        } elseif (strpos($fullPenaltyText, 'CHANGES NOT PERMITTED') !== false || strpos($fullPenaltyText, 'CHANGE NOT PERMITTED') !== false) {
                            $rules['change'] = 'Changes not permitted';
                        } elseif (strpos($fullPenaltyText, 'CHANGE FEE APPLIES') !== false) {
                            $rules['change'] = 'Change fee applies as per rules';
                        }
                    }
                }

                // ------------------------------------------
                // 2. CANCELLATION / REFUND PENALTY 
                // ------------------------------------------
                if ($rules['cancellation'] === 'Contact airline' || strpos($rules['cancellation'], 'Penalty applies') !== false) {
                    
                    $cancelMatch = $extractPenalty($fullPenaltyText, ['CANCEL', 'REFUND', 'CANCELLATION']);
                    
                    if ($cancelMatch) {
                        $formattedAmount = $formatPenalty($cancelMatch[0], $cancelMatch[1]);
                        $rules['cancellation'] = $formattedAmount;
                        $rules['refund'] = 'Refundable with penalty: ' . $formattedAmount;
                    } elseif (strpos($fullPenaltyText, 'NON - REFUNDABLE') !== false || strpos($fullPenaltyText, 'NON-REFUNDABLE') !== false || strpos($fullPenaltyText, 'TICKET IS NON-REFUNDABLE') !== false) {
                        $rules['refund'] = 'Not refundable';
                        $rules['cancellation'] = 'Not refundable';
                    }
                }

                // ------------------------------------------
                // 3. NO-SHOW PENALTY 
                // ------------------------------------------
                if ($rules['noShow'] === 'Contact airline') {
                    $noShowInfo = [];
                    
                    if (preg_match('/(?:TICKET IS )?NON-?REFUNDABLE IN CASE OF NO-?SHOW/i', $fullPenaltyText) || preg_match('/NO REFUND.*?GATE NO-?SHOW/i', $fullPenaltyText)) {
                        $noShowInfo[] = 'Non-Refundable';
                    }

                    if (preg_match('/CHANGES NOT PERMITTED IN CASE OF NO-?SHOW/i', $fullPenaltyText)) {
                        $noShowInfo[] = 'Changes Not Permitted';
                    }

                    // Strict word boundaries (\b) to avoid "HOW" from "SHOW" and amount check
                    if (preg_match('/(?:CHARGE|FEE|PENALTY).*?\b([A-Z]{3})\b\s+([0-9.]+).*?FOR\s+NO-?SHOW/i', $fullPenaltyText, $matches) && (float)$matches[2] > 0) {
                        $noShowInfo[] = 'Penalty: ' . $formatPenalty($matches[1], $matches[2]);
                    } elseif (preg_match('/NO-?SHOW.*?(?:CHARGE|FEE|PENALTY).*?\b([A-Z]{3})\b\s+([0-9.]+)/i', $fullPenaltyText, $matches) && (float)$matches[2] > 0) {
                        $noShowInfo[] = 'Penalty: ' . $formatPenalty($matches[1], $matches[2]);
                    } else {
                        $noShowMatch = $extractPenalty($fullPenaltyText, ['NO-SHOW', 'NO SHOW', 'NOSHOW']);
                        if ($noShowMatch) {
                            $noShowInfo[] = 'Penalty: ' . $formatPenalty($noShowMatch[0], $noShowMatch[1]);
                        }
                    }

                    if (!empty($noShowInfo)) {
                        $rules['noShow'] = implode(' | ', array_unique($noShowInfo));
                    } elseif (preg_match('/NO-?SHOW (?:FEE|PENALTY) (?:APPLIES|WILL APPLY)/i', $fullPenaltyText) || strpos($fullPenaltyText, 'NO SHOW WILL NOT BE ALLOWED') !== false) {
                        $rules['noShow'] = 'No-show penalty applies';
                    }
                }
            }
        }

        // =========================================================================
        // METHOD 3: Fallback Logic 
        // =========================================================================
        if ($rules['change'] === 'Contact airline' || $rules['cancellation'] === 'Contact airline') {
            $textData = $fareInfoGroup['textData'] ?? [];
            if (isset($textData['freeText'])) $textData = [$textData];

            $allTextLines = [];
            foreach ($textData as $textItem) {
                $freeText = $textItem['freeText'] ?? [];
                if (is_string($freeText)) {
                    $allTextLines[] = strtoupper($freeText);
                } elseif (is_array($freeText)) {
                    foreach ($freeText as $line) {
                        if (is_string($line)) $allTextLines[] = strtoupper($line);
                    }
                }
            }
            $fullTextFallback = implode(' ', $allTextLines);
            $hasPenaltyKeyword = (strpos($fullTextFallback, 'PENALTY APPLIES') !== false || strpos($fullTextFallback, 'PENALTY MAY APPLY') !== false || strpos($fullTextFallback, 'PENALTIES AS PER RULE') !== false);

            if ($rules['refund'] === 'Contact airline') {
                if (strpos($fullTextFallback, 'NON-REFUNDABLE') !== false || strpos($fullTextFallback, 'NON REFUNDABLE') !== false) {
                    $rules['refund'] = 'Not refundable';
                    $rules['cancellation'] = 'Not refundable';
                } elseif ($hasPenaltyKeyword) {
                    $rules['refund'] = 'Refundable (Penalty applies)';
                }
            }

            if ($rules['change'] === 'Contact airline') {
                if (strpos($fullTextFallback, 'CHANGE') !== false || strpos($fullTextFallback, 'CHNG PENALTIES') !== false) {
                    $rules['change'] = $hasPenaltyKeyword ? 'Change fee may apply' : 'Changes restricted';
                } elseif ($hasPenaltyKeyword) {
                    $rules['change'] = 'Change fee may apply';
                }
            }

            if ($rules['cancellation'] === 'Contact airline' && $hasPenaltyKeyword) {
                $rules['cancellation'] = 'Cancellation penalty may apply';
            }
            
            if ($rules['noShow'] === 'Contact airline') {
                if (strpos($fullTextFallback, 'NO-SHOW') !== false || $hasPenaltyKeyword) {
                    $rules['noShow'] = 'No-show penalty may apply';
                }
            }
        }

        foreach ($rules as $key => $value) {
            $rules[$key] = trim($value);
        }

        return $rules;
    }
    // private static function parseFareRules($fareInfoGroup, $fareRulesTemp)
    // {

    //     LOG::info('Fare Rules Temp: ' . json_encode($fareRulesTemp));
    //     $rules = [
    //         'refund' => 'Contact airline',
    //         'cancellation' => 'Contact airline',
    //         'change' => 'Contact airline',
    //         'noShow' => 'Contact airline',
    //     ];

    //     $textData = $fareInfoGroup['textData'] ?? [];
    //     if (empty($textData)) {
    //         return $rules;
    //     }

    //     if (isset($textData['freeText'])) {
    //         $textData = [$textData];
    //     }

    //     $allTextLines = [];

    //     foreach ($textData as $textItem) {
    //         $freeText = $textItem['freeText'] ?? [];
    //         if (is_string($freeText)) {
    //             $allTextLines[] = strtoupper($freeText);
    //         } elseif (is_array($freeText)) {
    //             foreach ($freeText as $line) {
    //                 if (is_string($line)) {
    //                     $allTextLines[] = strtoupper($line);
    //                 }
    //             }
    //         }
    //     }

    //     $fullText = implode(' ', $allTextLines);

    //     // Check for specific penalty amount in surcharges
    //     $cancelPenalty = null;
    //     $changePenalty = null;
    //     $generalPenalty = null;

    //     $surchargesGroup = $fareInfoGroup['surchargesGroup'] ?? [];
    //     if (isset($surchargesGroup['penaltiesAmount'])) {
    //         $penalties = isset($surchargesGroup['penaltiesAmount'][0]) 
    //             ? $surchargesGroup['penaltiesAmount'] 
    //             : [$surchargesGroup['penaltiesAmount']];

    //         foreach ($penalties as $penalty) {
    //             $amount = $penalty['discountPenaltyDetails']['amount'] ?? null;
    //             $currency = $penalty['discountPenaltyDetails']['currency'] ?? '';
    //             $qualifier = $penalty['discountPenaltyQualifier'] ?? '';

    //             if ($amount) {
    //                 $formattedPenalty = trim("$amount $currency");
    //                 if ($qualifier === '700') {
    //                     $cancelPenalty = $formattedPenalty;
    //                 } elseif ($qualifier === '701') {
    //                     $changePenalty = $formattedPenalty;
    //                 } else {
    //                     if (!$generalPenalty) $generalPenalty = $formattedPenalty;
    //                 }
    //             }
    //         }
    //     }

    //     // Fallbacks if only generic was found
    //     if (!$cancelPenalty && $generalPenalty) $cancelPenalty = $generalPenalty;
    //     if (!$changePenalty && $generalPenalty) $changePenalty = $generalPenalty;

    //     $hasPenaltyKeyword = (strpos($fullText, 'PENALTY APPLIES') !== false || strpos($fullText, 'PENALTY APPLY') !== false);

    //     // Keyword Matching
    //     // Refund
    //     if (strpos($fullText, 'NON-REFUNDABLE') !== false || strpos($fullText, 'NON REFUNDABLE') !== false) {
    //         $rules['refund'] = 'Not refundable';
    //     } elseif (strpos($fullText, 'REFUND') !== false) {
    //         $rules['refund'] = 'Refundable (penalty may apply)';
    //     } elseif ($hasPenaltyKeyword) {
    //         $rules['refund'] = $cancelPenalty ? "Refundable (Penalty: $cancelPenalty)" : "Refundable (Penalty applies)";
    //     }

    //     // Change
    //     if (strpos($fullText, 'CHANGE') !== false || strpos($fullText, 'CHANGE PENALTY') !== false) {
    //         $rules['change'] = 'Change fee may apply';
    //     } elseif ($hasPenaltyKeyword) {
    //         $rules['change'] = $changePenalty ? "Change permitted (Penalty: $changePenalty)" : "Change fee may apply";
    //     }

    //     // Cancellation
    //     if (strpos($fullText, 'CANCELLATION') !== false || strpos($fullText, 'CANCEL') !== false) {
    //         $rules['cancellation'] = 'Cancellation penalty may apply';
    //     } elseif ($hasPenaltyKeyword) {
    //         $rules['cancellation'] = $cancelPenalty ? "Cancellation permitted (Penalty: $cancelPenalty)" : "Cancellation penalty may apply";
    //     }

    //     // No show
    //     if (strpos($fullText, 'NO-SHOW') !== false || strpos($fullText, 'NOSHOW') !== false || strpos($fullText, 'NO SHOW') !== false) {
    //         $rules['noShow'] = 'No-show penalty may apply';
    //     } elseif ($hasPenaltyKeyword) {
    //         $rules['noShow'] = "No-show penalty may apply";
    //     }

    //     return $rules;
    // }

    private static function parseFareFamily($fareInfoGroup)
    {
        $textData = $fareInfoGroup['textData'] ?? [];
        if (empty($textData)) {
            return null;
        }

        if (isset($textData['freeText'])) {
            $textData = [$textData];
        }

        foreach ($textData as $textItem) {
            $freeText = $textItem['freeText'] ?? [];
            $lines = is_array($freeText) ? $freeText : [$freeText];

            foreach ($lines as $line) {
                if (!is_string($line))
                    continue;

                $upperLine = strtoupper($line);
                if (strpos($upperLine, 'FARE FAMILY:') !== false) {
                    // Example: FARE FAMILY:FC1:1-2:PEYVALU
                    $parts = explode(':', $line);
                    if (count($parts) > 1) {
                        return trim(end($parts));
                    }
                }
            }
        }

        return null;
    }

    private static function parseWarnings($fareInfoGroup)
    {
        $warnings = [];
        $textData = $fareInfoGroup['textData'] ?? [];
        if (empty($textData)) {
            return $warnings;
        }

        if (isset($textData['freeText'])) {
            $textData = [$textData];
        }

        foreach ($textData as $textItem) {
            $freeText = $textItem['freeText'] ?? [];
            if (is_string($freeText)) {
                $lines = [$freeText];
            } elseif (is_array($freeText)) {
                $lines = $freeText;
            } else {
                continue;
            }

            $combined = implode(' ', $lines);
            if (strpos(strtoupper($combined), 'WARNING') !== false) {
                // Cleanup "WARNING - " prefix
                $cleaned = preg_replace('/^WARNING\s*-?\s*/i', '', $combined);
                $warnings[] = trim($cleaned);
            }
        }

        return $warnings;
    }

    private static function parseTaxes($fareInfoGroup)
    {
        $taxesList = [];

        // Check for surcharges -> taxesAmount -> taxDetails
        $surchargesGroup = $fareInfoGroup['surchargesGroup'] ?? null;
        if (!$surchargesGroup)
            return $taxesList;

        $taxesAmount = $surchargesGroup['taxesAmount'] ?? null;
        if (!$taxesAmount)
            return $taxesList;

        $taxDetails = $taxesAmount['taxDetails'] ?? [];

        // Ensure it's an array of tax details
        if (isset($taxDetails['countryCode']) || isset($taxDetails['rate']) || isset($taxDetails['type'])) {
            $taxDetails = [$taxDetails];
        }

        foreach ($taxDetails as $tax) {
            if (isset($tax['countryCode']) && isset($tax['rate'])) {
                $taxesList[] = [
                    'code' => $tax['countryCode'],
                    'amount' => (float) $tax['rate'],
                    'type' => $tax['type'] ?? null
                ];
            } elseif (isset($tax['type']) && isset($tax['rate'])) {
                $taxesList[] = [
                    'code' => $tax['type'],
                    'amount' => (float) $tax['rate'],
                    'type' => $tax['countryCode'] ?? null
                ];
            }
        }

        return $taxesList;
    }
}

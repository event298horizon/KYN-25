<?php

namespace App\Services;


use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class USPSService
{
    protected $userId;
    protected $baseUrl;

    public function __construct()
    {
        $this->userId = env('USPS_USER_ID', '79T45SANDY345');
        $this->baseUrl = env('USPS_BASE_URL', 'https://secure.shippingapis.com/ShippingAPI.dll');
        // $this->baseUrl ='http://stg-production.shippingapis.com/ShippingAPI.dll';
    }

    /**
     * Get shipping rates from USPS
     */
    public function getShippingRate_old($fromZip, $toZip, $weight)
    {
        $xml = '<RateV4Request USERID="' . $this->userId . '">
                    <Revision>2</Revision>
                    <Package ID="1ST">
                        <Service>PRIORITY</Service>
                        <ZipOrigination>' . $fromZip . '</ZipOrigination>
                        <ZipDestination>' . $toZip . '</ZipDestination>
                        <Pounds>' . intval($weight) . '</Pounds>
                        <Ounces>0</Ounces>
                        <Container>VARIABLE</Container>
                        <Size>REGULAR</Size>
                    </Package>
                </RateV4Request>';

        $url = $this->baseUrl . "?API=RateV4&XML=" . urlencode($xml);

        // Send Request
        $response = Http::get($url);

        // Log response for debugging
        Log::info('USPS API Response:', ['body' => $response->body()]);

        // Check if response is valid XML
        try {
            $xmlResponse = simplexml_load_string($response->body());
            if (!$xmlResponse) {
                return ['error' => 'Invalid XML response'];
            }
            return $xmlResponse;
        } catch (\Exception $e) {
            return ['error' => 'Exception while parsing XML: ' . $e->getMessage()];
        }
    }


    public function getShippingRate($fromZip, $toZip, $weight)
    {
        // Split weight into pounds and ounces
        $pounds = floor($weight);
        $ounces = ($weight - $pounds) * 16; // Convert decimal pounds to ounces

        // Build RateV4 XML request
        $xml = '<RateV4Request USERID="' . $this->userId . '">
                    <Revision>2</Revision>
                    <Package ID="1ST">
                        <Service>ALL</Service>
                        <ZipOrigination>' . $this->sanitizeZip($fromZip) . '</ZipOrigination>
                        <ZipDestination>' . $this->sanitizeZip($toZip) . '</ZipDestination>
                        <Pounds>' . $pounds . '</Pounds>
                        <Ounces>' . round($ounces) . '</Ounces>
                        <Container>VARIABLE</Container>
                        <Size>REGULAR</Size>
                    </Package>
                </RateV4Request>';

        $url = $this->baseUrl . "?API=RateV4&XML=" . urlencode($xml);

        // Send the request
        $response = Http::timeout(10)->get($url);

        // Log the raw response for debugging
        Log::info('USPS API Request:', ['url' => $url]);
        Log::info('USPS API Response:', ['body' => $response->body()]);

        // Parse the XML response
        try {
            $xmlResponse = simplexml_load_string($response->body());
            if (!$xmlResponse) {
                return ['error' => 'Invalid XML response from USPS'];
            }

            // Check for USPS error
            if (isset($xmlResponse->Error)) {
                return [
                    'error' => (string) $xmlResponse->Error->Description,
                    'error_code' => (string) $xmlResponse->Error->Number
                ];
            }

            return $xmlResponse;
        } catch (\Exception $e) {
            return ['error' => 'Exception while parsing XML: ' . $e->getMessage()];
        }
    }

    /**
     * Sanitize ZIP code to 5 digits
     */
    private function sanitizeZip($zip)
    {
        return substr(preg_replace('/[^0-9]/', '', $zip), 0, 5);
    }
}

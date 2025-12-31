<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class WhatsAppService
{
    protected $baseUrl;

    public function __construct()
    {
        // Assuming the Node.js server runs on port 3001 locally
        $this->baseUrl = 'http://localhost:3001';
    }

    /**
     * Send a text message to a specific number.
     *
     * @param string $number Phone number (e.g., 628123456789)
     * @param string $message The message content
     * @return array
     */
    public function sendMessage($number, $message)
    {
        try {
            $response = Http::post("{$this->baseUrl}/send-message", [
                'number' => $number,
                'message' => $message,
            ]);

            return $response->json();
        } catch (\Exception $e) {
            return [
                'status' => false,
                'message' => $e->getMessage(),
            ];
        }
    }
}

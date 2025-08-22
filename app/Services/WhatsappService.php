<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsappService
{
    protected $gatewayUrl;
    protected $apiToken;

    public function __construct()
    {
        $this->gatewayUrl = env('WA_GATEWAY_URL');
        $this->apiToken = env('WA_API_TOKEN');
    }

    public function kirimPesan($nomor, $pesan)
    {
        // dd($this->gatewayUrl);
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiToken
            ])->post($this->gatewayUrl, [
                'number' => $nomor, // <- ini akan berisi nomor dari kolom "nomor" user
                'message' => $pesan
            ]);
            // dd($response);
            return $response->successful();
        } catch (\Exception $e) {
            log::error("Gagal kirim WhatsApp: " . $e->getMessage());
            return false;
        }
    }
}

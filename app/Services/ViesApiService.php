<?php

namespace App\Services;

use VIESAPI\VIESAPIClient;

class ViesApiService
{

    protected $client;
    public function __construct()
    {
        $id = config('services.viesSoap.id');
        $key = config('services.viesSoap.key');
        $this->client = new VIESAPIClient($id, $key);
    }

    public function checkVat(string $vatNumber)
    {
        try {
        $result = $this->client->get_vies_data($vatNumber);

        return $result;
            return [
                'valid'   => $result ? true : false,
                'name'    => $result->name ?? null,
                'address' => $result->address ?? null,
                'vat'     => $vatNumber,
            ];
        } catch (\Exception $e) {
            return [
                'error' => true,
                'message' => $e->getMessage(),
            ];
        }

    }

}

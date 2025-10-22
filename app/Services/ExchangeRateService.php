<?php

namespace App\Services;

use App\Models\ExchangeRate;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use DOMDocument;
use DOMXPath;

class ExchangeRateService
{
    protected $dolarVzlaUrl = 'https://api.dolarvzla.com/public/exchange-rate';
    protected $bcvUrl = 'https://www.bcv.org.ve/tasas-informativas-sistema-bancario';
    protected $dolarMonitorUrl = 'https://api.dolartoday.com/v1';

    public function getCurrentRate()
    {
        $rate = ExchangeRate::where('effective_date', '<=', now())
                           ->orderBy('effective_date', 'desc')
                           ->first();

        return $rate ?? $this->fetchAndStoreRate();
    }

    public function fetchAndStoreRate()
    {
        $rate = $this->fetchFromDolarVzla();

        if (!$rate) {
            $rate = $this->fetchFromBCV();
        }

        if (!$rate) {
            $rate = $this->fetchFromDolarMonitor();
        }

        if ($rate) {
            $source = 'dolar_monitor'; // default
            if ($rate === $this->fetchFromDolarVzla()) {
                $source = 'dolarvzla';
            } elseif ($rate === $this->fetchFromBCV()) {
                $source = 'bcv';
            }
            return ExchangeRate::create([
                'rate_bs' => $rate,
                'source' => $source,
                'effective_date' => now()
            ]);
        }

        // Fallback a tasa manual
        $lastManualRate = ExchangeRate::where('source', 'manual')
                                     ->orderBy('effective_date', 'desc')
                                     ->first();

        if ($lastManualRate) {
            return ExchangeRate::create([
                'rate_bs' => $lastManualRate->rate_bs,
                'source' => 'manual',
                'effective_date' => now()
            ]);
        }

        // // Último recurso: tasa por defecto
        // return ExchangeRate::create([
        //     'rate_bs' => 35.00, // Tasa por defecto
        //     'source' => 'manual',
        //     'effective_date' => now()
        // ]);
    }

    private function fetchFromBCV()
    {
        try {
            $response = Http::get($this->bcvUrl);

            if ($response->successful()) {
                $html = $response->body();

                // Buscar directamente el patrón de la tasa USD en el HTML
                // El BCV generalmente muestra la tasa en formato como: USD</td><td>40,50</td>
                if (preg_match('/USD<\/td><td>([^<]+)<\/td>/', $html, $matches)) {
                    $rateText = trim($matches[1]);
                    // Limpiar el texto: remover espacios, comas por puntos, etc.
                    $rate = preg_replace('/[^\d.,]/', '', $rateText);
                    $rate = str_replace(',', '.', $rate);

                    if (is_numeric($rate) && $rate > 0) {
                        return (float) $rate;
                    }
                }

                // Fallback: usar DOM si el regex no funciona
                $dom = new DOMDocument();
                @$dom->loadHTML($html);
                $xpath = new DOMXPath($dom);

                $usdRow = $xpath->query("//table//tr[td[contains(text(), 'USD')]]");

                if ($usdRow->length > 0) {
                    $row = $usdRow->item(0);
                    $cells = $xpath->query("td", $row);

                    for ($i = 1; $i < $cells->length; $i++) {
                        $cellText = trim($cells->item($i)->textContent);
                        $rate = preg_replace('/[^\d.,]/', '', $cellText);
                        $rate = str_replace(',', '.', $rate);

                        if (is_numeric($rate) && $rate > 0) {
                            return (float) $rate;
                        }
                    }
                }
            }
        } catch (\Exception $e) {
            Log::error('Error fetching BCV rate: ' . $e->getMessage());
        }

        return null;
    }

    private function fetchFromDolarVzla()
    {
        try {
            $response = Http::get($this->dolarVzlaUrl);

            if ($response->successful()) {
                $data = $response->json();
                return $data['current']['usd'] ?? null;
            }
        } catch (\Exception $e) {
            Log::error('Error fetching DolarVzla rate: ' . $e->getMessage());
        }

        return null;
    }

    private function fetchFromDolarMonitor()
    {
        try {
            $response = Http::get($this->dolarMonitorUrl);

            if ($response->successful()) {
                $data = $response->json();
                return $data['USD']['transferencia'] ?? null;
            }
        } catch (\Exception $e) {
            Log::error('Error fetching Dolar Monitor rate: ' . $e->getMessage());
        }

        return null;
    }

    public function updateManualRate($rate)
    {
        return ExchangeRate::create([
            'rate_bs' => $rate,
            'source' => 'manual',
            'effective_date' => now()
        ]);
    }
}
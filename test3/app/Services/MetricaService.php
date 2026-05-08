<?php

namespace App\Services;

use App\Facades\DeviceDetector;
use App\Facades\GeoIP;
use App\Models\Client;

class MetricaService
{
    public function add()
    {
        $client = new Client();
        $client->setIp($_SERVER['REMOTE_ADDR']);
        $client->user_agent = $_SERVER['HTTP_USER_AGENT'];
        $client->device = DeviceDetector::getType($_SERVER['HTTP_USER_AGENT']);
        $client->country = GeoIP::city($_SERVER['REMOTE_ADDR'])?->city?->name;
        $client->save();
        return true;
    }

    public function getByDate(string $date)
    {
        $rawData = Client::query()
            ->whereDate('created_at', $date)
            ->selectRaw('DATE_FORMAT(created_at, "%H:00") as hour')
            ->selectRaw('COUNT(DISTINCT CONCAT(ip, "|", COALESCE(device, ""))) as visits')
            ->selectRaw('country as city')
            ->groupBy('hour', 'country')
            ->orderBy('hour')
            ->get();
        $data = [];
        $cities = [];
        foreach ($rawData as $item) {
            if (!array_key_exists($item->hour, $data)) {
                $data[$item->hour] = [
                    'name' => $item->hour,
                    'value' => 0
                ];
            }
            $data[$item->hour]['value'] += $item->visits;

            if (!array_key_exists($item->city, $cities)) {
                $cities[$item->city] = [
                    'name' => $item->city,
                    'value' => 0
                ];
            }
            $cities[$item->city]['value'] ++;
        }

        $result = [];
        for ($i = 0; $i < 24; $i++) {
            $key = $this->generateKey($i);
            $result[$key] = $data[$key] ?? [
                'name' => $key, 'value' => 0
            ];
        }

        return [
            'hourly' => array_values($result),
            'cities' => array_values($cities)
        ];
    }

    private function generateKey(int $hour)
    {
        if ($hour < 10) {
            return '0' . $hour . ':00';
        }
        return $hour . ':00';
    }

}

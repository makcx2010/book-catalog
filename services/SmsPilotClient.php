<?php

declare(strict_types=1);

namespace app\services;

use Throwable;
use Yii;
use yii\base\Component;
use yii\helpers\Json;

class SmsPilotClient extends Component
{
    public string $endpoint = 'https://smspilot.ru/api2.php';
    public string $apiKey = '';
    public string $sender = '';
    public int $timeout = 5;

    public function sendMany(array $phones, string $text): int
    {
        $phones = $this->phones($phones);
        $text = trim($text);

        if ($phones === [] || $text === '' || $this->apiKey === '') {
            return 0;
        }

        $payload = [
            'apikey' => $this->apiKey,
            'send' => array_map(fn (string $phone): array => [
                'to' => $phone,
                'text' => $text,
            ], $phones),
        ];

        if ($this->sender !== '') {
            $payload['from'] = $this->sender;
        }

        return $this->send($payload);
    }

    private function send(array $payload): int
    {
        try {
            $response = file_get_contents($this->endpoint, false, stream_context_create([
                'http' => [
                    'method' => 'POST',
                    'header' => "Content-Type: application/json; charset=utf-8\r\n",
                    'content' => Json::encode($payload),
                    'timeout' => $this->timeout,
                    'ignore_errors' => true,
                ],
            ]));
            if ($response === false) {
                Yii::warning('SMSPilot request failed.', __METHOD__);

                return 0;
            }

            $data = Json::decode($response);
            if (isset($data['error'])) {
                Yii::warning($data['error'], __METHOD__);

                return 0;
            }

            return count(array_filter(
                $data['send'] ?? [],
                static fn (array $item): bool => (int) ($item['error'] ?? 0) === 0 && (int) ($item['status'] ?? 0) !== -2
            ));
        } catch (Throwable $exception) {
            Yii::warning($exception->getMessage(), __METHOD__);

            return 0;
        }
    }

    private function phones(array $phones): array
    {
        return array_values(array_unique(array_filter(array_map(
            static fn ($phone): string => preg_replace('/\D+/', '', (string) $phone) ?: '',
            $phones
        ))));
    }
}

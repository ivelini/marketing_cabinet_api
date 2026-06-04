<?php

namespace App\Services\Yandex\Request;

use Illuminate\Http\Client\Response;

trait HasCheckResponse
{
    private function checkResponse(Response $response, string $url): void
    {
        if ($response->status() < 400) {
            return;
        }

        $message = $this->createMessage($response, $url);

        throw new \Exception($message);
    }

    private function createMessage(Response $response, string $url): string
    {
        return sprintf(
            '%s %d (%s) - "%s"',
            $url,
            $response->status(),
            $response->reason(),
            collect($response->json())
                ->flatten()
                ->implode('|')
        );
    }
}

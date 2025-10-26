<?php

namespace App\Services\Invitation;

class InvitationResult
{
    public bool $success;
    public string $channel; // whatsapp|email|simulated
    public string $provider; // twilio|meta|mailgun|sendgrid|simulated
    public ?string $externalId;
    public ?string $error;
    public int $statusCode;
    public ?array $responseBody;

    public function __construct(bool $success, string $channel, string $provider, ?string $externalId, ?string $error, int $statusCode = 0, ?array $responseBody = null)
    {
        $this->success = $success;
        $this->channel = $channel;
        $this->provider = $provider;
        $this->externalId = $externalId;
        $this->error = $error;
        $this->statusCode = $statusCode;
        $this->responseBody = $responseBody;
    }

    public static function ok(string $channel, string $provider, ?string $externalId = null, int $statusCode = 200, ?array $responseBody = null): self
    {
        return new self(true, $channel, $provider, $externalId, null, $statusCode, $responseBody);
    }

    public static function fail(string $channel, string $provider, ?string $error = null, int $statusCode = 0, ?array $responseBody = null): self
    {
        return new self(false, $channel, $provider, null, $error, $statusCode, $responseBody);
    }
}
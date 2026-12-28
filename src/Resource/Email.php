<?php
// Written by sdks/generate.ts from the API’s own description. Do not edit.
declare(strict_types=1);

namespace Zivyaa\Cpaas\Resource;

use Zivyaa\Cpaas\Client;

final class Email
{
    public function __construct(private Client $client)
    {
    }

    /** Send one mail. Permission: `cpaas.email.send`. */
    public function send(array $body, ?string $idempotencyKey = null): array
    {
        return $this->client->ask('POST', '/v1/email/send', body: $body, once: true, idempotencyKey: $idempotencyKey);
    }

    /** Send up to 500 mails. Each mail stands alone: one that is refused stops no other. The answers come in the order of the mails. Repeat the request with the same Idempotency-Key to try again only those that were refused. Permission: `cpaas.email.send`. */
    public function sendBatch(array $body, ?string $idempotencyKey = null): array
    {
        return $this->client->ask('POST', '/v1/email/batch', body: $body, once: true, idempotencyKey: $idempotencyKey);
    }

    /** Take back a scheduled mail. Only before its `send_at`. To change the time, cancel it and send it again. Permission: `cpaas.email.send`. */
    public function cancel(string $id): array
    {
        return $this->client->ask('POST', '/v1/email/' . rawurlencode($id) . '/cancel');
    }
}

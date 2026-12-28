<?php
// Written by sdks/generate.ts from the API’s own description. Do not edit.
declare(strict_types=1);

namespace Zivyaa\Cpaas\Resource;

use Zivyaa\Cpaas\Client;

final class Webhooks
{
    public function __construct(private Client $client)
    {
    }

    /** The webhooks of this key’s sub-account. A live key’s hear of live mail, a test key’s of test mail. Needs the webhooks permission. Permission: `cpaas.webhooks.manage`. */
    public function list(): array
    {
        return $this->client->ask('GET', '/v1/webhooks/endpoints');
    }

    /** Add a webhook. Each delivery is signed by the Standard Webhooks rules (standardwebhooks.com). Permission: `cpaas.webhooks.manage`. */
    public function create(array $body): array
    {
        return $this->client->ask('POST', '/v1/webhooks/endpoints', body: $body);
    }

    /** One webhook. Permission: `cpaas.webhooks.manage`. */
    public function get(string $id): array
    {
        return $this->client->ask('GET', '/v1/webhooks/endpoints/' . rawurlencode($id));
    }

    /** Change it, or switch it off or on. Permission: `cpaas.webhooks.manage`. */
    public function update(string $id, array $body = []): array
    {
        return $this->client->ask('PATCH', '/v1/webhooks/endpoints/' . rawurlencode($id), body: $body);
    }

    /** Remove it. Permission: `cpaas.webhooks.manage`. */
    public function remove(string $id): array
    {
        return $this->client->ask('DELETE', '/v1/webhooks/endpoints/' . rawurlencode($id));
    }

    /** A new secret. The old one signs beside it for 24 hours. Permission: `cpaas.webhooks.manage`. */
    public function rotateSecret(string $id): array
    {
        return $this->client->ask('POST', '/v1/webhooks/endpoints/' . rawurlencode($id) . '/secret');
    }

    /** Send it a test event. Permission: `cpaas.webhooks.manage`. */
    public function test(string $id): array
    {
        return $this->client->ask('POST', '/v1/webhooks/endpoints/' . rawurlencode($id) . '/test');
    }

    /** What was sent to it, and what it answered. Permission: `cpaas.webhooks.manage`. */
    public function listDeliveries(string $id, array $query = []): array
    {
        return $this->client->ask('GET', '/v1/webhooks/endpoints/' . rawurlencode($id) . '/deliveries', query: $query);
    }

    /** The same, one by one through every page. */
    public function eachDelivery(string $id, array $query = []): \Generator
    {
        return $this->client->pages('GET', '/v1/webhooks/endpoints/' . rawurlencode($id) . '/deliveries', $query, 'id');
    }

    /** Send again all that failed since a time. Permission: `cpaas.webhooks.manage`. */
    public function recover(string $id, array $body): array
    {
        return $this->client->ask('POST', '/v1/webhooks/endpoints/' . rawurlencode($id) . '/recover', body: $body);
    }

    /** Send one again. With the same `webhook-id`, so your app can tell it has had it. Permission: `cpaas.webhooks.manage`. */
    public function resendDelivery(string $id): array
    {
        return $this->client->ask('POST', '/v1/webhooks/deliveries/' . rawurlencode($id) . '/resend');
    }
}

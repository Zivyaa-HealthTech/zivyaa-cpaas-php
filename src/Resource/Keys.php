<?php
// Written by sdks/generate.ts from the API’s own description. Do not edit.
declare(strict_types=1);

namespace Zivyaa\Cpaas\Resource;

use Zivyaa\Cpaas\Client;

final class Keys
{
    public function __construct(private Client $client)
    {
    }

    /** The keys of a sub-account. Never the keys themselves. Permission: `cpaas.keys.manage`, of an account key. */
    public function list(string $id): array
    {
        return $this->client->ask('GET', '/v1/subaccounts/' . rawurlencode($id) . '/keys');
    }

    /** Make an API key for it. To change a key: make a new one, move your app to it, then revoke the old one. An account key is made only in the console. Permission: `cpaas.keys.manage`, of an account key. */
    public function create(string $id, array $body): array
    {
        return $this->client->ask('POST', '/v1/subaccounts/' . rawurlencode($id) . '/keys', body: $body);
    }

    /** Revoke a key. It stops working at once, for good. Permission: `cpaas.keys.manage`, of an account key. */
    public function revoke(string $id, string $key): array
    {
        return $this->client->ask('DELETE', '/v1/subaccounts/' . rawurlencode($id) . '/keys/' . rawurlencode($key));
    }
}

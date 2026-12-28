<?php
// Written by sdks/generate.ts from the API’s own description. Do not edit.
declare(strict_types=1);

namespace Zivyaa\Cpaas\Resource;

use Zivyaa\Cpaas\Client;

final class Segments
{
    public function __construct(private Client $client)
    {
    }

    /** Your segments. Permission: `cpaas.broadcasts.manage`, of an account key. */
    public function list(): array
    {
        return $this->client->ask('GET', '/v1/segments');
    }

    /** Make a segment. Permission: `cpaas.broadcasts.manage`, of an account key. */
    public function create(array $body): array
    {
        return $this->client->ask('POST', '/v1/segments', body: $body);
    }

    /** Rename a segment. Permission: `cpaas.broadcasts.manage`, of an account key. */
    public function update(string $id, array $body): array
    {
        return $this->client->ask('PATCH', '/v1/segments/' . rawurlencode($id), body: $body);
    }

    /** Remove a segment. Its contacts stay. Refused with `conflict` while a scheduled broadcast is to go to it. Permission: `cpaas.broadcasts.manage`, of an account key. */
    public function remove(string $id): array
    {
        return $this->client->ask('DELETE', '/v1/segments/' . rawurlencode($id));
    }

    /** Put contacts in, or take them out. Permission: `cpaas.broadcasts.manage`, of an account key. */
    public function changeContacts(string $id, array $body = []): array
    {
        return $this->client->ask('POST', '/v1/segments/' . rawurlencode($id) . '/contacts', body: $body);
    }
}

<?php
// Written by sdks/generate.ts from the API’s own description. Do not edit.
declare(strict_types=1);

namespace Zivyaa\Cpaas\Resource;

use Zivyaa\Cpaas\Client;

final class Subaccounts
{
    public function __construct(private Client $client)
    {
    }

    /** Your sub-accounts. By id, A first. Permission: `cpaas.subaccounts.manage`, of an account key. */
    public function list(array $query = []): array
    {
        return $this->client->ask('GET', '/v1/subaccounts', query: $query);
    }

    /** The same, one by one through every page. */
    public function each(array $query = []): \Generator
    {
        return $this->client->pages('GET', '/v1/subaccounts', $query, 'id');
    }

    /** Make a sub-account. One for each shop, client or app that sends: its keys, counts, limits and do-not-mail list are its own, and one that is stopped stops no other. Give an `id` of your own: if you did not hear our answer and ask again, the second is refused with `conflict` and no other is made. Permission: `cpaas.subaccounts.manage`, of an account key. */
    public function create(array $body): array
    {
        return $this->client->ask('POST', '/v1/subaccounts', body: $body);
    }

    /** One sub-account, with its sending health. `health` counts its last few days: how many mails bounced for good and how many people reported spam, and how each rate stands: `good`, `watch`, `high`, or `stop`, at which its sending is stopped. Permission: `cpaas.subaccounts.manage`, of an account key. */
    public function get(string $id): array
    {
        return $this->client->ask('GET', '/v1/subaccounts/' . rawurlencode($id));
    }

    /** Rename it, stop it or start it again. While stopped it accepts no new mail, and mail already waiting stays until it is started again. A sub-account paused by Zivyaa is not started from here. Permission: `cpaas.subaccounts.manage`, of an account key. */
    public function update(string $id, array $body = []): array
    {
        return $this->client->ask('PATCH', '/v1/subaccounts/' . rawurlencode($id), body: $body);
    }
}

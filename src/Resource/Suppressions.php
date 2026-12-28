<?php
// Written by sdks/generate.ts from the API’s own description. Do not edit.
declare(strict_types=1);

namespace Zivyaa\Cpaas\Resource;

use Zivyaa\Cpaas\Client;

final class Suppressions
{
    public function __construct(private Client $client)
    {
    }

    /** The do-not-mail list. What stops this sub-account’s mail: its own list, and what covers the whole company. Needs the do-not-mail permission. Permission: `cpaas.suppressions.manage`. */
    public function list(array $query = []): array
    {
        return $this->client->ask('GET', '/v1/suppressions', query: $query);
    }

    /** The same, one by one through every page. */
    public function each(array $query = []): \Generator
    {
        return $this->client->pages('GET', '/v1/suppressions', $query, 'id');
    }

    /** Put up to 500 addresses on it. All or none: one that is not an address refuses the request. With a test key it is checked and nothing changes. Permission: `cpaas.suppressions.manage`. */
    public function add(array $body): array
    {
        return $this->client->ask('POST', '/v1/suppressions', body: $body);
    }

    /** Take an address off it. The entry of this sub-account for the stream named. A person who reported your mail as spam cannot be taken off. Permission: `cpaas.suppressions.manage`. */
    public function remove(string $address, array $query = []): array
    {
        return $this->client->ask('DELETE', '/v1/suppressions/' . rawurlencode($address), query: $query);
    }
}

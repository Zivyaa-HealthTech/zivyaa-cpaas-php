<?php
// Written by sdks/generate.ts from the API’s own description. Do not edit.
declare(strict_types=1);

namespace Zivyaa\Cpaas\Resource;

use Zivyaa\Cpaas\Client;

final class Messages
{
    public function __construct(private Client $client)
    {
    }

    /** The mail this key’s sub-account sent. The last 45 days, or as far back as your company’s log goes, newest first. A live key sees live mail, a test key test mail. Needs the logs permission. Permission: `cpaas.logs.read`. */
    public function list(array $query = []): array
    {
        return $this->client->ask('GET', '/v1/messages', query: $query);
    }

    /** The same, one by one through every page. */
    public function each(array $query = []): \Generator
    {
        return $this->client->pages('GET', '/v1/messages', $query, 'id');
    }

    /** One mail, with each step of its journey. Permission: `cpaas.logs.read`. */
    public function get(string $id): array
    {
        return $this->client->ask('GET', '/v1/messages/' . rawurlencode($id));
    }
}

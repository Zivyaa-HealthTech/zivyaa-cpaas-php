<?php
// Written by sdks/generate.ts from the API’s own description. Do not edit.
declare(strict_types=1);

namespace Zivyaa\Cpaas\Resource;

use Zivyaa\Cpaas\Client;

final class Usage
{
    public function __construct(private Client $client)
    {
    }

    /** The counts of each day. The days are India’s. A test key’s mail is not counted. Needs the logs permission. Permission: `cpaas.logs.read`. */
    public function get(array $query = []): array
    {
        return $this->client->ask('GET', '/v1/usage', query: $query);
    }
}

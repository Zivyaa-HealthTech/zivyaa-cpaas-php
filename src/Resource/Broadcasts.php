<?php
// Written by sdks/generate.ts from the API’s own description. Do not edit.
declare(strict_types=1);

namespace Zivyaa\Cpaas\Resource;

use Zivyaa\Cpaas\Client;

final class Broadcasts
{
    public function __construct(private Client $client)
    {
    }

    /** Your broadcasts. Newest first. Permission: `cpaas.broadcasts.manage`, of an account key. */
    public function list(array $query = []): array
    {
        return $this->client->ask('GET', '/v1/broadcasts', query: $query);
    }

    /** The same, one by one through every page. */
    public function each(array $query = []): \Generator
    {
        return $this->client->pages('GET', '/v1/broadcasts', $query, 'id');
    }

    /** Write a broadcast. A draft: nothing goes until you send it. `checks` says what is still missing. Permission: `cpaas.broadcasts.manage`, of an account key. */
    public function create(array $body): array
    {
        return $this->client->ask('POST', '/v1/broadcasts', body: $body);
    }

    /** One broadcast, with its checks or its report. Permission: `cpaas.broadcasts.manage`, of an account key. */
    public function get(string $id): array
    {
        return $this->client->ask('GET', '/v1/broadcasts/' . rawurlencode($id));
    }

    /** Change a draft. Give only what changes; `fields` are given whole. Permission: `cpaas.broadcasts.manage`, of an account key. */
    public function update(string $id, array $body = []): array
    {
        return $this->client->ask('PATCH', '/v1/broadcasts/' . rawurlencode($id), body: $body);
    }

    /** Remove a draft. Permission: `cpaas.broadcasts.manage`, of an account key. */
    public function remove(string $id): array
    {
        return $this->client->ask('DELETE', '/v1/broadcasts/' . rawurlencode($id));
    }

    /** Send it, now or at a time. Refused with `conflict`, saying why, when a check stops it. Each contact gets a mail of their own, once. If credit or the day's limit runs out on the way it waits, `waiting_reason` says for what, and goes on by itself; when nothing could go for 3 days it is ended. Permission: `cpaas.broadcasts.manage`, of an account key. */
    public function send(string $id, array $body = []): array
    {
        return $this->client->ask('POST', '/v1/broadcasts/' . rawurlencode($id) . '/send', body: $body);
    }

    /** Take it back, or stop it. A scheduled one is a draft again. One on its way stops: what has gone cannot be called back, and the rest are not sent it. Permission: `cpaas.broadcasts.manage`, of an account key. */
    public function cancel(string $id): array
    {
        return $this->client->ask('POST', '/v1/broadcasts/' . rawurlencode($id) . '/cancel');
    }

    /** Whom it was for, and what became of each. Permission: `cpaas.broadcasts.manage`, of an account key. */
    public function listRecipients(string $id, array $query = []): array
    {
        return $this->client->ask('GET', '/v1/broadcasts/' . rawurlencode($id) . '/recipients', query: $query);
    }

    /** The same, one by one through every page. */
    public function eachRecipients(string $id, array $query = []): \Generator
    {
        return $this->client->pages('GET', '/v1/broadcasts/' . rawurlencode($id) . '/recipients', $query, 'id');
    }
}

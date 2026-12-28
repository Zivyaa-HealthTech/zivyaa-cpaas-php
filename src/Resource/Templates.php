<?php
// Written by sdks/generate.ts from the API’s own description. Do not edit.
declare(strict_types=1);

namespace Zivyaa\Cpaas\Resource;

use Zivyaa\Cpaas\Client;

final class Templates
{
    public function __construct(private Client $client)
    {
    }

    /** Your templates. All of them, by name. Every sub-account can send them. Permission: `cpaas.templates.manage`, of an account key. */
    public function list(): array
    {
        return $this->client->ask('GET', '/v1/email/templates');
    }

    /** Make a template. It is sent only after it is published. Permission: `cpaas.templates.manage`, of an account key. */
    public function create(array $body): array
    {
        return $this->client->ask('POST', '/v1/email/templates', body: $body);
    }

    /** One template, with its words. Permission: `cpaas.templates.manage`, of an account key. */
    public function get(string $id, array $query = []): array
    {
        return $this->client->ask('GET', '/v1/email/templates/' . rawurlencode($id), query: $query);
    }

    /** Write new words. Give all the words: they take the place of those before. They are kept as a version that is not live until you publish it; what is live goes on being sent. Permission: `cpaas.templates.manage`, of an account key. */
    public function update(string $id, array $body): array
    {
        return $this->client->ask('PUT', '/v1/email/templates/' . rawurlencode($id), body: $body);
    }

    /** Remove a template. Mail that names it is refused from then on. Permission: `cpaas.templates.manage`, of an account key. */
    public function remove(string $id): array
    {
        return $this->client->ask('DELETE', '/v1/email/templates/' . rawurlencode($id));
    }

    /** Make a version live. The newest, or an older one again. Permission: `cpaas.templates.manage`, of an account key. */
    public function publish(string $id, array $body = []): array
    {
        return $this->client->ask('POST', '/v1/email/templates/' . rawurlencode($id) . '/publish', body: $body);
    }
}

<?php
// Written by sdks/generate.ts from the API’s own description. Do not edit.
declare(strict_types=1);

namespace Zivyaa\Cpaas\Resource;

use Zivyaa\Cpaas\Client;

final class Contacts
{
    public function __construct(private Client $client)
    {
    }

    /** Your contacts. Newest first. Permission: `cpaas.broadcasts.manage`, of an account key. */
    public function list(array $query = []): array
    {
        return $this->client->ask('GET', '/v1/contacts', query: $query);
    }

    /** The same, one by one through every page. */
    public function each(array $query = []): \Generator
    {
        return $this->client->pages('GET', '/v1/contacts', $query, 'id');
    }

    /** Add a contact. With an address, a WhatsApp number, or both. They have agreed to nothing until you say so with `/consent`. An address or number that is there already is refused with `conflict`: change that contact. Permission: `cpaas.broadcasts.manage`, of an account key. */
    public function create(array $body = []): array
    {
        return $this->client->ask('POST', '/v1/contacts', body: $body);
    }

    /** One contact, with every yes and no. Permission: `cpaas.broadcasts.manage`, of an account key. */
    public function get(string $id): array
    {
        return $this->client->ask('GET', '/v1/contacts/' . rawurlencode($id));
    }

    /** Change a contact. Give only what changes. An address or a number may be added where there is none; one there is never changed. Permission: `cpaas.broadcasts.manage`, of an account key. */
    public function update(string $id, array $body = []): array
    {
        return $this->client->ask('PATCH', '/v1/contacts/' . rawurlencode($id), body: $body);
    }

    /** Remove a contact. With what they agreed to. If they are on the do-not-mail list, they stay on it. Permission: `cpaas.broadcasts.manage`, of an account key. */
    public function remove(string $id): array
    {
        return $this->client->ask('DELETE', '/v1/contacts/' . rawurlencode($id));
    }

    /** Write down a yes or a no. For mail or for WhatsApp, apart. Every change is kept with its time and source. The unsubscribe link in a broadcast writes a no by itself; on WhatsApp, so do Meta’s own “stop offers” setting and your stop words. Permission: `cpaas.broadcasts.manage`, of an account key. */
    public function setConsent(string $id, array $body): array
    {
        return $this->client->ask('POST', '/v1/contacts/' . rawurlencode($id) . '/consent', body: $body);
    }

    /** Your own fields. Permission: `cpaas.broadcasts.manage`, of an account key. */
    public function listFields(): array
    {
        return $this->client->ask('GET', '/v1/contact-fields');
    }

    /** Add a field. Permission: `cpaas.broadcasts.manage`, of an account key. */
    public function createField(array $body): array
    {
        return $this->client->ask('POST', '/v1/contact-fields', body: $body);
    }

    /** Remove a field. With what it held for every contact. Permission: `cpaas.broadcasts.manage`, of an account key. */
    public function removeField(string $key): array
    {
        return $this->client->ask('DELETE', '/v1/contact-fields/' . rawurlencode($key));
    }
}

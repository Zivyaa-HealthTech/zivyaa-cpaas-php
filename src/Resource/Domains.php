<?php
// Written by sdks/generate.ts from the API’s own description. Do not edit.
declare(strict_types=1);

namespace Zivyaa\Cpaas\Resource;

use Zivyaa\Cpaas\Client;

final class Domains
{
    public function __construct(private Client $client)
    {
    }

    /** Your sending domains. By name, A first, each as it was when its DNS was last looked at. Permission: `cpaas.domains.manage`, of an account key. */
    public function list(array $query = []): array
    {
        return $this->client->ask('GET', '/v1/email/domains', query: $query);
    }

    /** The same, one by one through every page. */
    public function each(array $query = []): \Generator
    {
        return $this->client->pages('GET', '/v1/email/domains', $query, 'domain');
    }

    /** Add a domain. The answer names the DNS records its owner must add. Mail can go from it as soon as it is `proven`; add every record, or much of the mail will land in spam. One you have already is answered as it is. A subdomain of a proven domain needs no proof of its own. Permission: `cpaas.domains.manage`, of an account key. */
    public function add(array $body): array
    {
        return $this->client->ask('POST', '/v1/email/domains', body: $body);
    }

    /** One domain, with its records. Permission: `cpaas.domains.manage`, of an account key. */
    public function get(string $domain): array
    {
        return $this->client->ask('GET', '/v1/email/domains/' . rawurlencode($domain));
    }

    /** Remove a domain. Nothing can be sent from it any more. Refused while something else of yours stands on it. Permission: `cpaas.domains.manage`, of an account key. */
    public function remove(string $domain): array
    {
        return $this->client->ask('DELETE', '/v1/email/domains/' . rawurlencode($domain));
    }

    /** Look at its DNS now. DNS changes can take from a few minutes to 48 hours to show. We also look every night, and the `domain.verified` webhook tells you when all is there. Permission: `cpaas.domains.manage`, of an account key. */
    public function verify(string $domain): array
    {
        return $this->client->ask('POST', '/v1/email/domains/' . rawurlencode($domain) . '/verify');
    }
}

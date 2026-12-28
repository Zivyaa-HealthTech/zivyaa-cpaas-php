<?php
// Written by sdks/generate.ts from the API’s own description. Do not edit.
declare(strict_types=1);

namespace Zivyaa\Cpaas\Resource;

use Zivyaa\Cpaas\Client;

final class Verify
{
    public function __construct(private Client $client)
    {
    }

    /** Your services. All of them, by id. A service is how the codes of one app look and behave; every sub-account can send by it. Permission: `cpaas.verify.manage`, of an account key. */
    public function listServices(): array
    {
        return $this->client->ask('GET', '/v1/verify/services');
    }

    /** Make a service. Permission: `cpaas.verify.manage`, of an account key. */
    public function createService(array $body): array
    {
        return $this->client->ask('POST', '/v1/verify/services', body: $body);
    }

    /** One service. Permission: `cpaas.verify.manage`, of an account key. */
    public function getService(string $id): array
    {
        return $this->client->ask('GET', '/v1/verify/services/' . rawurlencode($id));
    }

    /** Change a service. Give only what changes. A code already sent keeps its length, its time and its tries. Permission: `cpaas.verify.manage`, of an account key. */
    public function updateService(string $id, array $body = []): array
    {
        return $this->client->ask('PATCH', '/v1/verify/services/' . rawurlencode($id), body: $body);
    }

    /** Remove a service. Codes it has sent can no longer be checked. Permission: `cpaas.verify.manage`, of an account key. */
    public function removeService(string $id): array
    {
        return $this->client->ask('DELETE', '/v1/verify/services/' . rawurlencode($id));
    }

    /** Send a code. Ask again and, while the last code can still be used, the same one is sent. At most 5 mails for one code, 30 seconds apart; after too many wrong codes the address waits until that code's time is over. On WhatsApp it goes as any WhatsApp message of yours does (`GET /v1/whatsapp/messages` shows it, with the code hidden). Each of these is refused with `limit_reached`, and Retry-After says how long to wait. No Idempotency-Key is needed. The code is never in our answer or in any log. A test key sends nothing: its code is always 424242 (the digits 42 repeated, as long as the service's codes are). Permission: `cpaas.verify.use`. */
    public function send(string $id, array $body): array
    {
        return $this->client->ask('POST', '/v1/verify/' . rawurlencode($id) . '/send', body: $body);
    }

    /** Check what the person typed. Let them in only when `valid` is true. A right code works once. When `status` is `denied`, too many wrong ones were tried. `not_found`: no code is waiting for this address, so ask for a new one. Permission: `cpaas.verify.use`. */
    public function check(string $id, array $body): array
    {
        return $this->client->ask('POST', '/v1/verify/' . rawurlencode($id) . '/check', body: $body);
    }
}

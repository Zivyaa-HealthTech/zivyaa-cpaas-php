<?php
// Written by sdks/generate.ts from the API’s own description. Do not edit.
declare(strict_types=1);

namespace Zivyaa\Cpaas\Resource;

use Zivyaa\Cpaas\Client;

final class Whatsapp
{
    public function __construct(private Client $client)
    {
    }

    /** Send one WhatsApp message. From a connected number of this key’s sub-account. Text, files, Flows and call requests go only within 24 hours of the person’s last message to that number (Meta’s customer service window); at any time, an approved template. The answer is at once: the message waits its turn to go to Meta, and webhooks or GET say what became of it. A live message costs one message of WhatsApp credit, held now, taken once Meta says it was delivered, given back if it fails; without enough the answer is `402`. Needs the WhatsApp permission. Permission: `cpaas.whatsapp.send`. */
    public function send(array $body, ?string $idempotencyKey = null): array
    {
        return $this->client->ask('POST', '/v1/whatsapp/messages', body: $body, once: true, idempotencyKey: $idempotencyKey);
    }

    /** The WhatsApp messages of this key’s sub-account. Sent and received, newest first. A live key sees live ones, a test key test ones. Needs the logs permission. Permission: `cpaas.logs.read`. */
    public function list(array $query = []): array
    {
        return $this->client->ask('GET', '/v1/whatsapp/messages', query: $query);
    }

    /** The same, one by one through every page. */
    public function each(array $query = []): \Generator
    {
        return $this->client->pages('GET', '/v1/whatsapp/messages', $query, 'id');
    }

    /** One WhatsApp message, with each step of its journey. Permission: `cpaas.logs.read`. */
    public function get(string $id): array
    {
        return $this->client->ask('GET', '/v1/whatsapp/messages/' . rawurlencode($id));
    }

    /** The file of a message that came in. A link that works for five minutes. Permission: `cpaas.logs.read`. */
    public function getMedia(string $id): array
    {
        return $this->client->ask('GET', '/v1/whatsapp/messages/' . rawurlencode($id) . '/media');
    }

    /** Show the person "typing…" while you write the answer. On a message the person sent, while the chat’s 24-hour window is open: Meta marks it read (blue ticks) and shows "typing…" for 25 seconds, or until your answer goes. Ask again while you still write. Not a message: nothing is kept or charged. A test key’s is checked and goes nowhere. Needs the WhatsApp permission. Permission: `cpaas.whatsapp.send`. */
    public function showTyping(string $id): array
    {
        return $this->client->ask('POST', '/v1/whatsapp/messages/' . rawurlencode($id) . '/typing');
    }

    /** Your WhatsApp numbers, as Meta rates them. The connected numbers this key may send from, each with Meta’s quality rating (`quality`: GREEN, YELLOW, RED; NA until rated) and Meta’s status of it, read from Meta every hour, and the messaging limit of its WhatsApp account — how many different people it may start chats with in 24 hours (`per_day`; -1: no limit) — with what Meta has restricted. Changes come by the `whatsapp.number.*` and `whatsapp.account.*` webhooks. Needs the logs permission. Permission: `cpaas.logs.read`. */
    public function listNumbers(array $query = []): array
    {
        return $this->client->ask('GET', '/v1/whatsapp/numbers', query: $query);
    }

    /** The WhatsApp templates you may send. Those of the WhatsApp accounts of this key’s numbers, by name — all of them (Meta allows 250 an account). `fill` says what a send must give for each. Meta’s changes come by the `whatsapp.template.*` webhooks. Needs the logs permission. Permission: `cpaas.logs.read`. */
    public function listTemplates(array $query = []): array
    {
        return $this->client->ask('GET', '/v1/whatsapp/templates', query: $query);
    }

    /** One WhatsApp template. Permission: `cpaas.logs.read`. */
    public function getTemplate(string $id): array
    {
        return $this->client->ask('GET', '/v1/whatsapp/templates/' . rawurlencode($id));
    }

    /** A WhatsApp template’s days: sent, delivered, read, clicks, cost. As Meta counts them (UTC days), copied every night and kept 400 days. Meta counts reads and clicks for 7 days after a message, so the last week still moves. Empty until your company turns template analytics on for the WhatsApp account in the console (Templates). `cost` is in `currency`, the WhatsApp account’s. Needs the logs permission. Permission: `cpaas.logs.read`. */
    public function templateAnalytics(string $id, array $query = []): array
    {
        return $this->client->ask('GET', '/v1/whatsapp/templates/' . rawurlencode($id) . '/analytics', query: $query);
    }

    /** Your WhatsApp Flows. The Flows of the WhatsApp accounts of this key’s numbers, by name. Only a PUBLISHED one is sent (type `flow`, or a template’s Flow button). Made, changed and published in the CPaaS console (WhatsApp → Flows); Meta’s changes come by the `whatsapp.flow.*` webhooks. Needs the logs permission. Permission: `cpaas.logs.read`. */
    public function listFlows(array $query = []): array
    {
        return $this->client->ask('GET', '/v1/whatsapp/flows', query: $query);
    }

    /** One WhatsApp Flow. Permission: `cpaas.logs.read`. */
    public function getFlow(string $id): array
    {
        return $this->client->ask('GET', '/v1/whatsapp/flows/' . rawurlencode($id));
    }

    /** The orders your WhatsApp numbers sent. Each order sent (type `order`, or a template with a Review and Pay button), newest first, with its status and its payment as last known. The money goes from the person to your own payment gateway account, never through Zivyaa. A test key keeps no orders. Needs the logs permission. Permission: `cpaas.logs.read`. */
    public function listOrders(array $query = []): array
    {
        return $this->client->ask('GET', '/v1/whatsapp/orders', query: $query);
    }

    /** The same, one by one through every page. */
    public function eachOrders(array $query = []): \Generator
    {
        return $this->client->pages('GET', '/v1/whatsapp/orders', $query, 'id');
    }

    /** One WhatsApp order, its payment asked of Meta. By its `id` or your `reference_id`. An order paid through a payment configuration has its payment asked of Meta’s lookup as well (Meta: never trust the webhook alone). An order paid by your UPI link: your gateway tells you the payment; WhatsApp does not. Needs the logs permission. Permission: `cpaas.logs.read`. */
    public function getOrder(string $id): array
    {
        return $this->client->ask('GET', '/v1/whatsapp/orders/' . rawurlencode($id));
    }

    /** Move a WhatsApp order: processing, shipped, completed, canceled. Meta’s order status message: the person sees it on the order in WhatsApp. From pending to any; completed and canceled are its end; a paid order is refunded, not canceled. Needs the WhatsApp permission. Permission: `cpaas.whatsapp.send`. */
    public function moveOrder(string $id, array $body): array
    {
        return $this->client->ask('POST', '/v1/whatsapp/orders/' . rawurlencode($id) . '/status', body: $body);
    }

    /** Your WhatsApp payment configurations. Your payment gateway accounts linked to the WhatsApp accounts of this key’s numbers (Meta’s payment configurations), by name — what `order.payment.configuration` names. Linked in the CPaaS console (WhatsApp → Payments); Meta’s changes come by `whatsapp.payment_configuration.updated`. Needs the logs permission. Permission: `cpaas.logs.read`. */
    public function listPaymentConfigurations(array $query = []): array
    {
        return $this->client->ask('GET', '/v1/whatsapp/payment-configurations', query: $query);
    }

    /** Your WhatsApp catalogues. The catalogues connected to the WhatsApp accounts of this key’s numbers, by Meta’s id — what `product.catalog_id` and `product_list.catalog_id` name. The products themselves are in your catalogue at Meta (Commerce Manager). Added in the CPaaS console (WhatsApp → Catalogue). Needs the logs permission. Permission: `cpaas.logs.read`. */
    public function listCatalogs(array $query = []): array
    {
        return $this->client->ask('GET', '/v1/whatsapp/catalogs', query: $query);
    }

    /** The carts people sent from your catalogue. Each cart a person sent from your catalogue on WhatsApp (Meta’s `order` message), newest first; each also comes by `whatsapp.cart.received`. Answer one with an order to pay for (type `order`). Needs the logs permission. Permission: `cpaas.logs.read`. */
    public function listCarts(array $query = []): array
    {
        return $this->client->ask('GET', '/v1/whatsapp/carts', query: $query);
    }

    /** The same, one by one through every page. */
    public function eachCarts(array $query = []): \Generator
    {
        return $this->client->pages('GET', '/v1/whatsapp/carts', $query, 'id');
    }

    /** What Meta counted and charged for your WhatsApp accounts, by day. Meta’s pricing analytics for the WhatsApp accounts of the key’s sub-account, copied every night and kept 400 days: messages and `cost` by UTC day, country, pricing category (marketing, utility, authentication, service …) and type (`regular` is charged; `free_customer_service`, `free_entry_point` are not). `cost` is Meta’s approximate figure in `currency`, the WhatsApp account’s; null for an account on a Solution Partner’s credit line, for which Meta gives none. Days after `settled_through` may still move. Needs the logs permission. Permission: `cpaas.logs.read`. */
    public function costs(array $query = []): array
    {
        return $this->client->ask('GET', '/v1/whatsapp/costs', query: $query);
    }
}

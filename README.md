# Zivyaa CPaaS for PHP

Email and WhatsApp from your own server. PHP 8.1 or newer, with its own curl.

```bash
composer require zivyaa/cpaas
```

## Send a mail

```php
use Zivyaa\Cpaas\Client;
use Zivyaa\Cpaas\ZivyaaException;

$zivyaa = new Client(getenv('ZIVYAA_KEY'));

try {
    $mail = $zivyaa->email->send([
        'from' => 'Meri Dukaan <bills@meridukaan.example>',
        'to' => 'asha@example.in',
        'subject' => 'Your bill 1042',
        'html' => '<p>Thank you, Asha.</p>',
    ], 'bill/1042');
} catch (ZivyaaException $e) {
    if ($e->errorCode === 'domain_not_proven') { /* … */ }
    throw $e;
}
```

PHP cannot tell an empty list from an empty object: write `new \stdClass()` for an empty object inside a body.

An answer is the API's own JSON, as an array. Every request and field: <https://cpaas.zivyaa.in/docs/api>.

## What it does for you

- **Never twice.** Each send carries an `Idempotency-Key`, the same on every try. Give your own (such as `bill/1042`) and even your app starting again does not send it twice.
- **Asks again** after 429 and 503 when the API says how long to wait, and after a lost line or a 5xx when that is safe (reading, and sending). Twice at most, and never after a wait of more than a minute.
- **Says what is wrong**: `ZivyaaException` has the `status`, the `errorCode`, the `detail`, the `errors` by field, how long to wait and the request's id.

## Lists

```php
foreach ($zivyaa->messages->each(['status' => 'bounced']) as $mail) echo $mail['id'], ' ', $mail['subject'], PHP_EOL;
```

`list` gives one page; `each` goes through all of them.

## Webhooks

```php
$event = Client::webhookEvent(file_get_contents('php://input'), getallheaders(), getenv('ZIVYAA_WEBHOOK_SECRET')); // throws if it is not ours
if ($event['type'] === 'email.bounced') mark_bad($event['data']['to']);
http_response_code(204);
```

Use the request's body exactly as it came, before any JSON parsing.

<?php
declare(strict_types=1);

namespace Zivyaa\Cpaas;

/**
 * Zivyaa CPaaS for PHP: email and WhatsApp from your own server. Needs only PHP's own curl.
 *   $zivyaa = new Client(getenv('ZIVYAA_KEY'));
 *   $zivyaa->email->send(['from' => 'bills@yourdomain.in', 'to' => 'asha@example.in', 'subject' => 'Your bill', 'html' => '<p>Thank you.</p>']);
 */
final class Client
{
    public const VERSION = '0.1.0';
    /** A longer wait than this is yours to decide on: the refusal is given to you, with retryAfter. */
    private const LONGEST_WAIT = 60;

    public readonly Resource\Email $email;
    public readonly Resource\Messages $messages;
    public readonly Resource\Usage $usage;
    public readonly Resource\Contacts $contacts;
    public readonly Resource\Segments $segments;
    public readonly Resource\Broadcasts $broadcasts;
    public readonly Resource\Suppressions $suppressions;
    public readonly Resource\Webhooks $webhooks;
    public readonly Resource\Subaccounts $subaccounts;
    public readonly Resource\Keys $keys;
    public readonly Resource\Domains $domains;
    public readonly Resource\Templates $templates;
    public readonly Resource\Verify $verify;
    public readonly Resource\Whatsapp $whatsapp;
    private string $key;
    private string $baseUrl;

    public function __construct(#[\SensitiveParameter] ?string $key = null, string $baseUrl = 'https://cpaas-api.zivyaa.in', private float $timeout = 30, private int $retries = 2)
    {
        $this->key = $key ?: (getenv('ZIVYAA_KEY') ?: throw new \InvalidArgumentException('Give your API key: new Client($key), or ZIVYAA_KEY in the environment.'));
        $this->baseUrl = rtrim($baseUrl, '/');
        $this->email = new Resource\Email($this);
        $this->messages = new Resource\Messages($this);
        $this->usage = new Resource\Usage($this);
        $this->contacts = new Resource\Contacts($this);
        $this->segments = new Resource\Segments($this);
        $this->broadcasts = new Resource\Broadcasts($this);
        $this->suppressions = new Resource\Suppressions($this);
        $this->webhooks = new Resource\Webhooks($this);
        $this->subaccounts = new Resource\Subaccounts($this);
        $this->keys = new Resource\Keys($this);
        $this->domains = new Resource\Domains($this);
        $this->templates = new Resource\Templates($this);
        $this->verify = new Resource\Verify($this);
        $this->whatsapp = new Resource\Whatsapp($this);
    }

    /** @internal One request, asked again where that is safe. */
    public function ask(string $method, string $path, ?array $body = null, array $query = [], bool $once = false, ?string $idempotencyKey = null): array
    {
        $headers = ["Authorization: Bearer {$this->key}", 'Accept: application/json', 'User-Agent: zivyaa-php/' . self::VERSION, 'Expect:'];
        if ($body !== null) $headers[] = 'Content-Type: application/json';
        // The same name on every try, so that what was accepted is never sent twice.
        if ($once) $headers[] = 'Idempotency-Key: ' . ($idempotencyKey ?? bin2hex(random_bytes(16)));
        $words = array_map(static fn ($v) => is_bool($v) ? ($v ? 'true' : 'false') : ($v instanceof \DateTimeInterface ? $v->format(DATE_ATOM) : (string) $v), array_filter($query, static fn ($v) => $v !== null));
        $url = $this->baseUrl . $path . ($words ? '?' . http_build_query($words) : '');
        $data = $body === null ? null : json_encode($body ?: new \stdClass(), JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION);
        $safe = $method === 'GET' || $once;
        for ($tried = 0; ; $tried++) {
            [$answer, $refused] = $this->once($method, $url, $headers, $data);
            if ($refused === null) return $answer;
            $status = $refused->status;
            $again = $status === 429 || ($status === 503 && $refused->retryAfter !== null) || ($safe && ($status === 0 || $status >= 500 || $refused->errorCode === 'request_in_progress'));
            if (!$again || $tried >= $this->retries || ($refused->retryAfter ?? 0) > self::LONGEST_WAIT) throw $refused;
            usleep((int) (1_000_000 * ($refused->retryAfter ?? 0.5 * 2 ** $tried * (0.5 + random_int(0, 500) / 1000))));
        }
    }

    /** @return array{0: ?array, 1: ?ZivyaaException} */
    private function once(string $method, string $url, array $headers, ?string $data): array
    {
        $said = [];
        $call = curl_init($url);
        curl_setopt_array($call, [CURLOPT_CUSTOMREQUEST => $method, CURLOPT_HTTPHEADER => $headers, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT_MS => (int) ($this->timeout * 1000),
            CURLOPT_HEADERFUNCTION => static function ($_, string $line) use (&$said): int {
                if (str_contains($line, ':')) { [$k, $v] = explode(':', $line, 2); $said[strtolower(trim($k))] = trim($v); }
                return strlen($line);
            }] + ($data === null ? [] : [CURLOPT_POSTFIELDS => $data]));
        $text = curl_exec($call);
        if ($text === false) return [null, new ZivyaaException('no_answer', 'The API could not be reached, or did not answer in time: ' . curl_error($call))];
        $status = curl_getinfo($call, CURLINFO_RESPONSE_CODE);
        $answer = json_decode($text, true);
        if ($status >= 200 && $status < 300 && is_array($answer)) return [$answer, null];
        $wait = $said['retry-after'] ?? '';
        return [null, new ZivyaaException($answer['code'] ?? "http_$status", $answer['detail'] ?? 'The answer was not from the API.', $status, $answer['errors'] ?? [], ctype_digit($wait) ? (int) $wait : null, $said['x-request-id'] ?? null)];
    }

    /** @internal Every line of a list, page by page. */
    public function pages(string $method, string $path, array $query, string $cursor): \Generator
    {
        do {
            $page = $this->ask($method, $path, query: $query);
            foreach ($page['data'] as $line) yield $line;
            if ($page['data']) $query['after'] = end($page['data'])[$cursor];
        } while ($page['has_more'] && $page['data']);
    }

    /**
     * The event in a webhook call, once it is shown to be ours: Client::webhookEvent(file_get_contents('php://input'), getallheaders(), $secret).
     * Throws a ZivyaaException with the code `bad_signature` for anything else.
     */
    public static function webhookEvent(string $body, array $headers, #[\SensitiveParameter] string $secret): array
    {
        $h = array_change_key_case($headers);
        $at = (string) ($h['webhook-timestamp'] ?? '');
        $right = 'v1,' . base64_encode(hash_hmac('sha256', ($h['webhook-id'] ?? '') . ".$at.$body", (string) base64_decode(preg_replace('/^whsec_/', '', $secret)), true));
        $ours = false;
        foreach (explode(' ', (string) ($h['webhook-signature'] ?? '')) as $one) $ours = hash_equals($right, $one) || $ours;
        // Older than five minutes: a call someone recorded and sends again.
        if (!$ours || !ctype_digit($at) || abs(time() - (int) $at) > 300) throw new ZivyaaException('bad_signature', 'This call was not signed by Zivyaa with this secret, or is too old.');
        return json_decode($body, true, flags: JSON_THROW_ON_ERROR);
    }
}

<?php
declare(strict_types=1);

namespace Zivyaa\Cpaas;

/** The API refused, or could not be reached (status 0). `errorCode` is for your program, `detail` for a person. */
final class ZivyaaException extends \RuntimeException
{
    public function __construct(
        public readonly string $errorCode,
        public readonly string $detail,
        public readonly int $status = 0,
        /** @var list<array{pointer: string, detail: string}> */
        public readonly array $errors = [],
        /** Seconds to wait before asking again, when the API said so. */
        public readonly ?int $retryAfter = null,
        /** Tell us this when you write to us about a request. */
        public readonly ?string $requestId = null,
    ) {
        parent::__construct("$errorCode: $detail", $status);
    }
}

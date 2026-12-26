<?php

namespace GarchiCMS\Exceptions;

/**
 * The API refused a request. The message is the API's own.
 */
class GarchiAPIException extends \Exception {
    private int $status;
    /** @var array<string, mixed> */
    private array $body;

    /**
     * @param array<string, mixed> $body The response body.
     */
    public function __construct(string $message, int $status, array $body = [], ?\Throwable $previous = null) {
        parent::__construct($message, $status, $previous);
        $this->status = $status;
        $this->body = $body;
    }

    /** The HTTP status, such as 422 for values that do not fit or 429 for too many requests. */
    public function getStatus(): int {
        return $this->status;
    }

    /**
     * What is wrong, by field. "limit" means the plan's allowance is used up.
     *
     * @return array<string, string[]>
     */
    public function getErrors(): array {
        return is_array($this->body['errors'] ?? null) ? $this->body['errors'] : [];
    }

    /**
     * The whole response body, such as `plan_limit` with the numbers behind a reached allowance.
     *
     * @return array<string, mixed>
     */
    public function getBody(): array {
        return $this->body;
    }
}

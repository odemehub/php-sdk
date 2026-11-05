<?php

declare(strict_types=1);

namespace Gurmehub\Odemehub;

use Gurmehub\Odemehub\Exception\AuthenticationException;
use Gurmehub\Odemehub\Exception\ForbiddenException;
use Gurmehub\Odemehub\Exception\NotFoundException;
use Gurmehub\Odemehub\Exception\RateLimitException;
use Gurmehub\Odemehub\Exception\SignatureException;
use Gurmehub\Odemehub\Exception\TransportException;
use Gurmehub\Odemehub\Exception\UnexpectedResponseException;
use Gurmehub\Odemehub\Exception\ValidationException;
use GuzzleHttp\ClientInterface;
use GuzzleHttp\Exception\GuzzleException;
use JsonException;
use Psr\Http\Message\ResponseInterface;

/**
 * How a message goes to ödemehub and its answer comes back, the same for
 * a team's gateway and for a partner's own endpoints: signed with one
 * secret on the way out, checked against the same secret on the way back.
 * Only the address and the credential pair differ between the two.
 *
 * @internal Used by `Client` and `PartnerClient`; not part of the public API.
 */
final readonly class Transport
{
    public function __construct(
        private ClientInterface $http,
        private Signature $signature,
        private string $apiKey,
    ) {}

    /**
     * Sign what is being asked for, hand it over and read the answer back.
     * The body is signed exactly as it is sent, character for character,
     * so it is written once and used for both.
     *
     * @param  string  $path  The path as it is signed: with its leading slash and nothing in front of it.
     * @param  string  $url  The full address the path is reached at.
     * @return array<string, mixed>
     */
    public function send(Request\Message $message, string $path, string $url): array
    {
        $method = $message->method();
        $body = $this->encode($message);

        $headers = [
            Options::API_KEY_HEADER => $this->apiKey,
            ...$this->signature->headers($method, $path, $body),
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ];

        try {
            $response = $this->http->request($method, $url, [
                'headers' => $headers,
                'body' => $body,
                'http_errors' => false,
            ]);
        } catch (GuzzleException $exception) {
            throw new TransportException('Ödeme geçidine ulaşılamadı: '.$exception->getMessage(), previous: $exception);
        }

        return $this->read($response, $method, $path);
    }

    /**
     * Read a body the signature has already vouched for.
     *
     * @return array<string, mixed>
     */
    public function decode(string $payload, int $status): array
    {
        $body = json_decode($payload, true);

        if (! is_array($body)) {
            throw new UnexpectedResponseException("Ödeme geçidi {$status} durumuyla okunamayan bir yanıt döndü.", $status);
        }

        return $body;
    }

    /**
     * The body, written once. A body with nothing in it — asking after the
     * latest records — is still an object, never an empty list.
     */
    private function encode(Request\Message $message): string
    {
        $body = $message->toArray();

        try {
            return json_encode($body === [] ? new \stdClass : $body, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
        } catch (JsonException $exception) {
            throw new UnexpectedResponseException('İstek gövdesi JSON olarak yazılamadı: '.$exception->getMessage(), 0);
        }
    }

    /**
     * Read the answer. An outcome is answered with 200 and signed, however
     * the payment itself turned out: a payment the provider declined is an
     * outcome like any other and comes back rather than being raised. The
     * signature is checked over the method and path of the request and
     * the answer's own moment and body.
     *
     * Anything else is a refusal — the request never became a payment — and
     * the status says which kind. The gateway signs some of those too, but
     * a signature does not make a refusal an outcome, so the status is read
     * first.
     *
     * @return array<string, mixed>
     */
    private function read(ResponseInterface $response, string $method, string $path): array
    {
        $status = $response->getStatusCode();
        $payload = (string) $response->getBody();

        if ($status === 200) {
            $verified = $this->signature->verify(
                $method,
                $path,
                $payload,
                $this->header($response, Signature::TIMESTAMP_HEADER),
                $this->header($response, Signature::HEADER),
            );

            if (! $verified) {
                throw new SignatureException('Yanıtın imzası doğrulanamadı; yanıt ödeme geçidinden gelmemiş olabilir.');
            }

            return $this->decode($payload, $status);
        }

        [$message, $errors] = $this->refusal($payload);

        throw match ($status) {
            401 => new AuthenticationException($message),
            403 => new ForbiddenException($message),
            404 => new NotFoundException($message),
            422 => new ValidationException($message, $errors),
            429 => new RateLimitException($message, $this->retryAfter($response)),
            default => new UnexpectedResponseException($message, $status),
        };
    }

    /**
     * A header, or nothing when the answer did not carry it.
     */
    private function header(ResponseInterface $response, string $name): ?string
    {
        $value = $response->getHeaderLine($name);

        return $value === '' ? null : $value;
    }

    /**
     * How long the gateway asked to wait before trying again, in seconds.
     */
    private function retryAfter(ResponseInterface $response): ?int
    {
        $value = $this->header($response, 'Retry-After');

        return $value !== null && preg_match('/^[0-9]+$/', $value) === 1 ? (int) $value : null;
    }

    /**
     * What a refusal says. The gateway answers in the one shape it answers
     * everything in, so what went wrong and which fields it was about are
     * found under `result`; an answer that never reached it, such as one
     * from a proxy in front of it, may say it under `message`.
     *
     * @return array{0: string, 1: array<string, list<string>>}
     */
    private function refusal(string $payload): array
    {
        $body = json_decode($payload, true);
        $result = is_array($body) && is_array($body['result'] ?? null) ? $body['result'] : [];

        $message = match (true) {
            is_string($result['message'] ?? null) => $result['message'],
            is_array($body) && is_string($body['message'] ?? null) => $body['message'],
            default => 'Ödeme geçidi isteği reddetti.',
        };

        $errors = match (true) {
            is_array($result['errors'] ?? null) => $result['errors'],
            is_array($body) && is_array($body['errors'] ?? null) => $body['errors'],
            default => [],
        };

        return [$message, $errors];
    }
}

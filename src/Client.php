<?php
declare(strict_types=1);

namespace RusWallet\Sdk;

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Exception\BadResponseException;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\GuzzleException;
use Psr\Http\Client\ClientInterface;
use RusWallet\Sdk\DTO\CreateApplicationRequest;
use RusWallet\Sdk\DTO\CreateApplicationResponse;
use RusWallet\Sdk\Exception\ApiException;
use RusWallet\Sdk\Exception\AuthenticationException;
use RusWallet\Sdk\Exception\RusWalletException;
use RusWallet\Sdk\Exception\ValidationException;

final class Client
{
    public const SDK_VERSION = '0.1.0';

    private readonly ClientInterface $http;

    public function __construct(
        private readonly string $apiKey,
        private readonly string $baseUrl = 'https://api.ruswallet.example',
        ?ClientInterface $http = null,
        private readonly float $timeout = 30.0,
    ) {
        if ($this->apiKey === '') {
            throw new RusWalletException('API key is required.');
        }

        $this->http = $http ?? new GuzzleClient([
            'base_uri' => rtrim($this->baseUrl, '/') . '/',
            'timeout' => $this->timeout,
            'http_errors' => false,
        ]);
    }

    public function createApplication(CreateApplicationRequest $request): CreateApplicationResponse
    {
        $payload = $this->request('POST', 'api/v1/applications', $request->jsonSerialize());

        return CreateApplicationResponse::fromArray($payload);
    }

    /**
     * @return array<string, mixed>
     */
    public function getApplication(string $uuid): array
    {
        return $this->request('GET', 'api/v1/applications/' . $uuid);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function listStatuses(): array
    {
        $payload = $this->request('GET', 'api/v1/statuses');

        return $payload['data'] ?? $payload;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function listPoints(): array
    {
        $payload = $this->request('GET', 'api/v1/points');

        return $payload['data'] ?? $payload;
    }

    /**
     * @param array<string, mixed>|null $body
     * @return array<string, mixed>
     */
    private function request(string $method, string $path, ?array $body = null): array
    {
        $options = [
            'headers' => [
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Accept' => 'application/json',
                'User-Agent' => 'ruswallet-php-sdk/' . self::SDK_VERSION,
            ],
        ];

        if ($body !== null) {
            $options['json'] = $body;
            $options['headers']['Content-Type'] = 'application/json';
        }

        try {
            /** @var \Psr\Http\Message\ResponseInterface $response */
            $response = $this->http->request($method, ltrim($path, '/'), $options);
        } catch (ConnectException $e) {
            throw new RusWalletException('Connection error: ' . $e->getMessage(), 0, $e);
        } catch (BadResponseException $e) {
            $response = $e->getResponse();
        } catch (GuzzleException $e) {
            throw new RusWalletException($e->getMessage(), 0, $e);
        }

        $status = $response->getStatusCode();
        $raw = (string) $response->getBody();
        $decoded = $raw === '' ? [] : json_decode($raw, true);

        if (!is_array($decoded)) {
            throw new ApiException('Invalid JSON response from RusWallet API.', $status, []);
        }

        if ($status >= 200 && $status < 300) {
            return $decoded;
        }

        $message = $decoded['message'] ?? 'RusWallet API error.';

        if ($status === 401 || $status === 403) {
            throw new AuthenticationException($message);
        }

        if ($status === 422) {
            throw new ValidationException($message, $decoded['errors'] ?? []);
        }

        throw new ApiException($message, $status, $decoded, $decoded['errors'] ?? []);
    }
}

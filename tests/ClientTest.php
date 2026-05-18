<?php
declare(strict_types=1);

namespace RusWallet\Sdk\Tests;

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;
use RusWallet\Sdk\Client;
use RusWallet\Sdk\DTO\CreateApplicationRequest;
use RusWallet\Sdk\DTO\Item;
use RusWallet\Sdk\Enums\ApplicationStatus;
use RusWallet\Sdk\Enums\CreditType;
use RusWallet\Sdk\Enums\ItemType;
use RusWallet\Sdk\Exception\AuthenticationException;
use RusWallet\Sdk\Exception\ValidationException;

final class ClientTest extends TestCase
{
    public function test_create_application_returns_dto_with_customer_form_url(): void
    {
        $mock = new MockHandler([
            new Response(201, [], json_encode([
                'data' => [
                    'id' => '11111111-2222-3333-4444-555555555555',
                    'order_id' => 'SHOP-1',
                    'status' => 'draft',
                ],
                'customer_form_url' => 'https://ruswallet/checkout/11111111-2222-3333-4444-555555555555',
            ], JSON_THROW_ON_ERROR)),
        ]);
        $client = $this->makeClient($mock);

        $response = $client->createApplication(new CreateApplicationRequest(
            orderId: 'SHOP-1',
            items: [new Item('iPhone', 100.0, 1, ItemType::Product)],
            creditTypes: [CreditType::Classic],
            formSuccessUrl: 'https://shop/ok',
        ));

        self::assertSame(ApplicationStatus::Draft, $response->status);
        self::assertSame('https://ruswallet/checkout/11111111-2222-3333-4444-555555555555', $response->redirectUrl());
    }

    public function test_authentication_error(): void
    {
        $mock = new MockHandler([
            new Response(401, [], json_encode(['message' => 'Invalid API key.'], JSON_THROW_ON_ERROR)),
        ]);
        $client = $this->makeClient($mock);

        $this->expectException(AuthenticationException::class);
        $client->listStatuses();
    }

    public function test_validation_error(): void
    {
        $mock = new MockHandler([
            new Response(422, [], json_encode([
                'message' => 'The given data was invalid.',
                'errors' => ['order_id' => ['The order id field is required.']],
            ], JSON_THROW_ON_ERROR)),
        ]);
        $client = $this->makeClient($mock);

        try {
            $client->createApplication(new CreateApplicationRequest(
                orderId: '',
                items: [new Item('x', 1.0)],
                creditTypes: [CreditType::Classic],
                formSuccessUrl: 'https://shop/ok',
            ));
            self::fail('Expected ValidationException.');
        } catch (ValidationException $e) {
            self::assertSame(['order_id' => ['The order id field is required.']], $e->errors);
        }
    }

    private function makeClient(MockHandler $mock): Client
    {
        $stack = HandlerStack::create($mock);
        $guzzle = new GuzzleClient(['handler' => $stack, 'http_errors' => false]);

        return new Client(apiKey: 'pk_test', baseUrl: 'https://api.test', http: $guzzle);
    }
}

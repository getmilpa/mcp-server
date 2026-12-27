<?php

/**
 * This file is part of Milpa McpServer — the Model Context Protocol (MCP) transport core
 * of the Milpa PHP framework.
 *
 * (c) Rodrigo Vicente - TeamX Agency — https://teamx.agency <hola@teamx.agency>
 *
 * @license Apache-2.0
 *
 * @link    https://github.com/getmilpa/mcp-server
 */

declare(strict_types=1);

namespace Milpa\McpServer\Tests;

use Milpa\Events\InterceptionSlot;
use Milpa\McpServer\Events\McpServerEvents;
use Milpa\McpServer\JsonRpcService;
use Milpa\ToolRuntime\Contracts\ToolContext;
use Milpa\ToolRuntime\Events\ToolRuntimeEvents;
use Milpa\ToolRuntime\RateLimiting\InMemoryRateLimiter;
use Milpa\ToolRuntime\ToolRegistry;
use Milpa\ToolRuntime\ToolResult;
use Milpa\ValueObjects\Tooling\ToolOptions;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

/**
 * A `tools/call` can fail in three places, and a client that mixes them up reads «not found» as a broken tool, or a
 * refused call as an empty answer. Every answer belongs to exactly one layer, and the outer layer always speaks first.
 *
 * {@see self::layer()} is the reading the README asks of a client, so what is tested is that reading and not only ours.
 */
final class ErrorLayerPrecedenceTest extends TestCase
{
    private const array SCHEMA = [
        'type' => 'object',
        'properties' => ['item' => ['type' => 'string']],
        'required' => ['item'],
        'additionalProperties' => false,
    ];

    private RecordingTestDispatcher $dispatcher;

    private ToolRegistry $registry;

    private JsonRpcService $service;

    /** @var list<string> the items the tool was really run with */
    private array $ran = [];

    protected function setUp(): void
    {
        $this->dispatcher = new RecordingTestDispatcher();
        $this->registry = new ToolRegistry(new NullLogger(), $this->dispatcher);
        $this->service = new JsonRpcService($this->registry, $this->dispatcher);
        $this->registry->register('find', 'Find one item', self::SCHEMA, function (array $args): array {
            $this->ran[] = $args['item'];

            return match ($args['item']) {
                'broken' => throw new \RuntimeException('the store is gone'),
                'A' => ['ok' => true, 'item' => 'A'],
                default => ['ok' => false, 'error' => 'not_found'],
            };
        }, new ToolOptions(scopes: ['items:read']));
        $this->registry->register('ping', 'Take nothing', ['type' => 'object', 'properties' => []], function (): string {
            $this->ran[] = 'ping';

            return 'pong';
        });
    }

    /**
     * What a client does with an answer, from the outside in.
     *
     * @param array<string, mixed>|null $response
     *
     * @return array{'protocol', int}|array{'tool', string|null}|array{'domain', mixed}
     */
    private static function layer(?array $response): array
    {
        self::assertNotNull($response);
        if (\array_key_exists('error', $response)) {
            self::assertArrayNotHasKey('result', $response, 'JSON-RPC: one of the two, never both');

            return ['protocol', $response['error']['code']];
        }
        $said = json_decode($response['result']['content'][0]['text'], true, 512, \JSON_THROW_ON_ERROR);
        if (($response['result']['isError'] ?? false) === true) {
            self::assertFalse($said['success']);
            self::assertNotSame('', (string) $said['error']);

            return ['tool', $said['meta']['code'] ?? null];
        }
        self::assertArrayNotHasKey('isError', $response['result'], 'an answer does not carry the mark, not even as false');
        self::assertTrue($said['success']);

        return ['domain', $said['data']];
    }

    /**
     * @param array<string, mixed> $params
     *
     * @return array<string, mixed>|null
     */
    private function call(array $params, ?ToolContext $as = null): ?array
    {
        return $this->service->handle(
            ['jsonrpc' => '2.0', 'method' => 'tools/call', 'params' => $params, 'id' => 7],
            $as ?? new ToolContext(principal: 'someone', channel: 'mcp', scopes: ['items:read']),
        );
    }

    /** @return iterable<string, array{array<string, mixed>, int}> */
    public static function requestsThatAreNotUnderstood(): iterable
    {
        $call = ['jsonrpc' => '2.0', 'method' => 'tools/call', 'id' => 7];

        yield 'another version of the protocol' => [['jsonrpc' => '1.0'] + $call, -32600];
        yield 'an unknown method' => [['method' => 'tools/run'] + $call, -32601];
        yield 'no method' => [['method' => null] + $call, -32601];
        yield 'no params' => [$call, -32602];
        yield 'no name' => [$call + ['params' => ['arguments' => ['item' => 'A']]], -32602];
        yield 'an empty name' => [$call + ['params' => ['name' => '', 'arguments' => ['item' => 'A']]], -32602];
        yield 'a name that is not text' => [$call + ['params' => ['name' => 7]], -32602];
        yield 'a tool this server does not offer' => [$call + ['params' => ['name' => 'lose', 'arguments' => ['item' => 'A']]], -32602];
    }

    /** @param array<string, mixed> $request */
    #[DataProvider('requestsThatAreNotUnderstood')]
    public function testARequestThatIsNotUnderstoodIsAProtocolErrorAndRunsNothing(array $request, int $code): void
    {
        self::assertSame(['protocol', $code], self::layer($this->service->handle($request)));
        self::assertSame([], $this->ran);
    }

    /** @return iterable<string, array{mixed}> */
    public static function argumentsThatAreNotAnObject(): iterable
    {
        yield 'text' => ['A'];
        yield 'empty text' => [''];
        yield 'a number' => [123];
        yield 'zero' => [0];
        yield 'a fraction' => [1.5];
        yield 'true' => [true];
        yield 'false' => [false];
        yield 'a list' => [[1, 2]];
        yield 'a list of objects' => [[['item' => 'A']]];
    }

    /** They used to become «no arguments», so a tool that needs none ran for a call nobody had written. */
    #[DataProvider('argumentsThatAreNotAnObject')]
    public function testArgumentsThatAreNotAnObjectAreAProtocolErrorAndRunNothing(mixed $arguments): void
    {
        $response = $this->call(['name' => 'ping', 'arguments' => $arguments]);

        self::assertSame(['protocol', -32602], self::layer($response));
        self::assertSame(['jsonrpc' => '2.0', 'error' => ['code' => -32602, 'message' => 'Invalid params: "arguments" must be an object'], 'id' => 7], $response);
        self::assertSame([], $this->ran);
    }

    /** @return iterable<string, array{array<string, mixed>}> */
    public static function waysToGiveNoArguments(): iterable
    {
        yield 'absent, which MCP allows' => [[]];
        yield 'null' => [['arguments' => null]];
        yield 'an empty object, which PHP decodes as an empty array' => [['arguments' => json_decode('{}', true)]];
    }

    /** @param array<string, mixed> $arguments */
    #[DataProvider('waysToGiveNoArguments')]
    public function testNoArgumentsIsNotAMalformedCall(array $arguments): void
    {
        self::assertSame(['domain', 'pong'], self::layer($this->call(['name' => 'ping'] + $arguments)));
        self::assertSame(['ping'], $this->ran);
    }

    public function testACallTheEngineRefusesIsAToolFailureWithItsCode(): void
    {
        $nobody = new ToolContext(principal: 'someone', channel: 'mcp', scopes: []);

        self::assertSame(['tool', ToolResult::VALIDATION_ERROR], self::layer($this->call(['name' => 'find', 'arguments' => []])));
        self::assertSame(['tool', ToolResult::VALIDATION_ERROR], self::layer($this->call(['name' => 'find', 'arguments' => ['item' => 7]])));
        self::assertSame(['tool', ToolResult::FORBIDDEN], self::layer($this->call(['name' => 'find', 'arguments' => ['item' => 'A']], $nobody)));
        self::assertSame([], $this->ran, 'none of them reached the tool');
    }

    public function testACallOverItsLimitIsAToolFailure(): void
    {
        $this->registry->setRateLimiter(new InMemoryRateLimiter());
        for ($call = 1; $call <= 100; ++$call) {
            self::assertSame('domain', self::layer($this->call(['name' => 'find', 'arguments' => ['item' => 'A']]))[0], "call $call");
        }

        self::assertSame(['tool', ToolResult::RATE_LIMITED], self::layer($this->call(['name' => 'find', 'arguments' => ['item' => 'A']])));
        self::assertCount(100, $this->ran);
    }

    /** The one tool failure that may leave something behind: the tool had started. */
    public function testAnExceptionOfTheToolIsAToolFailureThatDidRun(): void
    {
        self::assertSame(['tool', ToolResult::INTERNAL_ERROR], self::layer($this->call(['name' => 'find', 'arguments' => ['item' => 'broken']])));
        self::assertSame(['broken'], $this->ran);
    }

    /** Two listeners can say no, and each one speaks in the layer it stands in. */
    public function testAVetoBelongsToTheLayerItsListenerStandsIn(): void
    {
        $stop = static fn (string $event, array $payload) => $payload['slot'] instanceof InterceptionSlot ? $payload['slot']->stop() : null;
        $this->dispatcher->on(ToolRuntimeEvents::TOOL_EXECUTING, $stop);
        self::assertSame('tool', self::layer($this->call(['name' => 'find', 'arguments' => ['item' => 'A']]))[0]);

        $this->dispatcher->on(McpServerEvents::REQUEST, $stop);
        self::assertSame(['protocol', -32001], self::layer($this->call(['name' => 'find', 'arguments' => ['item' => 'A']])));
        self::assertSame([], $this->ran);
    }

    /** «There is no such item» is what the tool was asked. Marking it as a failure would send the client to try again. */
    public function testAnItemThatDoesNotExistIsAnAnswer(): void
    {
        self::assertSame(['domain', ['ok' => false, 'error' => 'not_found']], self::layer($this->call(['name' => 'find', 'arguments' => ['item' => 'Z']])));
        self::assertSame(['domain', ['ok' => true, 'item' => 'A']], self::layer($this->call(['name' => 'find', 'arguments' => ['item' => 'A']])));
        self::assertSame(['Z', 'A'], $this->ran);
    }

    /** Nothing failed and nothing was written: only `data` says that the change is still waiting for somebody. */
    public function testAConfirmationThatIsStillMissingIsAnAnswer(): void
    {
        $this->registry->register('drop', 'Drop one item', self::SCHEMA, function (array $args): string {
            $this->ran[] = 'dropped ' . $args['item'];

            return 'gone';
        }, new ToolOptions(scopes: ['items:read'], mutating: true, requiresConfirmation: true));

        [$layer, $data] = self::layer($this->call(['name' => 'drop', 'arguments' => ['item' => 'A']]));
        self::assertSame(['domain', true, []], [$layer, $data['requires_confirmation'], $this->ran]);

        $confirmed = $this->call(['name' => 'drop', 'arguments' => ['item' => 'A', 'confirm_token' => $data['confirm_token']]]);
        self::assertSame([['domain', 'gone'], ['dropped A']], [self::layer($confirmed), $this->ran]);
    }

    /** What the README says a client cannot know from the list. */
    public function testTheListDoesNotSayWhichToolsWrite(): void
    {
        $tools = $this->service->handle(['jsonrpc' => '2.0', 'method' => 'tools/list', 'id' => 1])['result']['tools'];

        self::assertSame(['name', 'description', 'inputSchema'], array_keys($tools[0]));
    }

    /** A tool that wants its absence read as a failure says so itself, and then it is one. */
    public function testAToolThatDeclaresItsOwnFailureIsBelieved(): void
    {
        $this->registry->register('strict', 'Fail when absent', [], static fn (): ToolResult => ToolResult::error('no such item', ['ok' => true], ['code' => ToolResult::NOT_FOUND]));

        self::assertSame(['tool', ToolResult::NOT_FOUND], self::layer($this->call(['name' => 'strict'])));
    }

    /** One call wrong in every layer at once, mended from the outside in: each layer hides the next. */
    public function testTheOuterLayerSpeaksFirst(): void
    {
        $nobody = new ToolContext(principal: 'someone', channel: 'mcp', scopes: []);
        $seen = [];
        foreach ([
            [['name' => '', 'arguments' => 'Z'], $nobody],
            [['name' => 'lose', 'arguments' => 'Z'], $nobody],
            [['name' => 'lose', 'arguments' => ['itme' => 'Z']], $nobody],
            [['name' => 'find', 'arguments' => ['itme' => 'Z']], $nobody],
            [['name' => 'find', 'arguments' => ['item' => 'Z']], $nobody],
            [['name' => 'find', 'arguments' => ['item' => 'Z']], null],
        ] as [$params, $as]) {
            $response = $this->call($params, $as);
            $seen[] = [...self::layer($response), $response['error']['message'] ?? null];
        }

        self::assertSame([
            ['protocol', -32602, 'Invalid params: "name" is required'],
            ['protocol', -32602, 'Invalid params: "arguments" must be an object'],
            ['protocol', -32602, 'Unknown tool: lose'],
            ['tool', ToolResult::VALIDATION_ERROR, null],
            ['tool', ToolResult::FORBIDDEN, null],
            ['domain', ['ok' => false, 'error' => 'not_found'], null],
        ], $seen);
        self::assertSame(['Z'], $this->ran, 'only the last one reached the tool');
    }

    /** A malformed notification is told to nobody on the wire, and must not run either. */
    public function testAMalformedNotificationRunsNothing(): void
    {
        self::assertNull($this->service->handle(['jsonrpc' => '2.0', 'method' => 'tools/call', 'params' => ['name' => 'ping', 'arguments' => 'x']]));
        self::assertSame([], $this->ran);
        self::assertSame(-32602, $this->dispatcher->emissions[McpServerEvents::RESPONDED][0]['event']->getResponse()['error']['code']);
    }
}

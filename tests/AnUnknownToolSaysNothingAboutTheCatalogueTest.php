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

use Milpa\McpServer\Events\McpServerEvents;
use Milpa\McpServer\JsonRpcService;
use Milpa\ToolRuntime\ToolRegistry;
use Milpa\ToolRuntime\ToolResult;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

/**
 * A host may offer part of its registry. Whoever calls a tool the host keeps to itself must read what they would read
 * if it did not exist: any difference, in the words or in the order of the bytes, tells them that it does.
 */
final class AnUnknownToolSaysNothingAboutTheCatalogueTest extends TestCase
{
    /** @var list<string> */
    private array $ran = [];

    private RecordingTestDispatcher $dispatcher;

    protected function setUp(): void
    {
        $this->dispatcher = new RecordingTestDispatcher();
    }

    private function serviceWith(string ...$tools): JsonRpcService
    {
        $registry = new ToolRegistry(new NullLogger(), $this->dispatcher);
        foreach ($tools as $tool) {
            $registry->register($tool, "What $tool does", ['type' => 'object', 'properties' => []], function () use ($tool): string {
                $this->ran[] = $tool;

                return 'done';
            });
        }

        return new JsonRpcService($registry, $this->dispatcher);
    }

    /** @return array<string, mixed> */
    private static function call(string $tool, mixed $arguments = [], mixed $id = 7): array
    {
        return ['jsonrpc' => '2.0', 'id' => $id, 'method' => 'tools/call', 'params' => ['name' => $tool, 'arguments' => $arguments]];
    }

    /** The whole answer, so that a word added to it later is seen here. */
    public function testAnUnknownToolIsAProtocolErrorThatCarriesItsCodeAndAHint(): void
    {
        self::assertSame([
            'jsonrpc' => '2.0',
            'error' => [
                'code' => -32602,
                'message' => 'Unknown tool: lose',
                'data' => ['code' => ToolResult::TOOL_NOT_FOUND, 'hint' => 'This server offers no tool by that name. Ask `tools/list` for the ones it offers.'],
            ],
            'id' => 7,
        ], $this->serviceWith('find')->handle(self::call('lose')));
    }

    /** What a host answers for a tool it hides, against what a server that never had that tool answers. */
    public function testAHiddenToolIsAnsweredByteForByteLikeOneThatDoesNotExist(): void
    {
        $hides = function (string $tool, mixed $id): ?array {
            $service = $this->serviceWith('find', 'payroll_export');

            return $tool === 'payroll_export' ? JsonRpcService::unknownTool($tool, $id) : $service->handle(self::call($tool, [], $id));
        };
        $neverHadIt = $this->serviceWith('find');

        foreach ([7, 'a-1', null] as $id) {
            $hidden = json_encode($hides('payroll_export', $id), \JSON_THROW_ON_ERROR);
            self::assertSame($id, json_decode($hidden, true)['id'], 'JSON-RPC: the id comes back as it came');
            self::assertSame(json_encode($neverHadIt->handle(self::call('payroll_export', [], $id)), \JSON_THROW_ON_ERROR), $hidden);
            self::assertSame(
                str_replace('payroll_export', 'nobody_has_it', $hidden),
                json_encode($hides('nobody_has_it', $id), \JSON_THROW_ON_ERROR),
                'only the name that was asked for changes',
            );
        }
        self::assertSame([], $this->ran);
    }

    /** @return iterable<string, array{string}> */
    public static function namesNearARealOne(): iterable
    {
        yield 'one letter short' => ['payroll_expor'];
        yield 'another case' => ['PAYROLL_EXPORT'];
        yield 'a space after it' => ['payroll_export '];
        yield 'its first word' => ['payroll'];
        yield 'nothing alike' => ['zzz'];
        yield 'a number written as text' => ['0'];
    }

    /** «Did you mean…?» would read the catalogue out loud to somebody the host chose not to tell. */
    #[DataProvider('namesNearARealOne')]
    public function testNoNearMissGetsAClue(string $name): void
    {
        $full = $this->serviceWith('find', 'payroll_export')->handle(self::call($name));

        self::assertSame(JsonRpcService::unknownTool($name, 7), $full);
        self::assertSame($this->serviceWith()->handle(self::call($name)), $full, 'and an empty server answers the same');
    }

    /** Arguments are read before the name is looked up, so a malformed call does not tell a real tool from an invented one. */
    public function testMalformedArgumentsAreAnsweredTheSameForARealToolAndAnInventedOne(): void
    {
        $service = $this->serviceWith('find');

        self::assertSame($service->handle(self::call('find', 'text')), $service->handle(self::call('lose', 'text')));
    }

    public function testNothingRunsAndTheAnswerIsStillObserved(): void
    {
        $service = $this->serviceWith('find');
        $answer = $service->handle(self::call('lose'));

        self::assertSame([], $this->ran);
        self::assertSame([McpServerEvents::REQUEST, McpServerEvents::RESPONDED], array_keys($this->dispatcher->emissions), 'the engine was not even asked');
        self::assertSame($answer, $this->dispatcher->emissions[McpServerEvents::RESPONDED][0]['event']->getResponse());

        $notification = self::call('lose');
        unset($notification['id']);
        self::assertNull($service->handle($notification), 'nobody asked for an answer');
        self::assertSame($answer['error'], $this->dispatcher->emissions[McpServerEvents::RESPONDED][1]['event']->getResponse()['error']);
    }

    /** The control: the code alone does not decide. A tool of the server that could not find ANOTHER one has failed itself. */
    public function testAToolThatReportsThatCodeItselfIsStillAToolFailure(): void
    {
        $registry = new ToolRegistry(new NullLogger());
        $registry->register('relay', 'Call a tool of another server', [], static fn (): ToolResult => ToolResult::error('the other server has no «lose»', null, ['code' => ToolResult::TOOL_NOT_FOUND]));

        $answer = (new JsonRpcService($registry))->handle(self::call('relay'));

        self::assertArrayNotHasKey('error', $answer);
        self::assertTrue($answer['result']['isError']);
        self::assertSame(ToolResult::TOOL_NOT_FOUND, json_decode($answer['result']['content'][0]['text'], true)['meta']['code']);
    }
}

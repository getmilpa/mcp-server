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

namespace Milpa\McpServer;

/**
 * A `tools/call` that names a tool the registry does not hold. {@see JsonRpcService::handle()} turns it into
 * {@see JsonRpcService::unknownTool()}, so it never leaves this package.
 *
 * @internal
 */
final class UnknownToolException extends \RuntimeException
{
    /** Carries the name as the client wrote it. */
    public function __construct(public readonly string $tool)
    {
        parent::__construct('Unknown tool: ' . $tool);
    }
}

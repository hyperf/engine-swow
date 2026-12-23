<?php

declare(strict_types=1);
/**
 * This file is part of Hyperf.
 *
 * @link     https://www.hyperf.io
 * @document https://hyperf.wiki
 * @contact  group@hyperf.io
 * @license  https://github.com/hyperf/hyperf/blob/master/LICENSE
 */

namespace Hyperf\Engine\Http;

use Hyperf\Contract\StdoutLoggerInterface;
use Hyperf\Engine\Contract\Http\ServerFactoryInterface;
use Hyperf\Engine\Contract\Http\ServerInterface;
use Swow\Socket;

class ServerFactory implements ServerFactoryInterface
{
    public function __construct(protected StdoutLoggerInterface $logger)
    {
    }

    public function make(string $name, int $port = 0): ServerInterface
    {
        $server = new Server($this->logger);

        // libuv rejects SO_REUSEPORT on Windows.
        $flags = PHP_OS_FAMILY === 'Windows' ? Socket::BIND_FLAG_NONE : Socket::BIND_FLAG_REUSEPORT;
        return $server->bind($name, $port, $flags);
    }
}

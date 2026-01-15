<?php

namespace fslib\Tests;

use PHPUnit\Framework\TestCase;
use fslib\IOException;

class IOExceptionTest extends TestCase
{
    public function testConstruction(): void
    {
        $exception = new IOException('/path/to/file.txt', 'File not found');
        
        $this->assertInstanceOf(IOException::class, $exception);
        $this->assertInstanceOf(\Exception::class, $exception);
    }

    public function testMessage(): void
    {
        $path = '/path/to/file.txt';
        $message = 'File not found';
        $exception = new IOException($path, $message);
        
        $this->assertStringContainsString($path, $exception->getMessage());
        $this->assertStringContainsString($message, $exception->getMessage());
    }

    public function testCode(): void
    {
        $exception = new IOException('/path/to/file.txt', 'Error', 123);
        
        $this->assertEquals(123, $exception->getCode());
    }

    public function testPreviousException(): void
    {
        $previous = new \Exception('Previous error');
        $exception = new IOException('/path/to/file.txt', 'Current error', 0, $previous);
        
        $this->assertSame($previous, $exception->getPrevious());
    }

    public function testDefaultValues(): void
    {
        $exception = new IOException('/path/to/file.txt');
        
        $this->assertStringContainsString('/path/to/file.txt', $exception->getMessage());
        $this->assertEquals(0, $exception->getCode());
        $this->assertNull($exception->getPrevious());
    }
}

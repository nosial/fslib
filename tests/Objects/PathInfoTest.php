<?php

namespace fslib\Tests\Objects;

use PHPUnit\Framework\TestCase;
use fslib\Objects\PathInfo;
use fslib\Objects\FileInfo;
use fslib\Objects\DirectoryInfo;
use fslib\Objects\DiskInfo;
use fslib\IO;

class PathInfoTest extends TestCase
{
    public function testConstruction(): void
    {
        $pathInfo = new PathInfo('/path/to/file.txt');
        
        $this->assertInstanceOf(PathInfo::class, $pathInfo);
    }

    public function testGetPath(): void
    {
        $path = '/path/to/file.txt';
        $pathInfo = new PathInfo($path);
        
        $this->assertEquals(IO::normalizePath($path), $pathInfo->getPath());
    }

    public function testGetNormalizedPath(): void
    {
        $pathInfo = new PathInfo('path//to///file.txt');
        $normalized = $pathInfo->getNormalizedPath();
        
        $this->assertStringNotContainsString('//', $normalized);
    }

    public function testGetAbsolutePath(): void
    {
        $pathInfo = new PathInfo('relative/path.txt');
        $absolutePath = $pathInfo->getAbsolutePath();
        
        $this->assertTrue(IO::isAbsolutePath($absolutePath));
    }

    public function testIsAbsolute(): void
    {
        if (DIRECTORY_SEPARATOR === '\\') {
            $absolutePath = new PathInfo('C:\\path\\to\\file');
            $relativePath = new PathInfo('relative\\path');
        } else {
            $absolutePath = new PathInfo('/path/to/file');
            $relativePath = new PathInfo('relative/path');
        }
        
        $this->assertTrue($absolutePath->isAbsolute());
        $this->assertFalse($relativePath->isAbsolute());
    }

    public function testGetBasename(): void
    {
        $pathInfo = new PathInfo('/path/to/file.txt');
        
        $this->assertEquals('file.txt', $pathInfo->getBasename());
        $this->assertEquals('file', $pathInfo->getBasename('.txt'));
    }

    public function testGetDirname(): void
    {
        $pathInfo = new PathInfo('/path/to/file.txt');
        $expected = IO::normalizePath('/path/to');
        
        $this->assertEquals($expected, $pathInfo->getDirname());
    }

    public function testGetExtension(): void
    {
        $pathInfo = new PathInfo('document.pdf');
        
        $this->assertEquals('pdf', $pathInfo->getExtension());
    }

    public function testGetFilename(): void
    {
        $pathInfo = new PathInfo('script.php');
        
        $this->assertEquals('script', $pathInfo->getFilename());
    }

    public function testGetParent(): void
    {
        $pathInfo = new PathInfo('/path/to/file.txt');
        $parent = $pathInfo->getParent();
        
        $this->assertInstanceOf(PathInfo::class, $parent);
        $this->assertEquals(IO::normalizePath('/path/to'), $parent->getPath());
    }

    public function testJoin(): void
    {
        $pathInfo = new PathInfo('/path/to');
        $joined = $pathInfo->join('subdir', 'file.txt');
        
        $this->assertInstanceOf(PathInfo::class, $joined);
        $this->assertStringContainsString('path', $joined->getPath());
        $this->assertStringContainsString('file.txt', $joined->getPath());
    }

    public function testToFileInfo(): void
    {
        $pathInfo = new PathInfo('/path/to/file.txt');
        $fileInfo = $pathInfo->toFileInfo();
        
        $this->assertInstanceOf(FileInfo::class, $fileInfo);
    }

    public function testToDirectoryInfo(): void
    {
        $pathInfo = new PathInfo('/path/to/dir');
        $dirInfo = $pathInfo->toDirectoryInfo();
        
        $this->assertInstanceOf(DirectoryInfo::class, $dirInfo);
    }

    public function testToDiskInfo(): void
    {
        $pathInfo = new PathInfo('/');
        $diskInfo = $pathInfo->toDiskInfo();
        
        $this->assertInstanceOf(DiskInfo::class, $diskInfo);
    }

    public function testToString(): void
    {
        $path = '/path/to/file.txt';
        $pathInfo = new PathInfo($path);
        
        $this->assertEquals(IO::normalizePath($path), (string)$pathInfo);
    }

    public function testExistsWithRealPath(): void
    {
        $testDir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'pathinfo_test_' . uniqid();
        IO::createDirectory($testDir, 0755, true);
        
        $pathInfo = new PathInfo($testDir);
        $this->assertTrue($pathInfo->exists());
        
        IO::delete($testDir, true);
        
        $this->assertFalse($pathInfo->exists());
    }

    public function testJoinMultiplePaths(): void
    {
        $pathInfo = new PathInfo('/root');
        $joined = $pathInfo->join('level1', 'level2', 'level3', 'file.txt');
        
        $path = $joined->getPath();
        
        $this->assertStringContainsString('root', $path);
        $this->assertStringContainsString('level1', $path);
        $this->assertStringContainsString('level2', $path);
        $this->assertStringContainsString('level3', $path);
        $this->assertStringContainsString('file.txt', $path);
    }
}

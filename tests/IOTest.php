<?php

namespace fslib\Tests;

use PHPUnit\Framework\TestCase;
use fslib\IO;
use fslib\IOException;

class IOTest extends TestCase
{
    private string $testDir;

    protected function setUp(): void
    {
        $this->testDir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'fslib_test_' . uniqid();
        IO::createDirectory($this->testDir, 0755, true);
    }

    protected function tearDown(): void
    {
        if (IO::exists($this->testDir)) {
            IO::delete($this->testDir, true);
        }
    }

    public function testNormalizePath(): void
    {
        $path = 'path/to//file.txt';
        $normalized = IO::normalizePath($path);
        
        $this->assertStringNotContainsString('//', $normalized);
        $this->assertStringContainsString(DIRECTORY_SEPARATOR, $normalized);
    }

    public function testIsAbsolutePath(): void
    {
        if (DIRECTORY_SEPARATOR === '\\') {
            $this->assertTrue(IO::isAbsolutePath('C:\\path\\to\\file'));
            $this->assertTrue(IO::isAbsolutePath('\\\\server\\share'));
            $this->assertFalse(IO::isAbsolutePath('relative\\path'));
        } else {
            $this->assertTrue(IO::isAbsolutePath('/path/to/file'));
            $this->assertFalse(IO::isAbsolutePath('relative/path'));
        }
    }

    public function testResolvePath(): void
    {
        $resolved = IO::resolvePath('test.txt');
        $this->assertTrue(IO::isAbsolutePath($resolved));
    }

    public function testCreateAndDeleteFile(): void
    {
        $filePath = IO::joinPaths($this->testDir, 'test.txt');
        
        IO::writeFile($filePath, 'Hello World');
        
        $this->assertTrue(IO::exists($filePath));
        $this->assertTrue(IO::isFile($filePath));
        
        IO::delete($filePath, false);
        
        $this->assertFalse(IO::exists($filePath));
    }

    public function testReadWriteFile(): void
    {
        $filePath = IO::joinPaths($this->testDir, 'test.txt');
        $content = 'Test content';
        
        IO::writeFile($filePath, $content);
        $readContent = IO::readFile($filePath);
        
        $this->assertEquals($content, $readContent);
    }

    public function testAppendFile(): void
    {
        $filePath = IO::joinPaths($this->testDir, 'test.txt');
        
        IO::writeFile($filePath, 'First line');
        IO::writeFile($filePath, "\nSecond line", true);
        
        $content = IO::readFile($filePath);
        
        $this->assertStringContainsString('First line', $content);
        $this->assertStringContainsString('Second line', $content);
    }

    public function testReadFileLines(): void
    {
        $filePath = IO::joinPaths($this->testDir, 'lines.txt');
        
        IO::writeFile($filePath, "Line 1\nLine 2\nLine 3");
        
        $lines = IO::readFileLines($filePath);
        
        $this->assertCount(3, $lines);
        $this->assertEquals('Line 1', $lines[0]);
        $this->assertEquals('Line 2', $lines[1]);
        $this->assertEquals('Line 3', $lines[2]);
    }

    public function testCreateDirectory(): void
    {
        $dirPath = IO::joinPaths($this->testDir, 'subdir');
        
        IO::createDirectory($dirPath);
        
        $this->assertTrue(IO::exists($dirPath));
        $this->assertTrue(IO::isDirectory($dirPath));
    }

    public function testCreateDirectoryRecursive(): void
    {
        $dirPath = IO::joinPaths($this->testDir, 'level1', 'level2', 'level3');
        
        IO::createDirectory($dirPath, 0755, true);
        
        $this->assertTrue(IO::exists($dirPath));
        $this->assertTrue(IO::isDirectory($dirPath));
    }

    public function testListDirectory(): void
    {
        $subDir = IO::joinPaths($this->testDir, 'subdir');
        IO::createDirectory($subDir);
        
        IO::writeFile(IO::joinPaths($this->testDir, 'file1.txt'), 'content');
        IO::writeFile(IO::joinPaths($this->testDir, 'file2.txt'), 'content');
        
        $items = IO::listDirectory($this->testDir, true);
        
        $this->assertContains('file1.txt', $items);
        $this->assertContains('file2.txt', $items);
        $this->assertContains('subdir', $items);
    }

    public function testCopyFile(): void
    {
        $source = IO::joinPaths($this->testDir, 'source.txt');
        $dest = IO::joinPaths($this->testDir, 'dest.txt');
        
        IO::writeFile($source, 'Test content');
        IO::copy($source, $dest, false);
        
        $this->assertTrue(IO::exists($dest));
        $this->assertEquals(IO::readFile($source), IO::readFile($dest));
    }

    public function testMoveFile(): void
    {
        $source = IO::joinPaths($this->testDir, 'source.txt');
        $dest = IO::joinPaths($this->testDir, 'dest.txt');
        
        IO::writeFile($source, 'Test content');
        IO::move($source, $dest);
        
        $this->assertFalse(IO::exists($source));
        $this->assertTrue(IO::exists($dest));
    }

    public function testGetFileSize(): void
    {
        $filePath = IO::joinPaths($this->testDir, 'test.txt');
        $content = 'Hello World';
        
        IO::writeFile($filePath, $content);
        
        $this->assertEquals(strlen($content), IO::getFileSize($filePath));
    }

    public function testGetBasename(): void
    {
        $this->assertEquals('file.txt', IO::getBasename('/path/to/file.txt'));
        $this->assertEquals('file', IO::getBasename('/path/to/file.txt', '.txt'));
    }

    public function testGetDirname(): void
    {
        $expected = IO::normalizePath('/path/to');
        $this->assertEquals($expected, IO::getDirname('/path/to/file.txt'));
    }

    public function testGetExtension(): void
    {
        $this->assertEquals('txt', IO::getExtension('file.txt'));
        $this->assertEquals('php', IO::getExtension('/path/to/script.php'));
        $this->assertEquals('', IO::getExtension('noextension'));
    }

    public function testGetFilename(): void
    {
        $this->assertEquals('file', IO::getFilename('file.txt'));
        $this->assertEquals('script', IO::getFilename('/path/to/script.php'));
    }

    public function testJoinPaths(): void
    {
        $joined = IO::joinPaths('path', 'to', 'file.txt');
        
        $this->assertStringContainsString('path', $joined);
        $this->assertStringContainsString('file.txt', $joined);
        $this->assertStringContainsString(DIRECTORY_SEPARATOR, $joined);
    }

    public function testIsReadable(): void
    {
        $filePath = IO::joinPaths($this->testDir, 'readable.txt');
        IO::writeFile($filePath, 'content');
        
        $this->assertTrue(IO::isReadable($filePath));
    }

    public function testIsWritable(): void
    {
        $filePath = IO::joinPaths($this->testDir, 'writable.txt');
        IO::writeFile($filePath, 'content');
        
        $this->assertTrue(IO::isWritable($filePath));
    }

    public function testTouch(): void
    {
        $filePath = IO::joinPaths($this->testDir, 'touched.txt');
        
        IO::touch($filePath);
        
        $this->assertTrue(IO::exists($filePath));
    }

    public function testIsDirectoryEmpty(): void
    {
        $emptyDir = IO::joinPaths($this->testDir, 'empty');
        $fullDir = IO::joinPaths($this->testDir, 'full');
        
        IO::createDirectory($emptyDir);
        IO::createDirectory($fullDir);
        IO::writeFile(IO::joinPaths($fullDir, 'file.txt'), 'content');
        
        $this->assertTrue(IO::isDirectoryEmpty($emptyDir));
        $this->assertFalse(IO::isDirectoryEmpty($fullDir));
    }

    public function testGetDirectorySize(): void
    {
        $subDir = IO::joinPaths($this->testDir, 'sizedir');
        IO::createDirectory($subDir);
        
        IO::writeFile(IO::joinPaths($subDir, 'file1.txt'), 'Hello');
        IO::writeFile(IO::joinPaths($subDir, 'file2.txt'), 'World');
        
        $size = IO::getDirectorySize($subDir);
        
        $this->assertGreaterThan(0, $size);
    }

    public function testGetDiskSpace(): void
    {
        $freeSpace = IO::getDiskFreeSpace($this->testDir);
        $totalSpace = IO::getDiskTotalSpace($this->testDir);
        
        $this->assertGreaterThan(0, $freeSpace);
        $this->assertGreaterThan(0, $totalSpace);
        $this->assertLessThanOrEqual($totalSpace, $freeSpace);
    }

    public function testChmod(): void
    {
        $filePath = IO::joinPaths($this->testDir, 'chmod_test.txt');
        IO::writeFile($filePath, 'content');
        
        IO::chmod($filePath, 0644);
        
        $this->assertTrue(IO::isReadable($filePath));
    }

    public function testExceptionOnReadNonExistentFile(): void
    {
        $this->expectException(IOException::class);
        
        IO::readFile('/non/existent/file.txt');
    }

    public function testExceptionOnDeleteNonExistentPath(): void
    {
        // Deleting a non-existent path should succeed (idempotent operation)
        $nonExistentPath = '/non/existent/path';
        
        // This should not throw an exception
        IO::delete($nonExistentPath, false);
        
        // Verify it still doesn't exist
        $this->assertFalse(IO::exists($nonExistentPath));
    }

    public function testExists(): void
    {
        $filePath = IO::joinPaths($this->testDir, 'exists.txt');
        
        $this->assertFalse(IO::exists($filePath));
        
        IO::writeFile($filePath, 'test');
        
        $this->assertTrue(IO::exists($filePath));
    }

    public function testIsFile(): void
    {
        $filePath = IO::joinPaths($this->testDir, 'file.txt');
        
        IO::writeFile($filePath, 'test');
        
        $this->assertTrue(IO::isFile($filePath));
        $this->assertFalse(IO::isFile($this->testDir));
    }

    public function testIsDirectory(): void
    {
        $dirPath = IO::joinPaths($this->testDir, 'subdir');
        
        IO::createDirectory($dirPath);
        
        $this->assertTrue(IO::isDirectory($dirPath));
        
        $filePath = IO::joinPaths($this->testDir, 'file.txt');
        IO::writeFile($filePath, 'test');
        
        $this->assertFalse(IO::isDirectory($filePath));
    }

    public function testGetModifiedTime(): void
    {
        $filePath = IO::joinPaths($this->testDir, 'test.txt');
        
        IO::writeFile($filePath, 'test');
        
        $modTime = IO::getModifiedTime($filePath);
        
        $this->assertIsInt($modTime);
        $this->assertGreaterThan(0, $modTime);
    }

    public function testGetAccessTime(): void
    {
        $filePath = IO::joinPaths($this->testDir, 'test.txt');
        
        IO::writeFile($filePath, 'test');
        
        $accessTime = IO::getAccessTime($filePath);
        
        $this->assertIsInt($accessTime);
        $this->assertGreaterThan(0, $accessTime);
    }

    public function testGetRealPath(): void
    {
        $filePath = IO::joinPaths($this->testDir, 'test.txt');
        
        IO::writeFile($filePath, 'test');
        
        $realPath = IO::getRealPath($filePath);
        
        $this->assertIsString($realPath);
        $this->assertTrue(IO::isAbsolutePath($realPath));
    }

    public function testCreateAndReadSymlink(): void
    {
        if (DIRECTORY_SEPARATOR === '\\') {
            $this->markTestSkipped('Symlink tests are unreliable on Windows');
        }

        $targetPath = IO::joinPaths($this->testDir, 'target.txt');
        $linkPath = IO::joinPaths($this->testDir, 'link.txt');
        
        IO::writeFile($targetPath, 'test content');
        IO::createSymlink($targetPath, $linkPath);
        
        $this->assertTrue(IO::exists($linkPath));
        $this->assertTrue(IO::isSymlink($linkPath));
        
        $target = IO::readSymlink($linkPath);
        $this->assertEquals($targetPath, $target);
    }

    public function testIsExecutable(): void
    {
        if (DIRECTORY_SEPARATOR === '\\') {
            $this->markTestSkipped('Executable tests are not reliable on Windows');
        }

        $filePath = IO::joinPaths($this->testDir, 'script.sh');
        
        IO::writeFile($filePath, '#!/bin/bash');
        
        $this->assertFalse(IO::isExecutable($filePath));
        
        IO::chmod($filePath, 0755);
        
        $this->assertTrue(IO::isExecutable($filePath));
    }

    public function testChown(): void
    {
        if (DIRECTORY_SEPARATOR === '\\') {
            $this->markTestSkipped('chown is not supported on Windows');
        }

        if (posix_geteuid() !== 0) {
            $this->markTestSkipped('chown requires root privileges');
        }

        $filePath = IO::joinPaths($this->testDir, 'test.txt');
        IO::writeFile($filePath, 'test');
        
        $currentOwner = fileowner($filePath);
        IO::chown($filePath, $currentOwner);
        
        $this->assertEquals($currentOwner, fileowner($filePath));
    }

    public function testChgrp(): void
    {
        if (DIRECTORY_SEPARATOR === '\\') {
            $this->markTestSkipped('chgrp is not supported on Windows');
        }

        if (posix_geteuid() !== 0) {
            $this->markTestSkipped('chgrp may require elevated privileges');
        }

        $filePath = IO::joinPaths($this->testDir, 'test.txt');
        IO::writeFile($filePath, 'test');
        
        $currentGroup = filegroup($filePath);
        IO::chgrp($filePath, $currentGroup);
        
        $this->assertEquals($currentGroup, filegroup($filePath));
    }

    public function testGetFileInfo(): void
    {
        $filePath = IO::joinPaths($this->testDir, 'test.txt');
        IO::writeFile($filePath, 'test');
        
        $fileInfo = IO::getFileInfo($filePath);
        
        $this->assertInstanceOf(\fslib\Objects\FileInfo::class, $fileInfo);
        $this->assertEquals(IO::normalizePath($filePath), $fileInfo->getPath());
    }

    public function testGetDirectoryInfo(): void
    {
        $dirInfo = IO::getDirectoryInfo($this->testDir);
        
        $this->assertInstanceOf(\fslib\Objects\DirectoryInfo::class, $dirInfo);
        $this->assertEquals($this->testDir, $dirInfo->getPath());
    }

    public function testGetPathInfo(): void
    {
        $filePath = IO::joinPaths($this->testDir, 'test.txt');
        IO::writeFile($filePath, 'test');
        
        $pathInfo = IO::getPathInfo($filePath);
        
        $this->assertInstanceOf(\fslib\Objects\PathInfo::class, $pathInfo);
    }

    public function testGetDiskInfo(): void
    {
        $diskInfo = IO::getDiskInfo($this->testDir);
        
        $this->assertInstanceOf(\fslib\Objects\DiskInfo::class, $diskInfo);
    }

    public function testGetDiskFreeSpace(): void
    {
        $freeSpace = IO::getDiskFreeSpace($this->testDir);
        
        $this->assertIsFloat($freeSpace);
        $this->assertGreaterThan(0, $freeSpace);
    }

    public function testGetDiskTotalSpace(): void
    {
        $totalSpace = IO::getDiskTotalSpace($this->testDir);
        
        $this->assertIsFloat($totalSpace);
        $this->assertGreaterThan(0, $totalSpace);
    }
}

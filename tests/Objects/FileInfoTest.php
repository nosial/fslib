<?php

namespace fslib\Tests\Objects;

use PHPUnit\Framework\TestCase;
use fslib\Objects\FileInfo;
use fslib\Objects\DirectoryInfo;
use fslib\IO;
use fslib\IOException;

class FileInfoTest extends TestCase
{
    private string $testDir;

    protected function setUp(): void
    {
        $this->testDir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'fslib_fileinfo_test_' . uniqid();
        IO::createDirectory($this->testDir, 0755, true);
    }

    protected function tearDown(): void
    {
        if (IO::exists($this->testDir)) {
            IO::delete($this->testDir, true);
        }
    }

    public function testConstruction(): void
    {
        $filePath = IO::joinPaths($this->testDir, 'test.txt');
        $fileInfo = new FileInfo($filePath);
        
        $this->assertInstanceOf(FileInfo::class, $fileInfo);
    }

    public function testGetPath(): void
    {
        $filePath = IO::joinPaths($this->testDir, 'test.txt');
        $fileInfo = new FileInfo($filePath);
        
        $this->assertEquals(IO::normalizePath($filePath), $fileInfo->getPath());
    }

    public function testGetAbsolutePath(): void
    {
        $fileInfo = new FileInfo('test.txt');
        $absolutePath = $fileInfo->getAbsolutePath();
        
        $this->assertTrue(IO::isAbsolutePath($absolutePath));
    }

    public function testExists(): void
    {
        $filePath = IO::joinPaths($this->testDir, 'exists.txt');
        $fileInfo = new FileInfo($filePath);
        
        $this->assertFalse($fileInfo->exists());
        
        IO::writeFile($filePath, 'content');
        
        $this->assertTrue($fileInfo->exists());
    }

    public function testIsFile(): void
    {
        $filePath = IO::joinPaths($this->testDir, 'file.txt');
        IO::writeFile($filePath, 'content');
        
        $fileInfo = new FileInfo($filePath);
        
        $this->assertTrue($fileInfo->isFile());
        $this->assertFalse($fileInfo->isDirectory());
    }

    public function testReadWrite(): void
    {
        $filePath = IO::joinPaths($this->testDir, 'rw.txt');
        $fileInfo = new FileInfo($filePath);
        
        $content = 'Test content';
        $fileInfo->write($content);
        
        $this->assertEquals($content, $fileInfo->read());
    }

    public function testAppend(): void
    {
        $filePath = IO::joinPaths($this->testDir, 'append.txt');
        $fileInfo = new FileInfo($filePath);
        
        $fileInfo->write('First');
        $fileInfo->write(' Second', true);
        
        $this->assertEquals('First Second', $fileInfo->read());
    }

    public function testReadLines(): void
    {
        $filePath = IO::joinPaths($this->testDir, 'lines.txt');
        $fileInfo = new FileInfo($filePath);
        
        $fileInfo->write("Line 1\nLine 2\nLine 3");
        
        $lines = $fileInfo->readLines();
        
        $this->assertCount(3, $lines);
        $this->assertEquals('Line 1', $lines[0]);
    }

    public function testGetSize(): void
    {
        $filePath = IO::joinPaths($this->testDir, 'size.txt');
        $fileInfo = new FileInfo($filePath);
        
        $content = 'Hello World';
        $fileInfo->write($content);
        
        $this->assertEquals(strlen($content), $fileInfo->getSize());
    }

    public function testGetBasename(): void
    {
        $fileInfo = new FileInfo('/path/to/file.txt');
        
        $this->assertEquals('file.txt', $fileInfo->getBasename());
        $this->assertEquals('file', $fileInfo->getBasename('.txt'));
    }

    public function testGetDirname(): void
    {
        $fileInfo = new FileInfo('/path/to/file.txt');
        $expected = IO::normalizePath('/path/to');
        
        $this->assertEquals($expected, $fileInfo->getDirname());
    }

    public function testGetExtension(): void
    {
        $fileInfo = new FileInfo('document.pdf');
        
        $this->assertEquals('pdf', $fileInfo->getExtension());
    }

    public function testGetFilename(): void
    {
        $fileInfo = new FileInfo('script.php');
        
        $this->assertEquals('script', $fileInfo->getFilename());
    }

    public function testGetParentDirectory(): void
    {
        $filePath = IO::joinPaths($this->testDir, 'file.txt');
        $fileInfo = new FileInfo($filePath);
        
        $parentDir = $fileInfo->getParentDirectory();
        
        $this->assertInstanceOf(DirectoryInfo::class, $parentDir);
    }

    public function testCopyTo(): void
    {
        $sourcePath = IO::joinPaths($this->testDir, 'source.txt');
        $destPath = IO::joinPaths($this->testDir, 'dest.txt');
        
        $sourceInfo = new FileInfo($sourcePath);
        $sourceInfo->write('Content to copy');
        
        $destInfo = $sourceInfo->copyTo($destPath);
        
        $this->assertTrue($sourceInfo->exists());
        $this->assertTrue($destInfo->exists());
        $this->assertEquals($sourceInfo->read(), $destInfo->read());
    }

    public function testMoveTo(): void
    {
        $sourcePath = IO::joinPaths($this->testDir, 'source.txt');
        $destPath = IO::joinPaths($this->testDir, 'dest.txt');
        
        $fileInfo = new FileInfo($sourcePath);
        $fileInfo->write('Content to move');
        
        $originalPath = $fileInfo->getPath();
        $fileInfo->moveTo($destPath);
        
        $this->assertFalse(IO::exists($originalPath));
        $this->assertTrue($fileInfo->exists());
        $this->assertEquals(IO::normalizePath($destPath), $fileInfo->getPath());
    }

    public function testDelete(): void
    {
        $filePath = IO::joinPaths($this->testDir, 'delete.txt');
        $fileInfo = new FileInfo($filePath);
        
        $fileInfo->write('To be deleted');
        $this->assertTrue($fileInfo->exists());
        
        $fileInfo->delete();
        $this->assertFalse($fileInfo->exists());
    }

    public function testTouch(): void
    {
        $filePath = IO::joinPaths($this->testDir, 'touch.txt');
        $fileInfo = new FileInfo($filePath);
        
        $fileInfo->touch();
        
        $this->assertTrue($fileInfo->exists());
    }

    public function testIsReadableWritable(): void
    {
        $filePath = IO::joinPaths($this->testDir, 'perms.txt');
        $fileInfo = new FileInfo($filePath);
        
        $fileInfo->write('content');
        
        $this->assertTrue($fileInfo->isReadable());
        $this->assertTrue($fileInfo->isWritable());
    }

    public function testGetModifiedTime(): void
    {
        $filePath = IO::joinPaths($this->testDir, 'mtime.txt');
        $fileInfo = new FileInfo($filePath);
        
        $fileInfo->write('content');
        
        $mtime = $fileInfo->getModifiedTime();
        
        $this->assertGreaterThan(0, $mtime);
        $this->assertLessThanOrEqual(time(), $mtime);
    }

    public function testGetAccessTime(): void
    {
        $filePath = IO::joinPaths($this->testDir, 'atime.txt');
        $fileInfo = new FileInfo($filePath);
        
        $fileInfo->write('content');
        
        $atime = $fileInfo->getAccessTime();
        
        $this->assertGreaterThan(0, $atime);
    }

    public function testToString(): void
    {
        $filePath = IO::joinPaths($this->testDir, 'string.txt');
        $fileInfo = new FileInfo($filePath);
        
        $this->assertEquals($fileInfo->getPath(), (string)$fileInfo);
    }

    public function testChmod(): void
    {
        $filePath = IO::joinPaths($this->testDir, 'chmod.txt');
        $fileInfo = new FileInfo($filePath);
        
        $fileInfo->write('content');
        $fileInfo->chmod(0644);
        
        $this->assertTrue($fileInfo->isReadable());
    }

    public function testGetRealPath(): void
    {
        $filePath = IO::joinPaths($this->testDir, 'realpath.txt');
        IO::writeFile($filePath, 'content');
        
        $fileInfo = new FileInfo($filePath);
        $realPath = $fileInfo->getRealPath();
        
        $this->assertTrue(IO::isAbsolutePath($realPath));
        $this->assertEquals(realpath($filePath), $realPath);
    }

    public function testIsSymlink(): void
    {
        $targetFile = IO::joinPaths($this->testDir, 'target.txt');
        $linkPath = IO::joinPaths($this->testDir, 'link.txt');
        
        IO::writeFile($targetFile, 'content');
        symlink($targetFile, $linkPath);
        
        $fileInfo = new FileInfo($linkPath);
        $this->assertTrue($fileInfo->isSymlink());
        
        $targetInfo = new FileInfo($targetFile);
        $this->assertFalse($targetInfo->isSymlink());
    }

    public function testIsExecutable(): void
    {
        if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
            $this->markTestSkipped('Executable test skipped on Windows');
        }
        
        $filePath = IO::joinPaths($this->testDir, 'executable.sh');
        IO::writeFile($filePath, '#!/bin/bash');
        chmod($filePath, 0755);
        
        $fileInfo = new FileInfo($filePath);
        $this->assertTrue($fileInfo->isExecutable());
        
        chmod($filePath, 0644);
        $this->assertFalse($fileInfo->isExecutable());
    }

    public function testReadSymlink(): void
    {
        $targetFile = IO::joinPaths($this->testDir, 'target.txt');
        $linkPath = IO::joinPaths($this->testDir, 'link.txt');
        
        IO::writeFile($targetFile, 'content');
        symlink($targetFile, $linkPath);
        
        $fileInfo = new FileInfo($linkPath);
        $target = $fileInfo->readSymlink();
        
        $this->assertEquals($targetFile, $target);
    }

    public function testChown(): void
    {
        if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
            $this->markTestSkipped('chown test skipped on Windows');
        }
        
        if (posix_getuid() !== 0) {
            $this->markTestSkipped('chown test requires root privileges');
        }
        
        $filePath = IO::joinPaths($this->testDir, 'chown.txt');
        IO::writeFile($filePath, 'content');
        $fileInfo = new FileInfo($filePath);
        
        $fileInfo->chown(posix_getuid());
        $this->assertEquals(posix_getuid(), fileowner($filePath));
    }

    public function testChgrp(): void
    {
        if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
            $this->markTestSkipped('chgrp test skipped on Windows');
        }
        
        if (posix_getuid() !== 0) {
            $this->markTestSkipped('chgrp test requires root privileges');
        }
        
        $filePath = IO::joinPaths($this->testDir, 'chgrp.txt');
        IO::writeFile($filePath, 'content');
        $fileInfo = new FileInfo($filePath);
        
        $fileInfo->chgrp(posix_getgid());
        $this->assertEquals(posix_getgid(), filegroup($filePath));
    }
}

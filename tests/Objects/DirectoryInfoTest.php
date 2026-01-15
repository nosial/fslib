<?php

namespace fslib\Tests\Objects;

use PHPUnit\Framework\TestCase;
use fslib\Objects\DirectoryInfo;
use fslib\Objects\FileInfo;
use fslib\IO;

class DirectoryInfoTest extends TestCase
{
    private string $testDir;

    protected function setUp(): void
    {
        $this->testDir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'fslib_dirinfo_test_' . uniqid();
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
        $dirInfo = new DirectoryInfo($this->testDir);
        
        $this->assertInstanceOf(DirectoryInfo::class, $dirInfo);
    }

    public function testGetPath(): void
    {
        $dirInfo = new DirectoryInfo($this->testDir);
        
        $this->assertEquals(IO::normalizePath($this->testDir), $dirInfo->getPath());
    }

    public function testGetAbsolutePath(): void
    {
        $dirInfo = new DirectoryInfo('testdir');
        $absolutePath = $dirInfo->getAbsolutePath();
        
        $this->assertTrue(IO::isAbsolutePath($absolutePath));
    }

    public function testExists(): void
    {
        $dirPath = IO::joinPaths($this->testDir, 'newdir');
        $dirInfo = new DirectoryInfo($dirPath);
        
        $this->assertFalse($dirInfo->exists());
        
        $dirInfo->create();
        
        $this->assertTrue($dirInfo->exists());
    }

    public function testIsDirectory(): void
    {
        $dirInfo = new DirectoryInfo($this->testDir);
        
        $this->assertTrue($dirInfo->isDirectory());
    }

    public function testCreate(): void
    {
        $dirPath = IO::joinPaths($this->testDir, 'created');
        $dirInfo = new DirectoryInfo($dirPath);
        
        $dirInfo->create();
        
        $this->assertTrue($dirInfo->exists());
        $this->assertTrue($dirInfo->isDirectory());
    }

    public function testCreateRecursive(): void
    {
        $dirPath = IO::joinPaths($this->testDir, 'level1', 'level2', 'level3');
        $dirInfo = new DirectoryInfo($dirPath);
        
        $dirInfo->create(0755, true);
        
        $this->assertTrue($dirInfo->exists());
    }

    public function testList(): void
    {
        $dirInfo = new DirectoryInfo($this->testDir);
        
        IO::writeFile(IO::joinPaths($this->testDir, 'file1.txt'), 'content');
        IO::writeFile(IO::joinPaths($this->testDir, 'file2.txt'), 'content');
        IO::createDirectory(IO::joinPaths($this->testDir, 'subdir'));
        
        $items = $dirInfo->list();
        
        $this->assertContains('file1.txt', $items);
        $this->assertContains('file2.txt', $items);
        $this->assertContains('subdir', $items);
    }

    public function testListAsObjects(): void
    {
        $dirInfo = new DirectoryInfo($this->testDir);
        
        IO::writeFile(IO::joinPaths($this->testDir, 'file.txt'), 'content');
        IO::createDirectory(IO::joinPaths($this->testDir, 'subdir'));
        
        $objects = $dirInfo->listAsObjects();
        
        $this->assertCount(2, $objects);
        $this->assertTrue(
            ($objects[0] instanceof FileInfo && $objects[1] instanceof DirectoryInfo) ||
            ($objects[0] instanceof DirectoryInfo && $objects[1] instanceof FileInfo)
        );
    }

    public function testGetFiles(): void
    {
        $dirInfo = new DirectoryInfo($this->testDir);
        
        IO::writeFile(IO::joinPaths($this->testDir, 'file1.txt'), 'content');
        IO::writeFile(IO::joinPaths($this->testDir, 'file2.txt'), 'content');
        IO::createDirectory(IO::joinPaths($this->testDir, 'subdir'));
        
        $files = $dirInfo->getFiles();
        
        $this->assertCount(2, $files);
        $this->assertContainsOnlyInstancesOf(FileInfo::class, $files);
    }

    public function testGetDirectories(): void
    {
        $dirInfo = new DirectoryInfo($this->testDir);
        
        IO::writeFile(IO::joinPaths($this->testDir, 'file.txt'), 'content');
        IO::createDirectory(IO::joinPaths($this->testDir, 'subdir1'));
        IO::createDirectory(IO::joinPaths($this->testDir, 'subdir2'));
        
        $directories = $dirInfo->getDirectories();
        
        $this->assertCount(2, $directories);
        $this->assertContainsOnlyInstancesOf(DirectoryInfo::class, $directories);
    }

    public function testIsEmpty(): void
    {
        $emptyDir = IO::joinPaths($this->testDir, 'empty');
        $fullDir = IO::joinPaths($this->testDir, 'full');
        
        IO::createDirectory($emptyDir);
        IO::createDirectory($fullDir);
        IO::writeFile(IO::joinPaths($fullDir, 'file.txt'), 'content');
        
        $emptyDirInfo = new DirectoryInfo($emptyDir);
        $fullDirInfo = new DirectoryInfo($fullDir);
        
        $this->assertTrue($emptyDirInfo->isEmpty());
        $this->assertFalse($fullDirInfo->isEmpty());
    }

    public function testGetSize(): void
    {
        $dirInfo = new DirectoryInfo($this->testDir);
        
        IO::writeFile(IO::joinPaths($this->testDir, 'file1.txt'), 'Hello');
        IO::writeFile(IO::joinPaths($this->testDir, 'file2.txt'), 'World');
        
        $size = $dirInfo->getSize();
        
        $this->assertGreaterThan(0, $size);
    }

    public function testGetBasename(): void
    {
        $dirInfo = new DirectoryInfo('/path/to/mydir');
        
        $this->assertEquals('mydir', $dirInfo->getBasename());
    }

    public function testGetDirname(): void
    {
        $dirInfo = new DirectoryInfo('/path/to/mydir');
        $expected = IO::normalizePath('/path/to');
        
        $this->assertEquals($expected, $dirInfo->getDirname());
    }

    public function testGetParentDirectory(): void
    {
        $dirPath = IO::joinPaths($this->testDir, 'child');
        $dirInfo = new DirectoryInfo($dirPath);
        
        $parentDir = $dirInfo->getParentDirectory();
        
        $this->assertInstanceOf(DirectoryInfo::class, $parentDir);
    }

    public function testGetFile(): void
    {
        $dirInfo = new DirectoryInfo($this->testDir);
        
        $fileInfo = $dirInfo->getFile('test.txt');
        
        $this->assertInstanceOf(FileInfo::class, $fileInfo);
    }

    public function testGetDirectory(): void
    {
        $dirInfo = new DirectoryInfo($this->testDir);
        
        $subDirInfo = $dirInfo->getDirectory('subdir');
        
        $this->assertInstanceOf(DirectoryInfo::class, $subDirInfo);
    }

    public function testCopyTo(): void
    {
        $sourceDir = IO::joinPaths($this->testDir, 'source');
        $destDir = IO::joinPaths($this->testDir, 'dest');
        
        IO::createDirectory($sourceDir);
        IO::writeFile(IO::joinPaths($sourceDir, 'file.txt'), 'content');
        
        $sourceDirInfo = new DirectoryInfo($sourceDir);
        $destDirInfo = $sourceDirInfo->copyTo($destDir);
        
        $this->assertTrue($sourceDirInfo->exists());
        $this->assertTrue($destDirInfo->exists());
        $this->assertTrue(IO::exists(IO::joinPaths($destDir, 'file.txt')));
    }

    public function testMoveTo(): void
    {
        $sourceDir = IO::joinPaths($this->testDir, 'source');
        $destDir = IO::joinPaths($this->testDir, 'dest');
        
        IO::createDirectory($sourceDir);
        IO::writeFile(IO::joinPaths($sourceDir, 'file.txt'), 'content');
        
        $dirInfo = new DirectoryInfo($sourceDir);
        $originalPath = $dirInfo->getPath();
        
        $dirInfo->moveTo($destDir);
        
        $this->assertFalse(IO::exists($originalPath));
        $this->assertTrue($dirInfo->exists());
        $this->assertEquals(IO::normalizePath($destDir), $dirInfo->getPath());
    }

    public function testDelete(): void
    {
        $dirPath = IO::joinPaths($this->testDir, 'todelete');
        IO::createDirectory($dirPath);
        
        $dirInfo = new DirectoryInfo($dirPath);
        
        $this->assertTrue($dirInfo->exists());
        
        $dirInfo->delete();
        
        $this->assertFalse($dirInfo->exists());
    }

    public function testDeleteRecursive(): void
    {
        $dirPath = IO::joinPaths($this->testDir, 'todelete');
        IO::createDirectory($dirPath);
        IO::writeFile(IO::joinPaths($dirPath, 'file.txt'), 'content');
        
        $dirInfo = new DirectoryInfo($dirPath);
        
        $dirInfo->delete(true);
        
        $this->assertFalse($dirInfo->exists());
    }

    public function testIsReadableWritable(): void
    {
        $dirInfo = new DirectoryInfo($this->testDir);
        
        $this->assertTrue($dirInfo->isReadable());
        $this->assertTrue($dirInfo->isWritable());
    }

    public function testGetModifiedTime(): void
    {
        $dirInfo = new DirectoryInfo($this->testDir);
        
        $mtime = $dirInfo->getModifiedTime();
        
        $this->assertGreaterThan(0, $mtime);
        $this->assertLessThanOrEqual(time(), $mtime);
    }

    public function testGetAccessTime(): void
    {
        $dirInfo = new DirectoryInfo($this->testDir);
        
        $atime = $dirInfo->getAccessTime();
        
        $this->assertGreaterThan(0, $atime);
    }

    public function testToString(): void
    {
        $dirInfo = new DirectoryInfo($this->testDir);
        
        $this->assertEquals($dirInfo->getPath(), (string)$dirInfo);
    }

    public function testChmod(): void
    {
        $dirPath = IO::joinPaths($this->testDir, 'chmod');
        $dirInfo = new DirectoryInfo($dirPath);
        
        $dirInfo->create();
        $dirInfo->chmod(0755);
        
        $this->assertTrue($dirInfo->isReadable());
    }

    public function testGetRealPath(): void
    {
        $dirInfo = new DirectoryInfo($this->testDir);
        $realPath = $dirInfo->getRealPath();
        
        $this->assertTrue(IO::isAbsolutePath($realPath));
        $this->assertEquals(realpath($this->testDir), $realPath);
    }

    public function testIsSymlink(): void
    {
        $targetDir = IO::joinPaths($this->testDir, 'target');
        $linkPath = IO::joinPaths($this->testDir, 'link');
        
        IO::createDirectory($targetDir);
        symlink($targetDir, $linkPath);
        
        $dirInfo = new DirectoryInfo($linkPath);
        $this->assertTrue($dirInfo->isSymlink());
        
        $targetInfo = new DirectoryInfo($targetDir);
        $this->assertFalse($targetInfo->isSymlink());
        
        unlink($linkPath);
    }

    public function testReadSymlink(): void
    {
        $targetDir = IO::joinPaths($this->testDir, 'target');
        $linkPath = IO::joinPaths($this->testDir, 'link');
        
        IO::createDirectory($targetDir);
        symlink($targetDir, $linkPath);
        
        $dirInfo = new DirectoryInfo($linkPath);
        $target = $dirInfo->readSymlink();
        
        $this->assertEquals($targetDir, $target);
        
        unlink($linkPath);
    }

    public function testChown(): void
    {
        if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
            $this->markTestSkipped('chown test skipped on Windows');
        }
        
        if (posix_getuid() !== 0) {
            $this->markTestSkipped('chown test requires root privileges');
        }
        
        $dirPath = IO::joinPaths($this->testDir, 'chown');
        IO::createDirectory($dirPath);
        $dirInfo = new DirectoryInfo($dirPath);
        
        $dirInfo->chown(posix_getuid());
        $this->assertEquals(posix_getuid(), fileowner($dirPath));
    }

    public function testChgrp(): void
    {
        if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
            $this->markTestSkipped('chgrp test skipped on Windows');
        }
        
        if (posix_getuid() !== 0) {
            $this->markTestSkipped('chgrp test requires root privileges');
        }
        
        $dirPath = IO::joinPaths($this->testDir, 'chgrp');
        IO::createDirectory($dirPath);
        $dirInfo = new DirectoryInfo($dirPath);
        
        $dirInfo->chgrp(posix_getgid());
        $this->assertEquals(posix_getgid(), filegroup($dirPath));
    }
}

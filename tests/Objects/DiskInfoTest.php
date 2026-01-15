<?php

namespace fslib\Tests\Objects;

use PHPUnit\Framework\TestCase;
use fslib\Objects\DiskInfo;
use fslib\IO;

class DiskInfoTest extends TestCase
{
    private string $testPath;

    protected function setUp(): void
    {
        $this->testPath = sys_get_temp_dir();
    }

    public function testConstruction(): void
    {
        $diskInfo = new DiskInfo($this->testPath);
        
        $this->assertInstanceOf(DiskInfo::class, $diskInfo);
    }

    public function testGetPath(): void
    {
        $diskInfo = new DiskInfo($this->testPath);
        
        $this->assertEquals(IO::normalizePath($this->testPath), $diskInfo->getPath());
    }

    public function testGetFreeSpace(): void
    {
        $diskInfo = new DiskInfo($this->testPath);
        $freeSpace = $diskInfo->getFreeSpace();
        
        $this->assertGreaterThan(0, $freeSpace);
        $this->assertIsFloat($freeSpace);
    }

    public function testGetTotalSpace(): void
    {
        $diskInfo = new DiskInfo($this->testPath);
        $totalSpace = $diskInfo->getTotalSpace();
        
        $this->assertGreaterThan(0, $totalSpace);
        $this->assertIsFloat($totalSpace);
    }

    public function testGetUsedSpace(): void
    {
        $diskInfo = new DiskInfo($this->testPath);
        $usedSpace = $diskInfo->getUsedSpace();
        
        $this->assertGreaterThanOrEqual(0, $usedSpace);
        $this->assertIsFloat($usedSpace);
    }

    public function testGetUsedPercentage(): void
    {
        $diskInfo = new DiskInfo($this->testPath);
        $usedPercentage = $diskInfo->getUsedPercentage();
        
        $this->assertGreaterThanOrEqual(0, $usedPercentage);
        $this->assertLessThanOrEqual(100, $usedPercentage);
        $this->assertIsFloat($usedPercentage);
    }

    public function testGetFreePercentage(): void
    {
        $diskInfo = new DiskInfo($this->testPath);
        $freePercentage = $diskInfo->getFreePercentage();
        
        $this->assertGreaterThanOrEqual(0, $freePercentage);
        $this->assertLessThanOrEqual(100, $freePercentage);
        $this->assertIsFloat($freePercentage);
    }

    public function testPercentagesAddUpTo100(): void
    {
        $diskInfo = new DiskInfo($this->testPath);
        
        $usedPercentage = $diskInfo->getUsedPercentage();
        $freePercentage = $diskInfo->getFreePercentage();
        
        $this->assertEquals(100, $usedPercentage + $freePercentage, '', 0.01);
    }

    public function testGetFreeSpaceKB(): void
    {
        $diskInfo = new DiskInfo($this->testPath);
        
        $freeSpaceBytes = $diskInfo->getFreeSpace();
        $freeSpaceKB = $diskInfo->getFreeSpaceKB();
        
        $this->assertEquals($freeSpaceBytes / 1024, $freeSpaceKB, '', 0.01);
    }

    public function testGetFreeSpaceMB(): void
    {
        $diskInfo = new DiskInfo($this->testPath);
        
        $freeSpaceBytes = $diskInfo->getFreeSpace();
        $freeSpaceMB = $diskInfo->getFreeSpaceMB();
        
        $this->assertEquals($freeSpaceBytes / (1024 * 1024), $freeSpaceMB, '', 0.01);
    }

    public function testGetFreeSpaceGB(): void
    {
        $diskInfo = new DiskInfo($this->testPath);
        
        $freeSpaceBytes = $diskInfo->getFreeSpace();
        $freeSpaceGB = $diskInfo->getFreeSpaceGB();
        
        $this->assertEquals($freeSpaceBytes / (1024 * 1024 * 1024), $freeSpaceGB, '', 0.01);
    }

    public function testGetTotalSpaceKB(): void
    {
        $diskInfo = new DiskInfo($this->testPath);
        
        $totalSpaceBytes = $diskInfo->getTotalSpace();
        $totalSpaceKB = $diskInfo->getTotalSpaceKB();
        
        $this->assertEquals($totalSpaceBytes / 1024, $totalSpaceKB, '', 0.01);
    }

    public function testGetTotalSpaceMB(): void
    {
        $diskInfo = new DiskInfo($this->testPath);
        
        $totalSpaceBytes = $diskInfo->getTotalSpace();
        $totalSpaceMB = $diskInfo->getTotalSpaceMB();
        
        $this->assertEquals($totalSpaceBytes / (1024 * 1024), $totalSpaceMB, '', 0.01);
    }

    public function testGetTotalSpaceGB(): void
    {
        $diskInfo = new DiskInfo($this->testPath);
        
        $totalSpaceBytes = $diskInfo->getTotalSpace();
        $totalSpaceGB = $diskInfo->getTotalSpaceGB();
        
        $this->assertEquals($totalSpaceBytes / (1024 * 1024 * 1024), $totalSpaceGB, '', 0.01);
    }

    public function testGetUsedSpaceKB(): void
    {
        $diskInfo = new DiskInfo($this->testPath);
        
        $usedSpaceBytes = $diskInfo->getUsedSpace();
        $usedSpaceKB = $diskInfo->getUsedSpaceKB();
        
        $this->assertEquals($usedSpaceBytes / 1024, $usedSpaceKB, '', 0.01);
    }

    public function testGetUsedSpaceMB(): void
    {
        $diskInfo = new DiskInfo($this->testPath);
        
        $usedSpaceBytes = $diskInfo->getUsedSpace();
        $usedSpaceMB = $diskInfo->getUsedSpaceMB();
        
        $this->assertEquals($usedSpaceBytes / (1024 * 1024), $usedSpaceMB, '', 0.01);
    }

    public function testGetUsedSpaceGB(): void
    {
        $diskInfo = new DiskInfo($this->testPath);
        
        $usedSpaceBytes = $diskInfo->getUsedSpace();
        $usedSpaceGB = $diskInfo->getUsedSpaceGB();
        
        $this->assertEquals($usedSpaceBytes / (1024 * 1024 * 1024), $usedSpaceGB, '', 0.01);
    }

    public function testFormatBytes(): void
    {
        $this->assertEquals('1 KB', DiskInfo::formatBytes(1024));
        $this->assertEquals('1 MB', DiskInfo::formatBytes(1024 * 1024));
        $this->assertEquals('1 GB', DiskInfo::formatBytes(1024 * 1024 * 1024));
        $this->assertEquals('500 B', DiskInfo::formatBytes(500));
    }

    public function testFormatBytesWithPrecision(): void
    {
        $this->assertEquals('1.50 KB', DiskInfo::formatBytes(1536, 2));
        $this->assertEquals('1.5 KB', DiskInfo::formatBytes(1536, 1));
    }

    public function testGetFreeSpaceFormatted(): void
    {
        $diskInfo = new DiskInfo($this->testPath);
        $formatted = $diskInfo->getFreeSpaceFormatted();
        
        $this->assertIsString($formatted);
        $this->assertMatchesRegularExpression('/\d+(\.\d+)?\s+(B|KB|MB|GB|TB|PB)/', $formatted);
    }

    public function testGetTotalSpaceFormatted(): void
    {
        $diskInfo = new DiskInfo($this->testPath);
        $formatted = $diskInfo->getTotalSpaceFormatted();
        
        $this->assertIsString($formatted);
        $this->assertMatchesRegularExpression('/\d+(\.\d+)?\s+(B|KB|MB|GB|TB|PB)/', $formatted);
    }

    public function testGetUsedSpaceFormatted(): void
    {
        $diskInfo = new DiskInfo($this->testPath);
        $formatted = $diskInfo->getUsedSpaceFormatted();
        
        $this->assertIsString($formatted);
        $this->assertMatchesRegularExpression('/\d+(\.\d+)?\s+(B|KB|MB|GB|TB|PB)/', $formatted);
    }

    public function testToString(): void
    {
        $diskInfo = new DiskInfo($this->testPath);
        $string = (string)$diskInfo;
        
        $this->assertIsString($string);
        $this->assertStringContainsString('Disk:', $string);
        $this->assertStringContainsString('Total:', $string);
        $this->assertStringContainsString('Used:', $string);
        $this->assertStringContainsString('Free:', $string);
    }

    public function testSpaceCalculationsAreConsistent(): void
    {
        $diskInfo = new DiskInfo($this->testPath);
        
        $freeSpace = $diskInfo->getFreeSpace();
        $usedSpace = $diskInfo->getUsedSpace();
        $totalSpace = $diskInfo->getTotalSpace();
        
        $this->assertEquals($totalSpace, $freeSpace + $usedSpace, '', 1.0);
    }
}

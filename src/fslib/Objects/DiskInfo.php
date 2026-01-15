<?php
/*
 * Copyright (c) Nosial 2022-2026, all rights reserved.
 *
 *  Permission is hereby granted, free of charge, to any person obtaining a copy of this software and
 *  associated documentation files (the "Software"), to deal in the Software without restriction, including without
 *  limitation the rights to use, copy, modify, merge, publish, distribute, sublicense, and/or sell copies of the
 *  Software, and to permit persons to whom the Software is furnished to do so, subject to the following
 *  conditions:
 *
 *  The above copyright notice and this permission notice shall be included in all copies or substantial portions
 *  of the Software.
 *
 *  THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR IMPLIED,
 *  INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY, FITNESS FOR A PARTICULAR
 *  PURPOSE AND NON-INFRINGEMENT. IN NO EVENT SHALL THE AUTHORS OR COPYRIGHT HOLDERS BE
 *  LIABLE FOR ANY CLAIM, DAMAGES OR OTHER LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR
 *  OTHERWISE, ARISING FROM, OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER
 *  DEALINGS IN THE SOFTWARE.
 */

    namespace fslib\Objects;

    use fslib\IO;

    class DiskInfo
    {
        private const array UNITS = ['B', 'KB', 'MB', 'GB', 'TB', 'PB'];

        private string $path;
        private float $freeSpace;
        private float $totalSpace;
        private float $usedSpace;
        private float $usedPercentage;
        private float $freePercentage;
        private float $freeSpaceKB;
        private float $freeSpaceMB;
        private float $freeSpaceGB;
        private float $totalSpaceKB;
        private float $totalSpaceMB;
        private float $totalSpaceGB;
        private float $usedSpaceKB;
        private float $usedSpaceMB;
        private float $usedSpaceGB;

        /**
         * Constructs a DiskInfo object and retrieves disk space information for the
         * filesystem containing the specified path
         *
         * @param string $path The path on the filesystem to check disk information for
         */
        public function __construct(string $path)
        {
            $this->path = IO::normalizePath($path);
            $this->freeSpace = IO::getDiskFreeSpace($this->path);
            $this->totalSpace = IO::getDiskTotalSpace($this->path);
            $this->usedSpace = $this->totalSpace - $this->freeSpace;

            if ($this->totalSpace == 0)
            {
                $this->usedPercentage = 0.0;
                $this->freePercentage = 100.0;
            }
            else
            {
                $this->usedPercentage = ($this->usedSpace / $this->totalSpace) * 100;
                $this->freePercentage = 100 - $this->usedPercentage;
            }

            $this->freeSpaceKB = $this->freeSpace / 1024;
            $this->freeSpaceMB = $this->freeSpace / (1024 * 1024);
            $this->freeSpaceGB = $this->freeSpace / (1024 * 1024 * 1024);
            $this->totalSpaceKB = $this->totalSpace / 1024;
            $this->totalSpaceMB = $this->totalSpace / (1024 * 1024);
            $this->totalSpaceGB = $this->totalSpace / (1024 * 1024 * 1024);
            $this->usedSpaceKB = $this->usedSpace / 1024;
            $this->usedSpaceMB = $this->usedSpace / (1024 * 1024);
            $this->usedSpaceGB = $this->usedSpace / (1024 * 1024 * 1024);
        }

        /**
         * Gets the path for disk information
         *
         * @return string
         */
        public function getPath(): string
        {
            return $this->path;
        }

        /**
         * Gets the free disk space in bytes
         *
         * @return float
         */
        public function getFreeSpace(): float
        {
            return $this->freeSpace;
        }

        /**
         * Gets the total disk space in bytes
         *
         * @return float
         */
        public function getTotalSpace(): float
        {
            return $this->totalSpace;
        }

        /**
         * Gets the used disk space in bytes
         *
         * @return float
         */
        public function getUsedSpace(): float
        {
            return $this->usedSpace;
        }

        /**
         * Gets the percentage of disk space used
         *
         * @return float Percentage (0-100)
         */
        public function getUsedPercentage(): float
        {
            return $this->usedPercentage;
        }

        /**
         * Gets the percentage of disk space free
         *
         * @return float Percentage (0-100)
         */
        public function getFreePercentage(): float
        {
            return $this->freePercentage;
        }

        /**
         * Gets the free space in kilobytes
         *
         * @return float
         */
        public function getFreeSpaceKB(): float
        {
            return $this->freeSpaceKB;
        }

        /**
         * Gets the free space in megabytes
         *
         * @return float
         */
        public function getFreeSpaceMB(): float
        {
            return $this->freeSpaceMB;
        }

        /**
         * Gets the free space in gigabytes
         *
         * @return float
         */
        public function getFreeSpaceGB(): float
        {
            return $this->freeSpaceGB;
        }

        /**
         * Gets the total space in kilobytes
         *
         * @return float
         */
        public function getTotalSpaceKB(): float
        {
            return $this->totalSpaceKB;
        }

        /**
         * Gets the total space in megabytes
         *
         * @return float
         */
        public function getTotalSpaceMB(): float
        {
            return $this->totalSpaceMB;
        }

        /**
         * Gets the total space in gigabytes
         *
         * @return float
         */
        public function getTotalSpaceGB(): float
        {
            return $this->totalSpaceGB;
        }

        /**
         * Gets the used space in kilobytes
         *
         * @return float
         */
        public function getUsedSpaceKB(): float
        {
            return $this->usedSpaceKB;
        }

        /**
         * Gets the used space in megabytes
         *
         * @return float
         */
        public function getUsedSpaceMB(): float
        {
            return $this->usedSpaceMB;
        }

        /**
         * Gets the used space in gigabytes
         *
         * @return float
         */
        public function getUsedSpaceGB(): float
        {
            return $this->usedSpaceGB;
        }

        /**
         * Formats a byte value to a human-readable string with appropriate units (B, KB, MB, GB, TB, PB)
         *
         * @param float $bytes The number of bytes to format
         * @param int $precision Number of decimal places to include (default: 2)
         * @return string Formatted string with value and unit (e.g., "1.5 GB", "512 MB")
         */
        public static function formatBytes(float $bytes, int $precision = 2): string
        {
            for ($i = 0; $bytes >= 1024 && $i < count(self::UNITS) - 1; $i++)
            {
                $bytes /= 1024;
            }

            $formatted = number_format($bytes, $precision, '.', '');

            if ($precision > 0 && floor($bytes) == $bytes)
            {
                $formatted = rtrim($formatted, '0');
                $formatted = rtrim($formatted, '.');
            }

            return $formatted . ' ' . self::UNITS[$i];
        }

        /**
         * Gets the free disk space formatted as a human-readable string with appropriate units
         *
         * @param int $precision Number of decimal places (default: 2)
         * @return string Formatted free space (e.g., "250 GB")
         */
        public function getFreeSpaceFormatted(int $precision = 2): string
        {
            return self::formatBytes($this->freeSpace, $precision);
        }

        /**
         * Gets the total disk space formatted as a human-readable string with appropriate units
         *
         * @param int $precision Number of decimal places (default: 2)
         * @return string Formatted total space (e.g., "500 GB")
         */
        public function getTotalSpaceFormatted(int $precision = 2): string
        {
            return self::formatBytes($this->totalSpace, $precision);
        }

        /**
         * Gets the used disk space formatted as a human-readable string with appropriate units
         *
         * @param int $precision Number of decimal places (default: 2)
         * @return string Formatted used space (e.g., "250 GB")
         */
        public function getUsedSpaceFormatted(int $precision = 2): string
        {
            return self::formatBytes($this->usedSpace, $precision);
        }

        /**
         * Converts the DiskInfo object to a formatted summary string showing disk usage statistics
         *
         * @return string Summary showing path, total, used, and free space with percentages
         */
        public function __toString(): string
        {
            return sprintf("Disk: %s | Total: %s | Used: %s (%.1f%%) | Free: %s (%.1f%%)",
                $this->path,
                $this->getTotalSpaceFormatted(),
                $this->getUsedSpaceFormatted(),
                $this->usedPercentage,
                $this->getFreeSpaceFormatted(),
                $this->freePercentage
            );
        }
    }

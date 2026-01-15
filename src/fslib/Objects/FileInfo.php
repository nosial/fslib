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

    use fslib\IOException;
    use fslib\IO;

    class FileInfo
    {
        private string $path;
        private string $absolutePath;
        private string $basename;
        private string $dirname;
        private string $extension;
        private string $filename;

        /**
         * Constructs a FileInfo object for the specified file path
         *
         * @param string $path The path to the file
         */
        public function __construct(string $path)
        {
            $this->path = IO::normalizePath($path);
            $this->absolutePath = IO::resolvePath($this->path);
            $this->basename = IO::getBasename($this->path);
            $this->dirname = IO::getDirname($this->path);
            $this->extension = IO::getExtension($this->path);
            $this->filename = IO::getFilename($this->path);
        }

        /**
         * Gets the file path
         *
         * @return string
         */
        public function getPath(): string
        {
            return $this->path;
        }

        /**
         * Gets the absolute path
         *
         * @return string
         */
        public function getAbsolutePath(): string
        {
            return $this->absolutePath;
        }

        /**
         * Gets the canonical absolute path with all symbolic links resolved
         *
         * @return string The real path with symlinks resolved
         * @throws IOException If the path doesn't exist or real path cannot be determined
         */
        public function getRealPath(): string
        {
            return IO::getRealPath($this->path);
        }

        /**
         * Checks if the file exists
         *
         * @return bool
         */
        public function exists(): bool
        {
            return IO::exists($this->path);
        }

        /**
         * Checks if the path is a file
         *
         * @return bool
         */
        public function isFile(): bool
        {
            return IO::isFile($this->path);
        }

        /**
         * Checks if the path is a directory
         *
         * @return bool
         */
        public function isDirectory(): bool
        {
            return IO::isDirectory($this->path);
        }

        /**
         * Checks if the file is readable
         *
         * @return bool
         */
        public function isReadable(): bool
        {
            return IO::isReadable($this->path);
        }

        /**
         * Checks if the file is writable
         *
         * @return bool
         */
        public function isWritable(): bool
        {
            return IO::isWritable($this->path);
        }

        /**
         * Checks if the file is executable
         *
         * @return bool
         */
        public function isExecutable(): bool
        {
            return IO::isExecutable($this->path);
        }

        /**
         * Checks if the path is a symbolic link
         *
         * @return bool
         */
        public function isSymlink(): bool
        {
            return IO::isSymlink($this->path);
        }

        /**
         * Gets the file size in bytes
         *
         * @return int
         * @throws IOException
         */
        public function getSize(): int
        {
            return IO::getFileSize($this->path);
        }

        /**
         * Gets the last modification time
         *
         * @return int Unix timestamp
         * @throws IOException
         */
        public function getModifiedTime(): int
        {
            return IO::getModifiedTime($this->path);
        }

        /**
         * Gets the last access time
         *
         * @return int Unix timestamp
         * @throws IOException
         */
        public function getAccessTime(): int
        {
            return IO::getAccessTime($this->path);
        }

        /**
         * Gets the file basename
         *
         * @param string|null $suffix Optional suffix to remove
         * @return string
         */
        public function getBasename(?string $suffix = null): string
        {
            return $suffix !== null ? IO::getBasename($this->path, $suffix) : $this->basename;
        }

        /**
         * Gets the directory name
         *
         * @return string
         */
        public function getDirname(): string
        {
            return $this->dirname;
        }

        /**
         * Gets the file extension
         *
         * @return string
         */
        public function getExtension(): string
        {
            return $this->extension;
        }

        /**
         * Gets the filename without extension
         *
         * @return string
         */
        public function getFilename(): string
        {
            return $this->filename;
        }

        /**
         * Gets the parent directory as a DirectoryInfo object
         *
         * @return DirectoryInfo
         */
        public function getParentDirectory(): DirectoryInfo
        {
            return new DirectoryInfo($this->getDirname());
        }

        /**
         * Reads and returns the entire contents of the file as a string
         *
         * @return string The complete file contents
         * @throws IOException If the file doesn't exist, is not readable, or cannot be read
         */
        public function read(): string
        {
            return IO::readFile($this->path);
        }

        /**
         * Reads the file as an array of lines, one line per array element
         *
         * @param bool $trimNewlines Whether to trim newline characters from each line (default: true)
         * @return array Array of strings, one per line
         * @throws IOException If the file doesn't exist, is not readable, or cannot be read
         */
        public function readLines(bool $trimNewlines = true): array
        {
            return IO::readFileLines($this->path, $trimNewlines);
        }

        /**
         * Writes content to the file. Creates parent directories if necessary.
         *
         * @param string $content The content to write to the file
         * @param bool $append Whether to append to existing content instead of overwriting (default: false)
         * @throws IOException If the file cannot be written or parent directory is not writable
         */
        public function write(string $content, bool $append = false): void
        {
            IO::writeFile($this->path, $content, $append);
        }

        /**
         * Copies this file to the destination path, creating parent directories if necessary
         *
         * @param string $destination The destination file path
         * @return FileInfo A new FileInfo object for the destination file
         * @throws IOException If the copy operation fails
         */
        public function copyTo(string $destination): FileInfo
        {
            IO::copy($this->path, $destination, false);
            return new FileInfo($destination);
        }

        /**
         * Moves this file to the destination path, updating this object's path
         *
         * @param string $destination The destination file path
         * @return FileInfo Returns this FileInfo object with updated path
         * @throws IOException If the move operation fails
         */
        public function moveTo(string $destination): FileInfo
        {
            IO::move($this->path, $destination);
            $this->path = IO::normalizePath($destination);
            return $this;
        }

        /**
         * Deletes this file from the filesystem
         *
         * @throws IOException If the file cannot be deleted
         */
        public function delete(): void
        {
            IO::delete($this->path);
        }

        /**
         * Touches the file, creating it if it doesn't exist or updating timestamps.
         * Creates parent directories if necessary.
         *
         * @param int|null $time Modification time as Unix timestamp (null for current time)
         * @param int|null $atime Access time as Unix timestamp (null to use $time value)
         * @throws IOException If the touch operation fails
         */
        public function touch(?int $time = null, ?int $atime = null): void
        {
            IO::touch($this->path, $time, $atime);
        }

        /**
         * Changes the file permissions. On Unix/Linux this sets the mode bits.
         * On Windows, this has limited functionality.
         *
         * @param int $mode Permissions as octal (e.g., 0644, 0755)
         * @throws IOException If permissions cannot be changed
         */
        public function chmod(int $mode): void
        {
            IO::chmod($this->path, $mode);
        }

        /**
         * Changes the file owner. Only works on Unix/Linux systems. Requires appropriate privileges.
         *
         * @param int|string $owner Username (string) or user ID (int)
         * @throws IOException If owner cannot be changed or not supported
         */
        public function chown(int|string $owner): void
        {
            IO::chown($this->path, $owner);
        }

        /**
         * Changes the file group. Only works on Unix/Linux systems. Requires appropriate privileges.
         *
         * @param int|string $group Group name (string) or group ID (int)
         * @throws IOException If group cannot be changed or not supported
         */
        public function chgrp(int|string $group): void
        {
            IO::chgrp($this->path, $group);
        }

        /**
         * Reads and returns the target path that this file points to if it's a symbolic link
         *
         * @return string The target path the symlink points to
         * @throws IOException If the file is not a symlink or cannot be read
         */
        public function readSymlink(): string
        {
            return IO::readSymlink($this->path);
        }

        /**
         * Converts the FileInfo to its normalized path string representation
         *
         * @return string The file path
         */
        public function __toString(): string
        {
            return $this->path;
        }
    }

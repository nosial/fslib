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

    class DirectoryInfo
    {
        private string $path;
        private string $absolutePath;
        private string $basename;
        private string $dirname;

        /**
         * Constructs a DirectoryInfo object for the specified directory path
         *
         * @param string $path The path to the directory
         */
        public function __construct(string $path)
        {
            $this->path = IO::normalizePath($path);
            $this->absolutePath = IO::resolvePath($this->path);
            $this->basename = IO::getBasename($this->path);
            $this->dirname = IO::getDirname($this->path);
        }

        /**
         * Gets the directory path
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
         * Checks if the directory exists
         *
         * @return bool
         */
        public function exists(): bool
        {
            return IO::exists($this->path);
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
         * Checks if the directory is readable
         *
         * @return bool
         */
        public function isReadable(): bool
        {
            return IO::isReadable($this->path);
        }

        /**
         * Checks if the directory is writable
         *
         * @return bool
         */
        public function isWritable(): bool
        {
            return IO::isWritable($this->path);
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
         * Checks if the directory is empty (contains no files or subdirectories)
         *
         * @return bool True if the directory contains no items, false otherwise
         * @throws IOException If the directory doesn't exist or is not readable
         */
        public function isEmpty(): bool
        {
            return IO::isDirectoryEmpty($this->path);
        }

        /**
         * Recursively calculates the total size of the directory and all its contents
         *
         * @return int Total size in bytes of all files in the directory tree
         * @throws IOException If the directory doesn't exist or is not readable
         */
        public function getSize(): int
        {
            return IO::getDirectorySize($this->path);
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
         * Gets the directory basename
         *
         * @return string
         */
        public function getBasename(): string
        {
            return $this->basename;
        }

        /**
         * Gets the parent directory name
         *
         * @return string
         */
        public function getDirname(): string
        {
            return $this->dirname;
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
         * Lists the contents of the directory, returning an array of filenames
         *
         * @param bool $includeHidden Whether to include hidden files (starting with .) (default: true)
         * @return array Array of filenames (not full paths), excluding . and ..
         * @throws IOException If the directory doesn't exist or is not readable
         */
        public function list(bool $includeHidden = true): array
        {
            return IO::listDirectory($this->path, $includeHidden);
        }

        /**
         * Lists directory contents as FileInfo and DirectoryInfo objects for easier manipulation
         *
         * @param bool $includeHidden Whether to include hidden files (starting with .) (default: true)
         * @return array Array of FileInfo and DirectoryInfo objects
         * @throws IOException If the directory doesn't exist or is not readable
         */
        public function listAsObjects(bool $includeHidden = true): array
        {
            $items = IO::listDirectory($this->path, $includeHidden);
            $objects = [];

            foreach ($items as $item) {
                $itemPath = IO::joinPaths($this->path, $item);

                if (IO::isDirectory($itemPath)) {
                    $objects[] = new DirectoryInfo($itemPath);
                } else {
                    $objects[] = new FileInfo($itemPath);
                }
            }

            return $objects;
        }

        /**
         * Gets all files in the directory (excludes subdirectories) as FileInfo objects
         *
         * @param bool $includeHidden Whether to include hidden files (starting with .) (default: true)
         * @return array Array of FileInfo objects
         * @throws IOException If the directory doesn't exist or is not readable
         */
        public function getFiles(bool $includeHidden = true): array
        {
            $items = IO::listDirectory($this->path, $includeHidden);
            $files = [];

            foreach ($items as $item)
            {
                $itemPath = IO::joinPaths($this->path, $item);
                if (IO::isFile($itemPath))
                {
                    $files[] = new FileInfo($itemPath);
                }
            }

            return $files;
        }

        /**
         * Gets all subdirectories in the directory (excludes files) as DirectoryInfo objects
         *
         * @param bool $includeHidden Whether to include hidden directories (starting with .) (default: true)
         * @return array Array of DirectoryInfo objects
         * @throws IOException If the directory doesn't exist or is not readable
         */
        public function getDirectories(bool $includeHidden = true): array
        {
            $items = IO::listDirectory($this->path, $includeHidden);
            $directories = [];

            foreach ($items as $item)
            {
                $itemPath = IO::joinPaths($this->path, $item);
                if (IO::isDirectory($itemPath))
                {
                    $directories[] = new DirectoryInfo($itemPath);
                }
            }

            return $directories;
        }

        /**
         * Creates this directory on the filesystem. If recursive is true, creates
         * all necessary parent directories.
         *
         * @param int $mode Permissions for the directory (Unix only, default: 0755)
         * @param bool $recursive Whether to create parent directories (default: false)
         * @throws IOException If the directory cannot be created
         */
        public function create(int $mode = 0755, bool $recursive = false): void
        {
            IO::createDirectory($this->path, $mode, $recursive);
        }

        /**
         * Copies this directory and all its contents to the destination path
         *
         * @param string $destination The destination directory path
         * @return DirectoryInfo A new DirectoryInfo object for the destination
         * @throws IOException If the copy operation fails
         */
        public function copyTo(string $destination): DirectoryInfo
        {
            IO::copy($this->path, $destination);
            return new DirectoryInfo($destination);
        }

        /**
         * Moves this directory to the destination path, updating this object's path
         *
         * @param string $destination The destination directory path
         * @return DirectoryInfo Returns this DirectoryInfo object with updated path
         * @throws IOException If the move operation fails
         */
        public function moveTo(string $destination): DirectoryInfo
        {
            IO::move($this->path, $destination);
            $this->path = IO::normalizePath($destination);
            return $this;
        }

        /**
         * Deletes this directory. If recursive is true, deletes all contents first.
         *
         * @param bool $recursive Whether to delete contents recursively (default: false)
         * @throws IOException If the directory is not empty and recursive is false, or deletion fails
         */
        public function delete(bool $recursive = false): void
        {
            IO::delete($this->path, $recursive);
        }

        /**
         * Changes the directory permissions
         *
         * @param int $mode
         * @throws IOException
         */
        public function chmod(int $mode): void
        {
            IO::chmod($this->path, $mode);
        }

        /**
         * Changes the directory owner
         *
         * @param int|string $owner
         * @throws IOException
         */
        public function chown(int|string $owner): void
        {
            IO::chown($this->path, $owner);
        }

        /**
         * Changes the directory group
         *
         * @param int|string $group
         * @throws IOException
         */
        public function chgrp(int|string $group): void
        {
            IO::chgrp($this->path, $group);
        }

        /**
         * Reads the symlink target if this is a symlink
         *
         * @return string
         * @throws IOException
         */
        public function readSymlink(): string
        {
            return IO::readSymlink($this->path);
        }

        /**
         * Gets a FileInfo object for a file within this directory
         *
         * @param string $filename The name of the file (not a full path)
         * @return FileInfo A FileInfo object for the file path
         */
        public function getFile(string $filename): FileInfo
        {
            return new FileInfo(IO::joinPaths($this->path, $filename));
        }

        /**
         * Gets a DirectoryInfo object for a subdirectory within this directory
         *
         * @param string $dirname The name of the subdirectory (not a full path)
         * @return DirectoryInfo A DirectoryInfo object for the subdirectory path
         */
        public function getDirectory(string $dirname): DirectoryInfo
        {
            return new DirectoryInfo(IO::joinPaths($this->path, $dirname));
        }

        /**
         * Converts the DirectoryInfo to its normalized path string representation
         *
         * @return string The directory path
         */
        public function __toString(): string
        {
            return $this->path;
        }
    }

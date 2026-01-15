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
    use fslib\IOException;

    class PathInfo
    {
        private string $path;
        private string $normalizedPath;
        private string $absolutePath;
        private bool $isAbsolute;
        private string $basename;
        private string $dirname;
        private string $extension;
        private string $filename;

        /**
         * Constructs a PathInfo object and analyzes the given path, extracting all components
         *
         * @param string $path The path to analyze (can be relative or absolute)
         */
        public function __construct(string $path)
        {
            $this->path = $path;
            $this->normalizedPath = IO::normalizePath($path);
            $this->absolutePath = IO::resolvePath($path);
            $this->isAbsolute = IO::isAbsolutePath($path);
            $this->basename = IO::getBasename($path);
            $this->dirname = IO::getDirname($path);
            $this->extension = IO::getExtension($path);
            $this->filename = IO::getFilename($path);
        }

        /**
         * Gets the path
         *
         * @return string
         */
        public function getPath(): string
        {
            return $this->path;
        }

        /**
         * Gets the normalized path
         *
         * @return string
         */
        public function getNormalizedPath(): string
        {
            return $this->normalizedPath;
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
         * Checks if the path is absolute
         *
         * @return bool
         */
        public function isAbsolute(): bool
        {
            return $this->isAbsolute;
        }

        /**
         * Gets the basename (filename with extension), optionally removing a suffix
         *
         * @param string|null $suffix Optional suffix to remove from the basename
         * @return string The basename of the path
         */
        public function getBasename(?string $suffix = null): string
        {
            return $suffix !== null ? IO::getBasename($this->normalizedPath, $suffix) : $this->basename;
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
         * Gets the parent directory of this path as a new PathInfo object
         *
         * @return PathInfo A PathInfo object representing the parent directory
         */
        public function getParent(): PathInfo
        {
            return new PathInfo($this->dirname);
        }

        /**
         * Joins this path with additional path components to create a new path
         *
         * @param string ...$parts One or more path parts to join with this path
         * @return PathInfo A new PathInfo object with the joined path
         */
        public function join(string ...$parts): PathInfo
        {
            return new PathInfo(IO::joinPaths($this->normalizedPath, ...$parts));
        }

        /**
         * Checks if the path exists
         *
         * @return bool
         */
        public function exists(): bool
        {
            return IO::exists($this->normalizedPath);
        }

        /**
         * Converts this PathInfo to a FileInfo object for file-specific operations
         *
         * @return FileInfo A FileInfo object for the same path
         */
        public function toFileInfo(): FileInfo
        {
            return new FileInfo($this->normalizedPath);
        }

        /**
         * Converts this PathInfo to a DirectoryInfo object for directory-specific operations
         *
         * @return DirectoryInfo A DirectoryInfo object for the same path
         */
        public function toDirectoryInfo(): DirectoryInfo
        {
            return new DirectoryInfo($this->normalizedPath);
        }

        /**
         * Converts this PathInfo to a DiskInfo object for disk space information
         *
         * @return DiskInfo A DiskInfo object for the filesystem containing this path
         * @throws IOException If disk information cannot be retrieved
         */
        public function toDiskInfo(): DiskInfo
        {
            return new DiskInfo($this->normalizedPath);
        }

        /**
         * Converts the PathInfo to its normalized path string representation
         *
         * @return string The normalized path
         */
        public function __toString(): string
        {
            return $this->normalizedPath;
        }
    }

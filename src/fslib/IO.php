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

    namespace fslib;

    use fslib\Objects\FileInfo;
    use fslib\Objects\DirectoryInfo;
    use fslib\Objects\DiskInfo;
    use fslib\Objects\PathInfo;
    use LogLib2\Logger;

    /**
     * IO class provides a comprehensive set of file system operations with consistent error handling
     * and cross-platform path normalization. All methods handle path normalization automatically.
     */
    class IO
    {
        private static ?Logger $logger = null;

        /**
         * Gets the logger instance for the filesystem library
         *
         * @return Logger The logger instance for logging filesystem operations
         */
        private static function getLogger(): Logger
        {
            if (self::$logger === null)
            {
                self::$logger = new Logger('net.nosial.fslib');
            }

            return self::$logger;
        }

        /**
         * Normalizes a path to use the correct directory separator for the current OS
         * and removes redundant separators. Handles both Unix (/) and Windows (\) separators.
         *
         * @param string $path The path to normalize
         * @return string The normalized path with consistent directory separators
         */
        public static function normalizePath(string $path): string
        {
            if (empty($path))
            {
                return $path;
            }

            // Convert all separators to the system's directory separator
            $path = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $path);

            // Remove duplicate separators
            $path = preg_replace('#' . preg_quote(DIRECTORY_SEPARATOR, '#') . '+#', DIRECTORY_SEPARATOR, $path);

            // Handle trailing separator (keep it if it's a root path)
            if (strlen($path) > 1 && substr($path, -1) === DIRECTORY_SEPARATOR)
            {
                $path = rtrim($path, DIRECTORY_SEPARATOR);
            }

            return $path;
        }

        /**
         * Resolves a path to an absolute path, converting relative paths to absolute
         * paths based on the current working directory
         *
         * @param string $path The path to resolve (can be relative or absolute)
         * @return string The absolute path
         */
        public static function resolvePath(string $path): string
        {
            self::getLogger()->verbose("Resolving path: $path");
            $path = self::normalizePath($path);

            if (self::isAbsolutePath($path))
            {
                self::getLogger()->debug("Path is already absolute: $path");
                return $path;
            }

            $resolved = self::normalizePath(getcwd() . DIRECTORY_SEPARATOR . $path);
            self::getLogger()->debug("Resolved path: $resolved");
            return $resolved;
        }

        /**
         * Checks if a path is absolute. On Windows, checks for drive letters (C:) or UNC paths (\\server).
         * On Unix/Linux, checks for leading slash (/)
         *
         * @param string $path The path to check
         * @return bool True if the path is absolute, false otherwise
         */
        public static function isAbsolutePath(string $path): bool
        {
            if (empty($path))
            {
                return false;
            }

            // Windows: Check for drive letter (C:) or UNC path (\\server)
            if (DIRECTORY_SEPARATOR === '\\')
            {
                return preg_match('/^[a-zA-Z]:/', $path) || str_starts_with($path, '\\\\');
            }

            // Unix: Check for leading slash
            return $path[0] === '/';
        }

        /**
         * Checks if a file or directory exists on the filesystem
         *
         * @param string $path The path to check for existence
         * @param bool $normalizePath Whether to normalize the path (default: true)
         * @return bool True if the path exists, false otherwise
         */
        public static function exists(string $path, bool $normalizePath=true): bool
        {
            $normalized = $normalizePath ? self::normalizePath($path) : $path;
            $exists = file_exists($normalized);
            self::getLogger()->debug("Checking if path exists: $normalized - Result: " . ($exists ? 'true' : 'false'));
            return $exists;
        }

        /**
         * Checks if the given path points to a regular file (not a directory or symlink)
         *
         * @param string $path The path to check
         * @param bool $normalizePath Whether to normalize the path (default: true)
         * @return bool True if the path is a file, false otherwise
         */
        public static function isFile(string $path, bool $normalizePath=true): bool
        {
            return is_file($normalizePath ? self::normalizePath($path) : $path);
        }

        /**
         * Checks if the given path points to a directory
         *
         * @param string $path The path to check
         * @param bool $normalizePath Whether to normalize the path (default: true)
         * @return bool True if the path is a directory, false otherwise
         */
        public static function isDirectory(string $path, bool $normalizePath=true): bool
        {
            return is_dir($normalizePath ? self::normalizePath($path) : $path);
        }

        /**
         * Checks if the path has read permissions for the current user
         *
         * @param string $path The path to check
         * @param bool $normalizePath Whether to normalize the path (default: true)
         * @return bool True if the path is readable, false otherwise
         */
        public static function isReadable(string $path, bool $normalizePath=true): bool
        {
            return is_readable($normalizePath ? self::normalizePath($path) : $path);
        }

        /**
         * Checks if the path has write permissions for the current user
         *
         * @param string $path The path to check
         * @param bool $normalizePath Whether to normalize the path (default: true)
         * @return bool True if the path is writable, false otherwise
         */
        public static function isWritable(string $path, bool $normalizePath=true): bool
        {
            return is_writable($normalizePath ? self::normalizePath($path) : $path);
        }

        /**
         * Checks if the file has execute permissions for the current user
         *
         * @param string $path The path to check
         * @param bool $normalizePath Whether to normalize the path (default: true)
         * @return bool True if the file is executable, false otherwise
         */
        public static function isExecutable(string $path, bool $normalizePath=true): bool
        {
            return is_executable($normalizePath ? self::normalizePath($path) : $path);
        }

        /**
         * Gets the file size in bytes. Works only with files, not directories.
         *
         * @param string $path The path to the file
         * @param bool $normalizePath Whether to normalize the path (default: true)
         * @return int The file size in bytes
         * @throws IOException If the file doesn't exist, is not a file, or cannot be read
         */
        public static function getFileSize(string $path, bool $normalizePath=true): int
        {
            $path = $normalizePath ? self::normalizePath($path) : $path;
            self::getLogger()->verbose("Getting file size: $path");

            if (!self::exists($path, false))
            {
                throw new IOException($path, "File or directory does not exist");
            }

            if (!self::isFile($path, false))
            {
                throw new IOException($path, "Path is not a file");
            }

            $size = @filesize($path);
            if ($size === false)
            {
                throw new IOException($path, "Failed to get file size");
            }

            self::getLogger()->debug("File size for $path: $size bytes");
            return $size;
        }

        /**
         * Gets the last modification time of a file or directory
         *
         * @param string $path The path to check
         * @param bool $normalizePath Whether to normalize the path (default: true)
         * @return int Unix timestamp of the last modification time
         * @throws IOException If the path doesn't exist or the modification time cannot be retrieved
         */
        public static function getModifiedTime(string $path, bool $normalizePath=true): int
        {
            $path = $normalizePath ? self::normalizePath($path) : $path;

            if (!self::exists($path, false))
            {
                throw new IOException($path, "File or directory does not exist");
            }

            $time = @filemtime($path);
            if ($time === false)
            {
                throw new IOException($path, "Failed to get modification time");
            }

            return $time;
        }

        /**
         * Gets the last access time of a file or directory
         *
         * @param string $path The path to check
         * @param bool $normalizePath Whether to normalize the path (default: true)
         * @return int Unix timestamp of the last access time
         * @throws IOException If the path doesn't exist or the access time cannot be retrieved
         */
        public static function getAccessTime(string $path, bool $normalizePath=true): int
        {
            $path = $normalizePath ? self::normalizePath($path) : $path;

            if (!self::exists($path, false))
            {
                throw new IOException($path, "File or directory does not exist");
            }

            $time = @fileatime($path);
            if ($time === false)
            {
                throw new IOException($path, "Failed to get access time");
            }

            return $time;
        }

        /**
         * Reads the entire contents of a file into a string
         *
         * @param string $path The path to the file to read
         * @param bool $normalizePath Whether to normalize the path (default: true)
         * @return string The complete file contents
         * @throws IOException If the file doesn't exist, is not readable, or cannot be read
         */
        public static function readFile(string $path, bool $normalizePath=true): string
        {
            $path = $normalizePath ? self::normalizePath($path) : $path;
            self::getLogger()->verbose("Reading file: $path");

            if (!self::exists($path, false))
            {
                throw new IOException($path, "File does not exist");
            }

            if (!self::isFile($path, false))
            {
                throw new IOException($path, "Path is not a file");
            }

            if (!self::isReadable($path, false))
            {
                throw new IOException($path, "File is not readable");
            }

            $content = @file_get_contents($path);
            if ($content === false)
            {
                throw new IOException($path, "Failed to read file");
            }

            self::getLogger()->debug("Successfully read file $path (" . strlen($content) . " bytes)");
            return $content;
        }

        /**
         * Reads a file into an array where each element is a line from the file
         *
         * @param string $path The path to the file to read
         * @param bool $trimNewlines Whether to trim newline characters from each line (default: true)
         * @param bool $normalizePath Whether to normalize the path (default: true)
         * @return array Array of strings, one per line
         * @throws IOException If the file doesn't exist, is not readable, or cannot be read
         */
        public static function readFileLines(string $path, bool $trimNewlines = true, bool $normalizePath=true): array
        {
            $path = $normalizePath ? self::normalizePath($path) : $path;
            self::getLogger()->verbose("Reading file lines: $path");

            if (!self::exists($path, false))
            {
                throw new IOException($path, "File does not exist");
            }

            if (!self::isFile($path, false))
            {
                throw new IOException($path, "Path is not a file");
            }

            if (!self::isReadable($path, false))
            {
                throw new IOException($path, "File is not readable");
            }

            $lines = @file($path, $trimNewlines ? FILE_IGNORE_NEW_LINES : 0);
            if ($lines === false)
            {
                throw new IOException($path, "Failed to read file");
            }

            self::getLogger()->debug("Read " . count($lines) . " lines from $path");
            return $lines;
        }

        /**
         * Writes content to a file, creating parent directories if necessary.
         * Optionally appends to existing content instead of overwriting.
         *
         * @param string $path The path to the file
         * @param string $content The content to write
         * @param bool $append Whether to append to the file instead of overwriting (default: false)
         * @param bool $normalizePath Whether to normalize the path (default: true)
         * @throws IOException If the parent directory is not writable or the write operation fails
         */
        public static function writeFile(string $path, string $content, bool $append = false, bool $normalizePath=true): void
        {
            $path = $normalizePath ? self::normalizePath($path) : $path;
            self::getLogger()->verbose("Writing to file: $path (append=" . ($append ? 'true' : 'false') . ")");

            // Ensure parent directory exists
            $parentDir = dirname($path);
            if (!self::exists($parentDir, false))
            {
                self::createDirectory($parentDir, 0755, true, false);
            }

            // Check if parent directory is writable
            if (!self::isWritable($parentDir, false))
            {
                throw new IOException($path, "Parent directory is not writable");
            }

            // Check if file exists and is writable
            if (self::exists($path, false))
            {
                if (!self::isFile($path, false))
                {
                    throw new IOException($path, "Path exists but is not a file");
                }

                if (!self::isWritable($path, false))
                {
                    throw new IOException($path, "File is not writable");
                }
            }

            $result = @file_put_contents($path, $content, ($append ? FILE_APPEND : 0));
            if ($result === false)
            {
                throw new IOException($path, "Failed to write to file");
            }

            self::getLogger()->debug("Successfully wrote " . strlen($content) . " bytes to $path");
        }

        /**
         * Creates a directory, optionally creating parent directories recursively
         *
         * @param string $path The directory path to create
         * @param int $mode Permissions for the directory (Unix only, default: 0755)
         * @param bool $recursive Whether to create parent directories if they don't exist (default: false)
         * @param bool $normalizePath Whether to normalize the path (default: true)
         * @throws IOException If the directory cannot be created or already exists as a non-directory
         */
        public static function createDirectory(string $path, int $mode = 0755, bool $recursive = false, bool $normalizePath=true): void
        {
            $path = $normalizePath ? self::normalizePath($path) : $path;
            self::getLogger()->verbose("Creating directory: $path (mode=" . decoct($mode) . ", recursive=" . ($recursive ? 'true' : 'false') . ")");

            if (self::exists($path, false))
            {
                if (!self::isDirectory($path, false))
                {
                    throw new IOException($path, "Path exists but is not a directory");
                }

                self::getLogger()->debug("Directory already exists: $path");
                return; // Directory already exists
            }

            // Check if parent exists when not recursive
            $parentDir = dirname($path);

            if (!$recursive)
            {
                if (!self::exists($parentDir, false))
                {
                    throw new IOException($path, "Parent directory does not exist");
                }

                if (!self::isWritable($parentDir, false))
                {
                    throw new IOException($path, "Parent directory is not writable");
                }
            }
            else
            {
                // Check if we can create the parent chain
                if (!self::exists($parentDir, false))
                {
                    $ancestor = $parentDir;
                    while (!self::exists($ancestor, false) && $ancestor !== dirname($ancestor))
                    {
                        $ancestor = dirname($ancestor);
                    }

                    if (!self::isWritable($ancestor, false))
                    {
                        throw new IOException($path, "Cannot create directory: ancestor '$ancestor' is not writable");
                    }
                }
            }

            if (!@mkdir($path, $mode, $recursive))
            {
                throw new IOException($path, "Failed to create directory");
            }

            self::getLogger()->debug("Successfully created directory: $path");
        }

        /**
         * Copies a file or directory from source to destination. For directories, copies recursively
         * if the recursive flag is set.
         *
         * @param string $source The source file or directory path
         * @param string $destination The destination path
         * @param bool $recursive Whether to copy directories recursively (default: true)
         * @param bool $normalizePath Whether to normalize the paths (default: true)
         * @throws IOException If the source doesn't exist, is not readable, or the copy operation fails
         */
        public static function copy(string $source, string $destination, bool $recursive = true, bool $normalizePath=true): void
        {
            $source = $normalizePath ? self::normalizePath($source) : $source;
            $destination = $normalizePath ? self::normalizePath($destination) : $destination;
            self::getLogger()->verbose("Copying from $source to $destination (recursive=" . ($recursive ? 'true' : 'false') . ")");

            if (!self::exists($source, false))
            {
                throw new IOException($source, "Source does not exist");
            }

            // If source and destination are the same, nothing to do
            if ($source === $destination)
            {
                self::getLogger()->debug("Source and destination are the same, nothing to copy");
                return;
            }

            if (!self::isReadable($source, false))
            {
                throw new IOException($source, "Source is not readable");
            }

            if (self::isFile($source, false))
            {
                self::copyFile($source, $destination);
                self::getLogger()->debug("Successfully copied file from $source to $destination");
            }
            elseif (self::isDirectory($source, false))
            {
                if (!$recursive)
                {
                    throw new IOException($source, "Cannot copy directory without recursive flag");
                }

                self::copyDirectory($source, $destination);
                self::getLogger()->debug("Successfully copied directory from $source to $destination");
            }
            else
            {
                throw new IOException($source, "Source is neither a file nor a directory");
            }
        }

        /**
         * Copies a single file to the destination, creating parent directories if needed
         *
         * @param string $source The source file path
         * @param string $destination The destination file path
         * @throws IOException If the copy operation fails or destination is not writable
         */
        private static function copyFile(string $source, string $destination): void
        {
            // Ensure destination directory exists
            $destDir = dirname($destination);
            if (!self::exists($destDir, false))
            {
                self::createDirectory($destDir, 0755, true, false);
            }

            if (!self::isWritable($destDir, false))
            {
                throw new IOException($destDir, "Destination directory is not writable");
            }

            // Check if destination exists
            if (self::exists($destination, false))
            {
                if (self::isDirectory($destination, false))
                {
                    throw new IOException($destination, "Destination is a directory");
                }

                if (!self::isWritable($destination, false))
                {
                    throw new IOException($destination, "Destination file is not writable");
                }
            }

            if (!@copy($source, $destination))
            {
                throw new IOException($source, "Failed to copy file to '$destination'");
            }
        }

        /**
         * Copies a directory and all its contents recursively to the destination
         *
         * @param string $source The source directory path
         * @param string $destination The destination directory path
         * @throws IOException If the copy operation fails or destination is not writable
         */
        private static function copyDirectory(string $source, string $destination): void
        {
            if (!self::exists($destination, false))
            {
                self::createDirectory($destination, 0755, true, false);
            }

            if (!self::isDirectory($destination, false))
            {
                throw new IOException($destination, "Destination exists but is not a directory");
            }

            if (!self::isWritable($destination, false))
            {
                throw new IOException($destination, "Destination directory is not writable");
            }

            $items = self::listDirectory($source, true, false);

            foreach ($items as $item)
            {
                $sourcePath = $source . DIRECTORY_SEPARATOR . $item;
                $destPath = $destination . DIRECTORY_SEPARATOR . $item;

                if (self::isDirectory($sourcePath, false))
                {
                    self::copyDirectory($sourcePath, $destPath);
                }
                else
                {
                    self::copyFile($sourcePath, $destPath);
                }
            }
        }

        /**
         * Moves (renames) a file or directory from source to destination. Creates the destination
         * parent directory if it doesn't exist.
         *
         * @param string $source The source file or directory path
         * @param string $destination The destination path
         * @param bool $normalizePath Whether to normalize the paths (default: true)
         * @throws IOException If the source doesn't exist, destination already exists, or move fails
         */
        public static function move(string $source, string $destination, bool $normalizePath=true): void
        {
            $source = $normalizePath ? self::normalizePath($source) : $source;
            $destination = $normalizePath ? self::normalizePath($destination) : $destination;
            self::getLogger()->verbose("Moving from $source to $destination");

            if (!self::exists($source, false))
            {
                throw new IOException($source, "Source does not exist");
            }

            // If source and destination are the same, nothing to do
            if ($source === $destination)
            {
                self::getLogger()->debug("Source and destination are the same, nothing to move");
                return;
            }

            // Ensure destination directory exists
            $destDir = dirname($destination);
            if (!self::exists($destDir, false))
            {
                self::createDirectory($destDir, 0755, true, false);
            }

            if (!self::isWritable($destDir, false))
            {
                throw new IOException($destDir, "Destination directory is not writable");
            }

            // Check if source parent is writable (needed for move)
            $sourceDir = dirname($source);
            if (!self::isWritable($sourceDir, false))
            {
                throw new IOException($sourceDir, "Source parent directory is not writable");
            }

            if (self::exists($destination, false))
            {
                throw new IOException($destination, "Destination already exists");
            }

            if (!@rename($source, $destination))
            {
                throw new IOException($source, "Failed to move to '$destination'");
            }

            self::getLogger()->debug("Successfully moved from $source to $destination");
        }

        /**
         * Deletes a file or directory. For directories, the recursive flag must be set to true
         * to delete non-empty directories.
         *
         * @param string $path The path to delete
         * @param bool $recursive Whether to delete directories recursively (default: false)
         * @param bool $normalizePath Whether to normalize the path (default: true)
         * @throws IOException If the parent directory is not writable or deletion fails
         */
        public static function delete(string $path, bool $recursive = false, bool $normalizePath=true): void
        {
            $path = $normalizePath ? self::normalizePath($path) : $path;
            self::getLogger()->verbose("Deleting path: $path (recursive=" . ($recursive ? 'true' : 'false') . ")");

            if (!self::exists($path, false))
            {
                self::getLogger()->debug("Path does not exist, nothing to delete: $path");
                return; // Already deleted, treat as success
            }

            $parentDir = dirname($path);
            if (!self::isWritable($parentDir, false))
            {
                throw new IOException($path, "Parent directory is not writable");
            }

            if (self::isFile($path, false))
            {
                $result = @unlink($path);
                if (!$result) {
                    throw new IOException($path, "Failed to delete file");
                }
                self::getLogger()->debug("Successfully deleted file: $path");
            }
            elseif (self::isDirectory($path, false))
            {
                if ($recursive)
                {
                    self::deleteDirectory($path);
                    self::getLogger()->debug("Successfully deleted directory recursively: $path");
                }
                else
                {
                    // Try to delete empty directory
                    $result = @rmdir($path);
                    if (!$result)
                    {
                        throw new IOException($path, "Failed to delete directory (directory may not be empty)");
                    }
                    self::getLogger()->debug("Successfully deleted empty directory: $path");
                }
            }
            else
            {
                throw new IOException($path, "Path is neither a file nor a directory");
            }
        }

        /**
         * Deletes a directory and all its contents recursively, removing all files
         * and subdirectories before removing the directory itself
         *
         * @param string $path The directory path to delete
         * @throws IOException If any file or directory cannot be deleted
         */
        private static function deleteDirectory(string $path): void
        {
            $items = self::listDirectory($path, true, false);

            foreach ($items as $item)
            {
                $itemPath = $path . DIRECTORY_SEPARATOR . $item;
                if (self::isDirectory($itemPath, false))
                {
                    self::deleteDirectory($itemPath);
                }
                else
                {
                    $result = @unlink($itemPath);
                    if (!$result)
                    {
                        throw new IOException($itemPath, "Failed to delete file during recursive directory deletion");
                    }
                }
            }

            if (!@rmdir($path))
            {
                throw new IOException($path, "Failed to delete directory");
            }
        }

        /**
         * Lists the contents of a directory, returning an array of filenames. Excludes
         * the current (.) and parent (..) directory entries.
         *
         * @param string $path The directory path to list
         * @param bool $includeHidden Whether to include hidden files (starting with .) (default: true)
         * @param bool $normalizePath Whether to normalize the path (default: true)
         * @return array Array of filenames (not full paths), excluding . and ..
         * @throws IOException If the directory doesn't exist, is not a directory, or is not readable
         */
        public static function listDirectory(string $path, bool $includeHidden = true, bool $normalizePath=true): array
        {
            $path = $normalizePath ? self::normalizePath($path) : $path;
            self::getLogger()->verbose("Listing directory: $path (includeHidden=" . ($includeHidden ? 'true' : 'false') . ")");

            if (!self::exists($path, false))
            {
                throw new IOException($path, "Directory does not exist");
            }

            if (!self::isDirectory($path, false))
            {
                throw new IOException($path, "Path is not a directory");
            }

            if (!self::isReadable($path, false))
            {
                throw new IOException($path, "Directory is not readable");
            }

            $items = @scandir($path);

            if ($items === false)
            {
                throw new IOException($path, "Failed to list directory");
            }

            // Remove . and ..
            $items = array_filter($items, function($item) use ($includeHidden)
            {
                if ($item === '.' || $item === '..')
                {
                    return false;
                }

                if (!$includeHidden && $item[0] === '.')
                {
                    return false;
                }

                return true;
            });

            $result = array_values($items);
            self::getLogger()->debug("Listed " . count($result) . " items in directory: $path");
            return $result;
        }

        /**
         * Gets the canonical absolute pathname, resolving all symbolic links and relative
         * references (., ..) in the path
         *
         * @param string $path The path to resolve
         * @param bool $normalizePath Whether to normalize the path (default: true)
         * @return string The canonical absolute path with all symlinks resolved
         * @throws IOException If the path doesn't exist or the real path cannot be determined
         */
        public static function getRealPath(string $path, bool $normalizePath=true): string
        {
            $path = $normalizePath ? self::normalizePath($path) : $path;

            if (!self::exists($path, false))
            {
                throw new IOException($path, "Path does not exist");
            }

            $realPath = @realpath($path);

            if ($realPath === false)
            {
                throw new IOException($path, "Failed to get real path");
            }

            return self::normalizePath($realPath);
        }

        /**
         * Creates a symbolic link at the specified link path pointing to the target path.
         * Creates parent directories for the link if necessary.
         *
         * @param string $target The target path the symlink will point to (can be relative or absolute)
         * @param string $link The path where the symlink will be created
         * @param bool $normalizePath Whether to normalize the paths (default: true)
         * @throws IOException If the link path already exists or the symlink cannot be created
         */
        public static function createSymlink(string $target, string $link, bool $normalizePath=true): void
        {
            $target = $normalizePath ? self::normalizePath($target) : $target;
            $link = $normalizePath ? self::normalizePath($link) : $link;

            if (self::exists($link, false))
            {
                throw new IOException($link, "Link path already exists");
            }

            $linkDir = dirname($link);
            if (!self::exists($linkDir, false))
            {
                self::createDirectory($linkDir, 0755, true, false);
            }

            if (!self::isWritable($linkDir, false))
            {
                throw new IOException($link, "Link parent directory is not writable");
            }

            if (!@symlink($target, $link))
            {
                throw new IOException($link, "Failed to create symbolic link to '$target'");
            }
        }

        /**
         * Checks if the given path is a symbolic link (symlink)
         *
         * @param string $path The path to check
         * @param bool $normalizePath Whether to normalize the path (default: true)
         * @return bool True if the path is a symbolic link, false otherwise
         */
        public static function isSymlink(string $path, bool $normalizePath=true): bool
        {
            return is_link($normalizePath ? self::normalizePath($path) : $path);
        }

        /**
         * Reads and returns the target path that a symbolic link points to
         *
         * @param string $path The path to the symbolic link
         * @param bool $normalizePath Whether to normalize the path (default: true)
         * @return string The target path the symlink points to
         * @throws IOException If the path doesn't exist, is not a symlink, or cannot be read
         */
        public static function readSymlink(string $path, bool $normalizePath=true): string
        {
            $path = $normalizePath ? self::normalizePath($path) : $path;

            if (!self::exists($path, false))
            {
                throw new IOException($path, "Symlink does not exist");
            }

            if (!self::isSymlink($path, false))
            {
                throw new IOException($path, "Path is not a symbolic link");
            }

            $target = @readlink($path);

            if ($target === false)
            {
                throw new IOException($path, "Failed to read symbolic link");
            }

            return self::normalizePath($target);
        }

        /**
         * Changes the permissions (mode) of a file or directory. On Unix/Linux systems this
         * sets the file mode bits. On Windows, this has limited functionality.
         *
         * @param string $path The path to change permissions for
         * @param int $mode Permissions as octal (e.g., 0755, 0644). Ignored on Windows.
         * @param bool $normalizePath Whether to normalize the path (default: true)
         * @throws IOException If the path doesn't exist or permissions cannot be changed
         */
        public static function chmod(string $path, int $mode, bool $normalizePath=true): void
        {
            $path = $normalizePath ? self::normalizePath($path) : $path;

            if (!self::exists($path, false))
            {
                throw new IOException($path, "Path does not exist");
            }

            // On Windows, chmod has limited functionality
            $result = @chmod($path, $mode);

            if (!$result)
            {
                throw new IOException($path, "Failed to change permissions");
            }
        }

        /**
         * Changes the owner of a file or directory. Only works on Unix/Linux systems.
         * Requires appropriate privileges (typically root).
         *
         * @param string $path The path to change ownership for
         * @param int|string $owner Username (string) or user ID (int)
         * @param bool $normalizePath Whether to normalize the path (default: true)
         * @throws IOException If the path doesn't exist, owner cannot be changed, or not supported
         */
        public static function chown(string $path, int|string $owner, bool $normalizePath=true): void
        {
            $path = $normalizePath ? self::normalizePath($path) : $path;

            if (!self::exists($path, false))
            {
                throw new IOException($path, "Path does not exist");
            }

            // Only works on Unix systems
            $result = @chown($path, $owner);

            if (!$result)
            {
                throw new IOException($path, "Failed to change owner (may not be supported on this system)");
            }
        }

        /**
         * Changes the group of a file or directory. Only works on Unix/Linux systems.
         * Requires appropriate privileges.
         *
         * @param string $path The path to change group for
         * @param int|string $group Group name (string) or group ID (int)
         * @param bool $normalizePath Whether to normalize the path (default: true)
         * @throws IOException If the path doesn't exist, group cannot be changed, or not supported
         */
        public static function chgrp(string $path, int|string $group, bool $normalizePath=true): void
        {
            $path = $normalizePath ? self::normalizePath($path) : $path;

            if (!self::exists($path, false))
            {
                throw new IOException($path, "Path does not exist");
            }

            // Only works on Unix systems
            if (!@chgrp($path, $group))
            {
                throw new IOException($path, "Failed to change group (may not be supported on this system)");
            }
        }

        /**
         * Touches a file, creating it if it doesn't exist or updating its modification and
         * access times if it does exist. Creates parent directories if necessary.
         *
         * @param string $path The path to the file to touch
         * @param int|null $time Modification time as Unix timestamp (null for current time)
         * @param int|null $atime Access time as Unix timestamp (null to use $time value)
         * @param bool $normalizePath Whether to normalize the path (default: true)
         * @throws IOException If parent directory is not writable or touch operation fails
         */
        public static function touch(string $path, ?int $time = null, ?int $atime = null, bool $normalizePath=true): void
        {
            $path = $normalizePath ? self::normalizePath($path) : $path;

            // Ensure parent directory exists
            $parentDir = dirname($path);
            if (!self::exists($parentDir, false))
            {
                self::createDirectory($parentDir, 0755, true, false);
            }

            if (!self::isWritable($parentDir, false))
            {
                throw new IOException($path, "Parent directory is not writable");
            }

            if (self::exists($path, false) && !self::isWritable($path, false))
            {
                throw new IOException($path, "File exists but is not writable");
            }

            if (!(($time === null && $atime === null) ? @touch($path) : @touch($path, $time, $atime)))
            {
                throw new IOException($path, "Failed to touch file");
            }
        }

        /**
         * Gets the trailing name component of a path (filename with extension)
         *
         * @param string $path The input path
         * @param string|null $suffix Optionally remove a trailing suffix from the basename
         * @param bool $normalizePath Whether to normalize the path (default: true)
         * @return string The basename of the path
         */
        public static function getBasename(string $path, ?string $suffix = null, bool $normalizePath=true): string
        {
            $path = $normalizePath ? self::normalizePath($path) : $path;
            return $suffix === null ? basename($path) : basename($path, $suffix);
        }

        /**
         * Gets the parent directory path of a given path
         *
         * @param string $path The path to get the directory name from
         * @param bool $normalizePath Whether to normalize the path (default: true)
         * @return string The parent directory path
         */
        public static function getDirname(string $path, bool $normalizePath=true): string
        {
            return dirname($normalizePath ? self::normalizePath($path) : $path);
        }

        /**
         * Gets the file extension from a path (without the leading dot)
         *
         * @param string $path The path to extract the extension from
         * @param bool $normalizePath Whether to normalize the path (default: true)
         * @return string The file extension (e.g., "txt", "php") or empty string if no extension
         */
        public static function getExtension(string $path, bool $normalizePath=true): string
        {
            return pathinfo($normalizePath ? self::normalizePath($path) : $path, PATHINFO_EXTENSION);
        }

        /**
         * Gets the filename without the extension from a path
         *
         * @param string $path The path to extract the filename from
         * @param bool $normalizePath Whether to normalize the path (default: true)
         * @return string The filename without extension (e.g., "document" from "document.txt")
         */
        public static function getFilename(string $path, bool $normalizePath=true): string
        {
            return pathinfo($normalizePath ? self::normalizePath($path) : $path, PATHINFO_FILENAME);
        }

        /**
         * Joins multiple path components intelligently, handling both relative and absolute paths.
         * If an absolute path is encountered in the middle, it replaces all previous parts.
         *
         * @param string ...$parts Variable number of path parts to join
         * @return string The joined and normalized path
         */
        public static function joinPaths(string ...$parts): string
        {
            if (empty($parts))
            {
                return '';
            }

            $result = array_shift($parts);

            foreach ($parts as $part)
            {
                if (empty($part))
                {
                    continue;
                }

                // If part is absolute, it replaces everything before it
                if (self::isAbsolutePath($part))
                {
                    $result = $part;
                }
                else
                {
                    $result = rtrim($result, '/\\') . DIRECTORY_SEPARATOR . ltrim($part, '/\\');
                }
            }

            return self::normalizePath($result);
        }

        /**
         * Recursively calculates the total size of a directory by summing the sizes
         * of all files and subdirectories within it
         *
         * @param string $path The directory path to calculate size for
         * @param bool $normalizePath Whether to normalize the path (default: true)
         * @return int Total size in bytes of all files in the directory tree
         * @throws IOException If the directory doesn't exist, is not a directory, or is not readable
         */
        public static function getDirectorySize(string $path, bool $normalizePath=true): int
        {
            $path = $normalizePath ? self::normalizePath($path) : $path;
            self::getLogger()->verbose("Calculating directory size: $path");

            if (!self::exists($path, false))
            {
                throw new IOException($path, "Directory does not exist");
            }

            if (!self::isDirectory($path, false))
            {
                throw new IOException($path, "Path is not a directory");
            }

            if (!self::isReadable($path, false))
            {
                throw new IOException($path, "Directory is not readable");
            }

            $size = 0;
            $items = self::listDirectory($path, true, false);

            foreach ($items as $item)
            {
                $itemPath = $path . DIRECTORY_SEPARATOR . $item;
                if (self::isDirectory($itemPath, false))
                {
                    $size += self::getDirectorySize($itemPath, false);
                }
                else
                {
                    $size += self::getFileSize($itemPath, false);
                }
            }

            self::getLogger()->debug("Directory size for $path: $size bytes");
            return $size;
        }

        /**
         * Checks if a directory is empty (contains no files or subdirectories)
         *
         * @param string $path The directory path to check
         * @param bool $normalizePath Whether to normalize the path (default: true)
         * @return bool True if the directory is empty, false if it contains any items
         * @throws IOException If the path doesn't exist or is not a directory
         */
        public static function isDirectoryEmpty(string $path, bool $normalizePath=true): bool
        {
            $path = $normalizePath ? self::normalizePath($path) : $path;

            if (!self::exists($path, false))
            {
                throw new IOException($path, "Directory does not exist");
            }

            if (!self::isDirectory($path, false))
            {
                throw new IOException($path, "Path is not a directory");
            }

            return count(self::listDirectory($path, true, false)) === 0;
        }

        /**
         * Gets the available free disk space for the filesystem containing the specified path
         *
         * @param string $path A path on the filesystem to check
         * @param bool $normalizePath Whether to normalize the path (default: true)
         * @return float Free space available in bytes
         * @throws IOException If the path doesn't exist or disk space cannot be determined
         */
        public static function getDiskFreeSpace(string $path, bool $normalizePath=true): float
        {
            $path = $normalizePath ? self::normalizePath($path) : $path;
            self::getLogger()->verbose("Getting disk free space for: $path");

            if (!self::exists($path, false))
            {
                throw new IOException($path, "Path does not exist");
            }

            $space = @disk_free_space($path);

            if ($space === false)
            {
                throw new IOException($path, "Failed to get disk free space");
            }

            self::getLogger()->debug("Disk free space for $path: $space bytes");
            return $space;
        }

        /**
         * Gets the total disk space for the filesystem containing the specified path
         *
         * @param string $path A path on the filesystem to check
         * @param bool $normalizePath Whether to normalize the path (default: true)
         * @return float Total space in bytes of the entire filesystem
         * @throws IOException If the path doesn't exist or disk space cannot be determined
         */
        public static function getDiskTotalSpace(string $path, bool $normalizePath=true): float
        {
            $path = $normalizePath ? self::normalizePath($path) : $path;
            self::getLogger()->verbose("Getting disk total space for: $path");

            if (!self::exists($path, false))
            {
                throw new IOException($path, "Path does not exist");
            }

            $space = @disk_total_space($path);

            if ($space === false)
            {
                throw new IOException($path, "Failed to get disk total space");
            }

            self::getLogger()->debug("Disk total space for $path: $space bytes");
            return $space;
        }

        /**
         * Creates and returns a FileInfo object for the specified file path, providing
         * convenient access to file properties and operations
         *
         * @param string $path The file path
         * @return FileInfo A FileInfo object wrapping the file path
         */
        public static function getFileInfo(string $path): FileInfo
        {
            return new FileInfo($path);
        }

        /**
         * Creates and returns a DirectoryInfo object for the specified directory path, providing
         * convenient access to directory properties and operations
         *
         * @param string $path The directory path
         * @return DirectoryInfo A DirectoryInfo object wrapping the directory path
         */
        public static function getDirectoryInfo(string $path): DirectoryInfo
        {
            return new DirectoryInfo($path);
        }

        /**
         * Creates and returns a DiskInfo object for the filesystem containing the specified path,
         * providing access to disk space information and statistics
         *
         * @param string $path A path on the filesystem to get disk information for
         * @return DiskInfo A DiskInfo object containing disk space information
         */
        public static function getDiskInfo(string $path): DiskInfo
        {
            return new DiskInfo($path);
        }

        /**
         * Creates and returns a PathInfo object for the specified path, providing convenient
         * access to path analysis and manipulation methods
         *
         * @param string $path The path to analyze
         * @return PathInfo A PathInfo object wrapping the path
         */
        public static function getPathInfo(string $path): PathInfo
        {
            return new PathInfo($path);
        }
    }
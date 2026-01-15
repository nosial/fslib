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

    use Exception;
    use RuntimeException;

    /**
     * IOException represents errors that occur during file system I/O operations.
     * This exception is thrown by the IO class and related objects when filesystem
     * operations fail, providing context about which path was affected.
     */
    class IOException extends RuntimeException
    {
        /**
         * Constructs a new IOException with path context and error message
         *
         * @param string $path The affected path of the IO operation
         * @param string $message The error message describing what went wrong
         * @param int $code Optional error code (default: 0)
         * @param Exception|null $previous Optional previous exception for chaining (default: null)
         */
        public function __construct(string $path, string $message="", int $code=0, ?Exception $previous=null)
        {
            parent::__construct("I/O Error on path '{$path}': {$message}", $code, $previous);
        }
    }
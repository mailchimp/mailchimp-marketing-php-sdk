<?php

// Copyright © 2026 Intuit Inc.
//
// Licensed under the Apache License, Version 2.0 (the "License");
// you may not use this file except in compliance with the License.
// You may obtain a copy of the License at
//
//     http://www.apache.org/licenses/LICENSE-2.0
//
// Unless required by applicable law or agreed to in writing, software
// distributed under the License is distributed on an "AS IS" BASIS,
// WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
// See the License for the specific language governing permissions and
// limitations under the License.
//
// SPDX-License-Identifier: Apache-2.0

namespace Mailchimp\Utils;

use Exception;
use Http\Discovery\Psr17FactoryDiscovery;
use Psr\Http\Message\StreamInterface;
use Mailchimp\Core\Multipart\MultipartFormDataPart;

/**
 * File is a utility class used to transfer files as multipart form data.
 */
class File
{
    /** @var StreamInterface */
    private StreamInterface $stream;

    /** @var ?string */
    private ?string $filename;

    /** @var ?string */
    private ?string $contentType;

    /**
     * @param StreamInterface $stream
     * @param ?string $filename
     * @param ?string $contentType
     */
    public function __construct(
        StreamInterface $stream,
        ?string $filename = null,
        ?string $contentType = null,
    ) {
        $this->filename = $filename;
        $this->contentType = $contentType;
        $this->stream = $stream;
    }

    /**
     * Creates a File instance from a filepath.
     *
     * @param string $filepath
     * @param ?string $filename
     * @param ?string $contentType
     * @return File
     * @throws Exception
     */
    public static function createFromFilepath(
        string $filepath,
        ?string $filename = null,
        ?string $contentType = null,
    ): File {
        $resource = @fopen($filepath, 'r');
        if (!$resource) {
            throw new Exception("Unable to open file $filepath");
        }
        $stream = Psr17FactoryDiscovery::findStreamFactory()->createStreamFromResource($resource);
        if (!$stream->isReadable()) {
            throw new Exception("File $filepath is not readable");
        }
        return new self(
            stream: $stream,
            filename: $filename ?? basename($filepath),
            contentType: $contentType,
        );
    }

    /**
     * Creates a File instance from a string.
     *
     * @param string $content
     * @param ?string $filename
     * @param ?string $contentType
     * @return File
     */
    public static function createFromString(
        string $content,
        ?string $filename,
        ?string $contentType = null,
    ): File {
        return new self(
            stream: Psr17FactoryDiscovery::findStreamFactory()->createStream($content),
            filename: $filename,
            contentType: $contentType,
        );
    }

    /**
     * Maps this File into a multipart form data part.
     *
     * @param string $name The name of the multipart form data part.
     * @param ?string $contentType Overrides the Content-Type associated with the file, if any.
     * @return MultipartFormDataPart
     */
    public function toMultipartFormDataPart(string $name, ?string $contentType = null): MultipartFormDataPart
    {
        $contentType ??= $this->contentType;
        $headers = $contentType !== null
            ? ['Content-Type' => $contentType]
            : null;

        return new MultipartFormDataPart(
            name: $name,
            value: $this->stream,
            filename: $this->filename,
            headers: $headers,
        );
    }

    /**
     * Closes the file stream.
     */
    public function close(): void
    {
        $this->stream->close();
    }

    /**
     * Destructor to ensure stream is closed.
     */
    public function __destruct()
    {
        try {
            $this->close();
        } catch (\Throwable) {
            // Swallow errors during garbage collection to avoid fatal errors.
        }
    }
}

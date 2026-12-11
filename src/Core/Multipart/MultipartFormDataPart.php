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

namespace Mailchimp\Core\Multipart;

use Http\Message\MultipartStream\MultipartStreamBuilder;
use Psr\Http\Message\StreamInterface;

class MultipartFormDataPart
{
    /**
     * @var string
     */
    private string $name;

    /**
     * @var StreamInterface|string
     */
    private StreamInterface|string $contents;

    /**
     * @var ?string
     */
    private ?string $filename;

    /**
     * @var ?array<string, string>
     */
    private ?array $headers;

    /**
     * @param string $name
     * @param string|bool|float|int|StreamInterface $value
     * @param ?string $filename
     * @param ?array<string, string> $headers
     */
    public function __construct(
        string $name,
        string|bool|float|int|StreamInterface $value,
        ?string $filename = null,
        ?array $headers = null
    ) {
        $this->name = $name;
        $this->contents = $value instanceof StreamInterface ? $value : (string)$value;
        $this->filename = $filename;
        $this->headers = $headers;
    }

    /**
     * Adds this part to a MultipartStreamBuilder.
     *
     * @param MultipartStreamBuilder $builder
     */
    public function addToBuilder(MultipartStreamBuilder $builder): void
    {
        $options = array_filter([
            'filename' => $this->filename,
            'headers' => $this->headers,
        ], fn ($value) => $value !== null);

        $builder->addResource($this->name, $this->contents, $options);
    }
}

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

class MultipartFormData
{
    /**
     * @var array<MultipartFormDataPart>
     */
    private array $parts = [];

    /**
     * Adds a new part to the multipart form data.
     *
     * @param string $name
     * @param string|int|bool|float|StreamInterface $value
     * @param ?string $contentType
     */
    public function add(
        string $name,
        string|int|bool|float|StreamInterface $value,
        ?string $contentType = null,
    ): void {
        $headers = $contentType !== null ? ['Content-Type' => $contentType] : null;
        $this->addPart(
            new MultipartFormDataPart(
                name: $name,
                value: $value,
                headers: $headers,
            )
        );
    }

    /**
     * Adds a new part to the multipart form data.
     *
     * @param MultipartFormDataPart $part
     */
    public function addPart(MultipartFormDataPart $part): void
    {
        $this->parts[] = $part;
    }

    /**
     * Adds all parts to a MultipartStreamBuilder.
     *
     * @param MultipartStreamBuilder $builder
     */
    public function addToBuilder(MultipartStreamBuilder $builder): void
    {
        foreach ($this->parts as $part) {
            $part->addToBuilder($builder);
        }
    }
}

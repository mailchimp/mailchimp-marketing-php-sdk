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

namespace Mailchimp\Templates\Types;

use Mailchimp\Core\Json\JsonSerializableType;
use Mailchimp\Core\Json\JsonProperty;
use Mailchimp\Core\Types\ArrayType;

/**
 * Default content for a template.
 */
class ListDefaultContentTemplatesResponse extends JsonSerializableType
{
    /**
     * @var ?array<ListDefaultContentTemplatesResponseLinksItem> $links A list of link types and descriptions for the API schema documents.
     */
    #[JsonProperty('_links'), ArrayType([ListDefaultContentTemplatesResponseLinksItem::class])]
    public ?array $links;

    /**
     * @var ?array<string, mixed> $sections The sections that you can edit in the template, including each section's default content.
     */
    #[JsonProperty('sections'), ArrayType(['string' => 'mixed'])]
    public ?array $sections;

    /**
     * @param array{
     *   links?: ?array<ListDefaultContentTemplatesResponseLinksItem>,
     *   sections?: ?array<string, mixed>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->links = $values['links'] ?? null;
        $this->sections = $values['sections'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

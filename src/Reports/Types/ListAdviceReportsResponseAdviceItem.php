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

namespace Mailchimp\Reports\Types;

use Mailchimp\Core\Json\JsonSerializableType;
use Mailchimp\Core\Json\JsonProperty;
use Mailchimp\Core\Types\ArrayType;

/**
 * Campaign feedback details.
 */
class ListAdviceReportsResponseAdviceItem extends JsonSerializableType
{
    /**
     * @var ?array<ListAdviceReportsResponseAdviceItemLinksItem> $links A list of link types and descriptions for the API schema documents.
     */
    #[JsonProperty('_links'), ArrayType([ListAdviceReportsResponseAdviceItemLinksItem::class])]
    public ?array $links;

    /**
     * @var ?string $message The advice message.
     */
    #[JsonProperty('message')]
    public ?string $message;

    /**
     * @var ?value-of<ListAdviceReportsResponseAdviceItemType> $type The sentiment type for a feedback message.
     */
    #[JsonProperty('type')]
    public ?string $type;

    /**
     * @param array{
     *   links?: ?array<ListAdviceReportsResponseAdviceItemLinksItem>,
     *   message?: ?string,
     *   type?: ?value-of<ListAdviceReportsResponseAdviceItemType>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->links = $values['links'] ?? null;
        $this->message = $values['message'] ?? null;
        $this->type = $values['type'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

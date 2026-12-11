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

namespace Mailchimp\Segments\Types;

use Mailchimp\Core\Json\JsonSerializableType;
use DateTime;
use Mailchimp\Core\Json\JsonProperty;
use Mailchimp\Core\Types\Date;
use Mailchimp\Core\Types\ArrayType;

/**
 * A segment. It is an advanced segment, or a read-only segment that a different Mailchimp tool made. In this API version, Mailchimp does not change or remove existing fields, but Mailchimp can add new fields. Make sure that your client ignores fields that it does not know.
 */
class UpdateSegmentResponse extends JsonSerializableType
{
    /**
     * @var ?DateTime $createdAt The date and time when Mailchimp created the segment, in ISO 8601 format.
     */
    #[JsonProperty('created_at'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $createdAt;

    /**
     * @var ?array<string, mixed> $definition The segment definition. Read-only segments do not have a definition, so the response does not include this property for them. It contains the `match` and `conditions` that you sent, the current `schema_version`, and the `contacts` object. In the `contacts` object, each entry selects exactly one subscription status. The request body of Add Segment shows all properties of a definition.
     */
    #[JsonProperty('definition'), ArrayType(['string' => 'mixed'])]
    public ?array $definition;

    /**
     * @var ?string $id The unique ID of the segment. Do not parse or change this value. Use it exactly as you received it.
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?string $listId The unique ID of the list that contains the segment.
     */
    #[JsonProperty('list_id')]
    public ?string $listId;

    /**
     * @var ?bool $readOnly If true, you can read, count, and snapshot the segment, but you cannot update or delete it. Segments that other Mailchimp tools made, for example Google Analytics segments, are read-only. A read-only segment does not have a definition.
     */
    #[JsonProperty('read_only')]
    public ?bool $readOnly;

    /**
     * @var ?string $name The name of the segment.
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @param array{
     *   createdAt?: ?DateTime,
     *   definition?: ?array<string, mixed>,
     *   id?: ?string,
     *   listId?: ?string,
     *   readOnly?: ?bool,
     *   name?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->createdAt = $values['createdAt'] ?? null;
        $this->definition = $values['definition'] ?? null;
        $this->id = $values['id'] ?? null;
        $this->listId = $values['listId'] ?? null;
        $this->readOnly = $values['readOnly'] ?? null;
        $this->name = $values['name'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

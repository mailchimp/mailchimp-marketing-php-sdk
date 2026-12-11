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

namespace Mailchimp\Types;

use Mailchimp\Core\Json\JsonSerializableType;
use Mailchimp\Core\Json\JsonProperty;
use Mailchimp\Core\Types\ArrayType;

class FacebookAdRecipientsSegmentsTargetsItem extends JsonSerializableType
{
    /**
     * @var ?array<string, mixed> $definition For `custom_pro` targets, the advanced conditions written for this campaign, in the shape Add Segment (`POST /3.0/segments`) takes, so they can be sent back unchanged. Other segments have an `id` instead.
     */
    #[JsonProperty('definition'), ArrayType(['string' => 'mixed'])]
    public ?array $definition;

    /**
     * @var ?string $id The id of the segment. Advanced segments use their UUID, which can be sent back in a request; saved and static segments use their integer id as a string. Segments the API can only keep, such as `custom` conditions, have no id; send them back as listed to keep them.
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?string $name The name of the segment.
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var ?string $type The kind of segment, such as `saved`, `static`, `saved_pro`, `prebuilt`, `custom`, `custom_pro` or `external`.
     */
    #[JsonProperty('type')]
    public ?string $type;

    /**
     * @param array{
     *   definition?: ?array<string, mixed>,
     *   id?: ?string,
     *   name?: ?string,
     *   type?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->definition = $values['definition'] ?? null;
        $this->id = $values['id'] ?? null;
        $this->name = $values['name'] ?? null;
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

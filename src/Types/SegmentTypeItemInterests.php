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

/**
 * Segment by an interest group merge field.
 */
class SegmentTypeItemInterests extends JsonSerializableType
{
    /**
     * @var ?string $field Segmenting based on interest group information. This should start with 'interests-' followed by the grouping id. Ex. 'interests-123'.
     */
    #[JsonProperty('field')]
    public ?string $field;

    /**
     * @var ?value-of<SegmentTypeItemInterestsOp> $op Whether the member is a part of one, all, or none of the groups.
     */
    #[JsonProperty('op')]
    public ?string $op;

    /**
     * @var ?array<string> $value An array containing strings, each representing a group id.
     */
    #[JsonProperty('value'), ArrayType(['string'])]
    public ?array $value;

    /**
     * @param array{
     *   field?: ?string,
     *   op?: ?value-of<SegmentTypeItemInterestsOp>,
     *   value?: ?array<string>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->field = $values['field'] ?? null;
        $this->op = $values['op'] ?? null;
        $this->value = $values['value'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

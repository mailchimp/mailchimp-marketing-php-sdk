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
use Mailchimp\Core\Types\Union;

/**
 * Segment by amount spent on a single order or across all orders.
 */
class SegmentTypeItemEcommSpent extends JsonSerializableType
{
    /**
     * @var ?value-of<SegmentTypeItemEcommSpentField> $field Segment by amount spent on a single order or across all orders.
     */
    #[JsonProperty('field')]
    public ?string $field;

    /**
     * @var ?value-of<SegmentTypeItemEcommSpentOp> $op Members who have spent 'more' or 'less' than then specified value.
     */
    #[JsonProperty('op')]
    public ?string $op;

    /**
     * @var (
     *    float
     *   |string
     * )|null $value
     */
    #[JsonProperty('value'), Union('float', 'string', 'null')]
    public float|string|null $value;

    /**
     * @param array{
     *   field?: ?value-of<SegmentTypeItemEcommSpentField>,
     *   op?: ?value-of<SegmentTypeItemEcommSpentOp>,
     *   value?: (
     *    float
     *   |string
     * )|null,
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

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

/**
 * Segment by an address-type merge field within a given distance.
 */
class SegmentTypeItemZipMerge extends JsonSerializableType
{
    /**
     * @var string $extra The city or the zip being used to segment against.
     */
    #[JsonProperty('extra')]
    public string $extra;

    /**
     * @var string $field An address or zip-type merge field to segment.
     */
    #[JsonProperty('field')]
    public string $field;

    /**
     * @var value-of<SegmentTypeItemZipMergeOp> $op Whether the member's address merge field is within a given distance from a city or zip.
     */
    #[JsonProperty('op')]
    public string $op;

    /**
     * @var string $value The distance from the city/zip.
     */
    #[JsonProperty('value')]
    public string $value;

    /**
     * @param array{
     *   extra: string,
     *   field: string,
     *   op: value-of<SegmentTypeItemZipMergeOp>,
     *   value: string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->extra = $values['extra'];
        $this->field = $values['field'];
        $this->op = $values['op'];
        $this->value = $values['value'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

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
 * Segment by a specific US ZIP code.
 */
class SegmentTypeItemIpGeoInZip extends JsonSerializableType
{
    /**
     * @var int $extra The zip code to segment against.
     */
    #[JsonProperty('extra')]
    public int $extra;

    /**
     * @var value-of<SegmentTypeItemIpGeoInZipField> $field Segmenting subscribers who are within a specific location.
     */
    #[JsonProperty('field')]
    public string $field;

    /**
     * @var value-of<SegmentTypeItemIpGeoInZipOp> $op Segment members who are within a specific US zip code.
     */
    #[JsonProperty('op')]
    public string $op;

    /**
     * @var int $value The radius of the target location.
     */
    #[JsonProperty('value')]
    public int $value;

    /**
     * @param array{
     *   extra: int,
     *   field: value-of<SegmentTypeItemIpGeoInZipField>,
     *   op: value-of<SegmentTypeItemIpGeoInZipOp>,
     *   value: int,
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

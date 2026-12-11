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
 * Segment by poll activity.
 */
class SegmentTypeItemCampaignPoll extends JsonSerializableType
{
    /**
     * @var value-of<SegmentTypeItemCampaignPollField> $field Segment by poll activity.
     */
    #[JsonProperty('field')]
    public string $field;

    /**
     * @var value-of<SegmentTypeItemCampaignPollOp> $op Members have/have not interacted with a specific poll in a Mailchimp email.
     */
    #[JsonProperty('op')]
    public string $op;

    /**
     * @var float $value The id for the poll.
     */
    #[JsonProperty('value')]
    public float $value;

    /**
     * @param array{
     *   field: value-of<SegmentTypeItemCampaignPollField>,
     *   op: value-of<SegmentTypeItemCampaignPollOp>,
     *   value: float,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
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

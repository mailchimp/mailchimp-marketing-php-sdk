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

namespace Mailchimp\Campaigns\Types;

use Mailchimp\Core\Json\JsonSerializableType;
use Mailchimp\Types\SegmentTypeItem;
use Mailchimp\Core\Json\JsonProperty;
use Mailchimp\Core\Types\ArrayType;
use Mailchimp\Core\Types\Union;

/**
 * An object representing all segmentation options. This object should contain a `saved_segment_id` to use an existing segment, or you can create a new segment by including both `match` and `conditions` options.
 */
class UpdateCampaignsRequestRecipientsSegmentOpts extends JsonSerializableType
{
    /**
     * @var ?array<SegmentTypeItem> $conditions
     */
    #[JsonProperty('conditions'), ArrayType([SegmentTypeItem::class])]
    public ?array $conditions;

    /**
     * @var ?value-of<UpdateCampaignsRequestRecipientsSegmentOptsMatch> $match Segment match type.
     */
    #[JsonProperty('match')]
    public ?string $match;

    /**
     * @var ?string $prebuiltSegmentId The prebuilt segment id, if a prebuilt segment has been designated for this campaign.
     */
    #[JsonProperty('prebuilt_segment_id')]
    public ?string $prebuiltSegmentId;

    /**
     * @var (
     *    int
     *   |string
     * )|null $savedSegmentId The id for an existing saved segment.
     */
    #[JsonProperty('saved_segment_id'), Union('integer', 'string', 'null')]
    public int|string|null $savedSegmentId;

    /**
     * @param array{
     *   conditions?: ?array<SegmentTypeItem>,
     *   match?: ?value-of<UpdateCampaignsRequestRecipientsSegmentOptsMatch>,
     *   prebuiltSegmentId?: ?string,
     *   savedSegmentId?: (
     *    int
     *   |string
     * )|null,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->conditions = $values['conditions'] ?? null;
        $this->match = $values['match'] ?? null;
        $this->prebuiltSegmentId = $values['prebuiltSegmentId'] ?? null;
        $this->savedSegmentId = $values['savedSegmentId'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

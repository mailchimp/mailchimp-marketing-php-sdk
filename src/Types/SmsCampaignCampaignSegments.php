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
 * The campaign's targeting with each segment's type. `regular` covers tags and saved segments; `advanced` covers advanced segments. Segment IDs alone cannot distinguish the two. Returned when you get or update a single campaign. Omitted from list and create responses, for campaigns that send to the whole audience, and for older campaigns saved before segment types were recorded. Read-only: `PATCH` takes `segments` and `excluded_segments`, keeps the type of IDs already on the campaign, and adds new IDs (and IDs on older campaigns) as `regular`.
 */
class SmsCampaignCampaignSegments extends JsonSerializableType
{
    /**
     * @var ?array<SmsCampaignCampaignSegmentsInclusionsItem> $inclusions The segments this campaign sends to.
     */
    #[JsonProperty('inclusions'), ArrayType([SmsCampaignCampaignSegmentsInclusionsItem::class])]
    public ?array $inclusions;

    /**
     * @var ?array<SmsCampaignCampaignSegmentsExclusionsItem> $exclusions The segments excluded from this campaign.
     */
    #[JsonProperty('exclusions'), ArrayType([SmsCampaignCampaignSegmentsExclusionsItem::class])]
    public ?array $exclusions;

    /**
     * @param array{
     *   inclusions?: ?array<SmsCampaignCampaignSegmentsInclusionsItem>,
     *   exclusions?: ?array<SmsCampaignCampaignSegmentsExclusionsItem>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->inclusions = $values['inclusions'] ?? null;
        $this->exclusions = $values['exclusions'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

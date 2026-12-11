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

namespace Mailchimp\SmsCampaigns\Types;

use Mailchimp\Core\Json\JsonSerializableType;
use Mailchimp\Types\SmsCampaign;
use Mailchimp\Core\Json\JsonProperty;
use Mailchimp\Core\Types\ArrayType;

/**
 * A collection of SMS campaigns.
 */
class ListSmsCampaignsResponse extends JsonSerializableType
{
    /**
     * @var ?array<SmsCampaign> $smsCampaigns An array of SMS campaigns.
     */
    #[JsonProperty('sms_campaigns'), ArrayType([SmsCampaign::class])]
    public ?array $smsCampaigns;

    /**
     * @var ?int $totalItems The total number of items matching the query regardless of pagination.
     */
    #[JsonProperty('total_items')]
    public ?int $totalItems;

    /**
     * @var ?array<ListSmsCampaignsResponseLinksItem> $links A list of link types and descriptions for the API schema documents.
     */
    #[JsonProperty('_links'), ArrayType([ListSmsCampaignsResponseLinksItem::class])]
    public ?array $links;

    /**
     * @param array{
     *   smsCampaigns?: ?array<SmsCampaign>,
     *   totalItems?: ?int,
     *   links?: ?array<ListSmsCampaignsResponseLinksItem>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->smsCampaigns = $values['smsCampaigns'] ?? null;
        $this->totalItems = $values['totalItems'] ?? null;
        $this->links = $values['links'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

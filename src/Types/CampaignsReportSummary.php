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
 * For sent campaigns, a summary of opens, clicks, and e-commerce data.
 */
class CampaignsReportSummary extends JsonSerializableType
{
    /**
     * @var ?float $clickRate The number of unique clicks divided by the total number of successful deliveries.
     */
    #[JsonProperty('click_rate')]
    public ?float $clickRate;

    /**
     * @var ?int $clicks The total number of clicks for an campaign.
     */
    #[JsonProperty('clicks')]
    public ?int $clicks;

    /**
     * @var ?CampaignsReportSummaryEcommerce $ecommerce E-Commerce stats for a campaign.
     */
    #[JsonProperty('ecommerce')]
    public ?CampaignsReportSummaryEcommerce $ecommerce;

    /**
     * @var ?float $openRate The number of unique opens divided by the total number of successful deliveries.
     */
    #[JsonProperty('open_rate')]
    public ?float $openRate;

    /**
     * @var ?int $opens The total number of opens for a campaign.
     */
    #[JsonProperty('opens')]
    public ?int $opens;

    /**
     * @var ?int $subscriberClicks The number of unique clicks.
     */
    #[JsonProperty('subscriber_clicks')]
    public ?int $subscriberClicks;

    /**
     * @var ?int $uniqueOpens The number of unique opens.
     */
    #[JsonProperty('unique_opens')]
    public ?int $uniqueOpens;

    /**
     * @param array{
     *   clickRate?: ?float,
     *   clicks?: ?int,
     *   ecommerce?: ?CampaignsReportSummaryEcommerce,
     *   openRate?: ?float,
     *   opens?: ?int,
     *   subscriberClicks?: ?int,
     *   uniqueOpens?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->clickRate = $values['clickRate'] ?? null;
        $this->clicks = $values['clicks'] ?? null;
        $this->ecommerce = $values['ecommerce'] ?? null;
        $this->openRate = $values['openRate'] ?? null;
        $this->opens = $values['opens'] ?? null;
        $this->subscriberClicks = $values['subscriberClicks'] ?? null;
        $this->uniqueOpens = $values['uniqueOpens'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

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
 * E-Commerce stats for a campaign.
 */
class CampaignReportEcommerce extends JsonSerializableType
{
    /**
     * @var ?string $currencyCode
     */
    #[JsonProperty('currency_code')]
    public ?string $currencyCode;

    /**
     * @var ?int $totalOrders The total orders for a campaign.
     */
    #[JsonProperty('total_orders')]
    public ?int $totalOrders;

    /**
     * @var ?float $totalRevenue The total revenue for a campaign. Calculated as the sum of all order totals minus shipping and tax totals.
     */
    #[JsonProperty('total_revenue')]
    public ?float $totalRevenue;

    /**
     * @var ?float $totalSpent The total spent for a campaign. Calculated as the sum of all order totals with no deductions.
     */
    #[JsonProperty('total_spent')]
    public ?float $totalSpent;

    /**
     * @param array{
     *   currencyCode?: ?string,
     *   totalOrders?: ?int,
     *   totalRevenue?: ?float,
     *   totalSpent?: ?float,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->currencyCode = $values['currencyCode'] ?? null;
        $this->totalOrders = $values['totalOrders'] ?? null;
        $this->totalRevenue = $values['totalRevenue'] ?? null;
        $this->totalSpent = $values['totalSpent'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

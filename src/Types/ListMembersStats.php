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
 * Open and click rates for this subscriber.
 */
class ListMembersStats extends JsonSerializableType
{
    /**
     * @var ?float $avgClickRate A subscriber's average clickthrough rate.
     */
    #[JsonProperty('avg_click_rate')]
    public ?float $avgClickRate;

    /**
     * @var ?float $avgOpenRate A subscriber's average open rate.
     */
    #[JsonProperty('avg_open_rate')]
    public ?float $avgOpenRate;

    /**
     * @var ?ListMembersStatsEcommerceData $ecommerceData Ecommerce stats for the list member if the list is attached to a store.
     */
    #[JsonProperty('ecommerce_data')]
    public ?ListMembersStatsEcommerceData $ecommerceData;

    /**
     * @param array{
     *   avgClickRate?: ?float,
     *   avgOpenRate?: ?float,
     *   ecommerceData?: ?ListMembersStatsEcommerceData,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->avgClickRate = $values['avgClickRate'] ?? null;
        $this->avgOpenRate = $values['avgOpenRate'] ?? null;
        $this->ecommerceData = $values['ecommerceData'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

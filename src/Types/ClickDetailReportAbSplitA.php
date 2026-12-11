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
 * Stats for Group A.
 */
class ClickDetailReportAbSplitA extends JsonSerializableType
{
    /**
     * @var ?float $clickPercentageA The percentage of total clicks for Group A.
     */
    #[JsonProperty('click_percentage_a')]
    public ?float $clickPercentageA;

    /**
     * @var ?int $totalClicksA The total number of clicks for Group A.
     */
    #[JsonProperty('total_clicks_a')]
    public ?int $totalClicksA;

    /**
     * @var ?float $uniqueClickPercentageA The percentage of unique clicks for Group A.
     */
    #[JsonProperty('unique_click_percentage_a')]
    public ?float $uniqueClickPercentageA;

    /**
     * @var ?int $uniqueClicksA The number of unique clicks for Group A.
     */
    #[JsonProperty('unique_clicks_a')]
    public ?int $uniqueClicksA;

    /**
     * @param array{
     *   clickPercentageA?: ?float,
     *   totalClicksA?: ?int,
     *   uniqueClickPercentageA?: ?float,
     *   uniqueClicksA?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->clickPercentageA = $values['clickPercentageA'] ?? null;
        $this->totalClicksA = $values['totalClicksA'] ?? null;
        $this->uniqueClickPercentageA = $values['uniqueClickPercentageA'] ?? null;
        $this->uniqueClicksA = $values['uniqueClicksA'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

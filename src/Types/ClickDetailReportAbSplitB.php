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
 * Stats for Group B.
 */
class ClickDetailReportAbSplitB extends JsonSerializableType
{
    /**
     * @var ?float $clickPercentageB The percentage of total clicks for Group B.
     */
    #[JsonProperty('click_percentage_b')]
    public ?float $clickPercentageB;

    /**
     * @var ?int $totalClicksB The total number of clicks for Group B.
     */
    #[JsonProperty('total_clicks_b')]
    public ?int $totalClicksB;

    /**
     * @var ?float $uniqueClickPercentageB The percentage of unique clicks for Group B.
     */
    #[JsonProperty('unique_click_percentage_b')]
    public ?float $uniqueClickPercentageB;

    /**
     * @var ?int $uniqueClicksB The number of unique clicks for Group B.
     */
    #[JsonProperty('unique_clicks_b')]
    public ?int $uniqueClicksB;

    /**
     * @param array{
     *   clickPercentageB?: ?float,
     *   totalClicksB?: ?int,
     *   uniqueClickPercentageB?: ?float,
     *   uniqueClicksB?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->clickPercentageB = $values['clickPercentageB'] ?? null;
        $this->totalClicksB = $values['totalClicksB'] ?? null;
        $this->uniqueClickPercentageB = $values['uniqueClickPercentageB'] ?? null;
        $this->uniqueClicksB = $values['uniqueClicksB'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

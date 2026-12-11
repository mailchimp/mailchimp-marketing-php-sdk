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

namespace Mailchimp\Root\Types;

use Mailchimp\Core\Json\JsonSerializableType;
use Mailchimp\Core\Json\JsonProperty;

/**
 * The [average campaign statistics](https://mailchimp.com/resources/research/email-marketing-benchmarks/?utm_source=mc-api&utm_medium=docs&utm_campaign=apidocs) for all campaigns in the account's specified industry.
 */
class ListRootResponseIndustryStats extends JsonSerializableType
{
    /**
     * @var ?float $bounceRate The average bounce rate for all campaigns in the account's specified industry.
     */
    #[JsonProperty('bounce_rate')]
    public ?float $bounceRate;

    /**
     * @var ?float $clickRate The average unique click rate for all campaigns in the account's specified industry.
     */
    #[JsonProperty('click_rate')]
    public ?float $clickRate;

    /**
     * @var ?float $openRate The average unique open rate for all campaigns in the account's specified industry.
     */
    #[JsonProperty('open_rate')]
    public ?float $openRate;

    /**
     * @param array{
     *   bounceRate?: ?float,
     *   clickRate?: ?float,
     *   openRate?: ?float,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->bounceRate = $values['bounceRate'] ?? null;
        $this->clickRate = $values['clickRate'] ?? null;
        $this->openRate = $values['openRate'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

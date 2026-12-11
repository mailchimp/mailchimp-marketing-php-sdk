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

class ReportingFacebookAdBudget extends JsonSerializableType
{
    /**
     * @var ?string $currencyCode Currency code
     */
    #[JsonProperty('currency_code')]
    public ?string $currencyCode;

    /**
     * @var ?int $duration Duration of the ad in seconds
     */
    #[JsonProperty('duration')]
    public ?int $duration;

    /**
     * @var ?float $totalAmount Total budget of the ad
     */
    #[JsonProperty('total_amount')]
    public ?float $totalAmount;

    /**
     * @param array{
     *   currencyCode?: ?string,
     *   duration?: ?int,
     *   totalAmount?: ?float,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->currencyCode = $values['currencyCode'] ?? null;
        $this->duration = $values['duration'] ?? null;
        $this->totalAmount = $values['totalAmount'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

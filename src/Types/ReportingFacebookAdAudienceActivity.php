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

class ReportingFacebookAdAudienceActivity extends JsonSerializableType
{
    /**
     * @var ?array<ReportingFacebookAdAudienceActivityClicksItem> $clicks
     */
    #[JsonProperty('clicks'), ArrayType([ReportingFacebookAdAudienceActivityClicksItem::class])]
    public ?array $clicks;

    /**
     * @var ?array<ReportingFacebookAdAudienceActivityImpressionsItem> $impressions
     */
    #[JsonProperty('impressions'), ArrayType([ReportingFacebookAdAudienceActivityImpressionsItem::class])]
    public ?array $impressions;

    /**
     * @var ?array<ReportingFacebookAdAudienceActivityRevenueItem> $revenue
     */
    #[JsonProperty('revenue'), ArrayType([ReportingFacebookAdAudienceActivityRevenueItem::class])]
    public ?array $revenue;

    /**
     * @param array{
     *   clicks?: ?array<ReportingFacebookAdAudienceActivityClicksItem>,
     *   impressions?: ?array<ReportingFacebookAdAudienceActivityImpressionsItem>,
     *   revenue?: ?array<ReportingFacebookAdAudienceActivityRevenueItem>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->clicks = $values['clicks'] ?? null;
        $this->impressions = $values['impressions'] ?? null;
        $this->revenue = $values['revenue'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

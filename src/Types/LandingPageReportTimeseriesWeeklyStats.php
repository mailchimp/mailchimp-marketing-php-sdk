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
 * The clicks and visits data from the last five weeks.
 */
class LandingPageReportTimeseriesWeeklyStats extends JsonSerializableType
{
    /**
     * @var ?array<LandingPageReportTimeseriesWeeklyStatsClicksItem> $clicks The total number of clicks in a week.
     */
    #[JsonProperty('clicks'), ArrayType([LandingPageReportTimeseriesWeeklyStatsClicksItem::class])]
    public ?array $clicks;

    /**
     * @var ?array<LandingPageReportTimeseriesWeeklyStatsUniqueVisitsItem> $uniqueVisits
     */
    #[JsonProperty('unique_visits'), ArrayType([LandingPageReportTimeseriesWeeklyStatsUniqueVisitsItem::class])]
    public ?array $uniqueVisits;

    /**
     * @var ?array<LandingPageReportTimeseriesWeeklyStatsVisitsItem> $visits The total number of visits in a week.
     */
    #[JsonProperty('visits'), ArrayType([LandingPageReportTimeseriesWeeklyStatsVisitsItem::class])]
    public ?array $visits;

    /**
     * @param array{
     *   clicks?: ?array<LandingPageReportTimeseriesWeeklyStatsClicksItem>,
     *   uniqueVisits?: ?array<LandingPageReportTimeseriesWeeklyStatsUniqueVisitsItem>,
     *   visits?: ?array<LandingPageReportTimeseriesWeeklyStatsVisitsItem>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->clicks = $values['clicks'] ?? null;
        $this->uniqueVisits = $values['uniqueVisits'] ?? null;
        $this->visits = $values['visits'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

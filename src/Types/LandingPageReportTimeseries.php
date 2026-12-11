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

class LandingPageReportTimeseries extends JsonSerializableType
{
    /**
     * @var ?LandingPageReportTimeseriesDailyStats $dailyStats The clicks and visits data from the last seven days.
     */
    #[JsonProperty('daily_stats')]
    public ?LandingPageReportTimeseriesDailyStats $dailyStats;

    /**
     * @var ?LandingPageReportTimeseriesWeeklyStats $weeklyStats The clicks and visits data from the last five weeks.
     */
    #[JsonProperty('weekly_stats')]
    public ?LandingPageReportTimeseriesWeeklyStats $weeklyStats;

    /**
     * @param array{
     *   dailyStats?: ?LandingPageReportTimeseriesDailyStats,
     *   weeklyStats?: ?LandingPageReportTimeseriesWeeklyStats,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->dailyStats = $values['dailyStats'] ?? null;
        $this->weeklyStats = $values['weeklyStats'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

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
use DateTime;
use Mailchimp\Core\Types\Date;

class CampaignReportTimeseriesItem extends JsonSerializableType
{
    /**
     * @var ?int $emailsSent The number of emails sent in the timeseries.
     */
    #[JsonProperty('emails_sent')]
    public ?int $emailsSent;

    /**
     * @var ?int $proxyExcludedUniqueOpens The number of unique opens in the timeseries, excluding opens from email clients that use proxies.
     */
    #[JsonProperty('proxy_excluded_unique_opens')]
    public ?int $proxyExcludedUniqueOpens;

    /**
     * @var ?int $recipientsClicks The number of clicks in the timeseries.
     */
    #[JsonProperty('recipients_clicks')]
    public ?int $recipientsClicks;

    /**
     * @var ?DateTime $timestamp The date and time for the series in ISO 8601 format.
     */
    #[JsonProperty('timestamp'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $timestamp;

    /**
     * @var ?int $uniqueOpens The number of unique opens in the timeseries.
     */
    #[JsonProperty('unique_opens')]
    public ?int $uniqueOpens;

    /**
     * @param array{
     *   emailsSent?: ?int,
     *   proxyExcludedUniqueOpens?: ?int,
     *   recipientsClicks?: ?int,
     *   timestamp?: ?DateTime,
     *   uniqueOpens?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->emailsSent = $values['emailsSent'] ?? null;
        $this->proxyExcludedUniqueOpens = $values['proxyExcludedUniqueOpens'] ?? null;
        $this->recipientsClicks = $values['recipientsClicks'] ?? null;
        $this->timestamp = $values['timestamp'] ?? null;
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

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

namespace Mailchimp\Campaigns\Requests;

use Mailchimp\Core\Json\JsonSerializableType;
use Mailchimp\Campaigns\Types\CreateActionScheduleCampaignsRequestBatchDelivery;
use Mailchimp\Core\Json\JsonProperty;
use DateTime;
use Mailchimp\Core\Types\Date;

class CreateActionScheduleCampaignsRequest extends JsonSerializableType
{
    /**
     * @var ?CreateActionScheduleCampaignsRequestBatchDelivery $batchDelivery Choose whether the campaign should use [Batch Delivery](https://mailchimp.com/help/schedule-batch-delivery/). Cannot be set to `true` for campaigns using [Timewarp](https://mailchimp.com/help/use-timewarp/).
     */
    #[JsonProperty('batch_delivery')]
    public ?CreateActionScheduleCampaignsRequestBatchDelivery $batchDelivery;

    /**
     * @var DateTime $scheduleTime The UTC date and time to schedule the campaign for delivery in ISO 8601 format. Campaigns may only be scheduled to send on the quarter-hour (:00, :15, :30, :45).
     */
    #[JsonProperty('schedule_time'), Date(Date::TYPE_DATETIME)]
    public DateTime $scheduleTime;

    /**
     * @var ?bool $timewarp Choose whether the campaign should use [Timewarp](https://mailchimp.com/help/use-timewarp/) when sending. Campaigns scheduled with Timewarp are localized based on the recipients' time zones. For example, a Timewarp campaign with a `schedule_time` of 13:00 will be sent to each recipient at 1:00pm in their local time. Cannot be set to `true` for campaigns using [Batch Delivery](https://mailchimp.com/help/schedule-batch-delivery/).
     */
    #[JsonProperty('timewarp')]
    public ?bool $timewarp;

    /**
     * @param array{
     *   scheduleTime: DateTime,
     *   batchDelivery?: ?CreateActionScheduleCampaignsRequestBatchDelivery,
     *   timewarp?: ?bool,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->batchDelivery = $values['batchDelivery'] ?? null;
        $this->scheduleTime = $values['scheduleTime'];
        $this->timewarp = $values['timewarp'] ?? null;
    }
}

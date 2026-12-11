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
 * Updates on campaigns in the process of sending.
 */
class CampaignReportDeliveryStatus extends JsonSerializableType
{
    /**
     * @var ?bool $canCancel Whether a campaign send can be canceled.
     */
    #[JsonProperty('can_cancel')]
    public ?bool $canCancel;

    /**
     * @var ?int $emailsCanceled The total number of emails canceled for this campaign.
     */
    #[JsonProperty('emails_canceled')]
    public ?int $emailsCanceled;

    /**
     * @var ?int $emailsSent The total number of emails confirmed sent for this campaign so far.
     */
    #[JsonProperty('emails_sent')]
    public ?int $emailsSent;

    /**
     * @var ?bool $enabled Whether Campaign Delivery Status is enabled for this account and campaign.
     */
    #[JsonProperty('enabled')]
    public ?bool $enabled;

    /**
     * @var ?value-of<CampaignReportDeliveryStatusStatus> $status The current state of a campaign delivery.
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @param array{
     *   canCancel?: ?bool,
     *   emailsCanceled?: ?int,
     *   emailsSent?: ?int,
     *   enabled?: ?bool,
     *   status?: ?value-of<CampaignReportDeliveryStatusStatus>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->canCancel = $values['canCancel'] ?? null;
        $this->emailsCanceled = $values['emailsCanceled'] ?? null;
        $this->emailsSent = $values['emailsSent'] ?? null;
        $this->enabled = $values['enabled'] ?? null;
        $this->status = $values['status'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

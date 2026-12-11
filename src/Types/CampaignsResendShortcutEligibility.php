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
 * Determines if the campaign qualifies for the Campaign Resend Shortcuts. Only included when query parameter `include_resend_shortcuts` is `true`.
 */
class CampaignsResendShortcutEligibility extends JsonSerializableType
{
    /**
     * @var ?CampaignsResendShortcutEligibilityToNewSubscribers $toNewSubscribers Determines if the campaign qualifies to be resent to new subscribers.
     */
    #[JsonProperty('to_new_subscribers')]
    public ?CampaignsResendShortcutEligibilityToNewSubscribers $toNewSubscribers;

    /**
     * @var ?CampaignsResendShortcutEligibilityToNonClickers $toNonClickers Determines if the campaign qualifies to be resent to non-clickers.
     */
    #[JsonProperty('to_non_clickers')]
    public ?CampaignsResendShortcutEligibilityToNonClickers $toNonClickers;

    /**
     * @var ?CampaignsResendShortcutEligibilityToNonOpeners $toNonOpeners Determines if the campaign qualifies to be resent to non-openers.
     */
    #[JsonProperty('to_non_openers')]
    public ?CampaignsResendShortcutEligibilityToNonOpeners $toNonOpeners;

    /**
     * @var ?CampaignsResendShortcutEligibilityToNonPurchasers $toNonPurchasers Determines if the campaign qualifies to be resent to non-purchasers.
     */
    #[JsonProperty('to_non_purchasers')]
    public ?CampaignsResendShortcutEligibilityToNonPurchasers $toNonPurchasers;

    /**
     * @param array{
     *   toNewSubscribers?: ?CampaignsResendShortcutEligibilityToNewSubscribers,
     *   toNonClickers?: ?CampaignsResendShortcutEligibilityToNonClickers,
     *   toNonOpeners?: ?CampaignsResendShortcutEligibilityToNonOpeners,
     *   toNonPurchasers?: ?CampaignsResendShortcutEligibilityToNonPurchasers,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->toNewSubscribers = $values['toNewSubscribers'] ?? null;
        $this->toNonClickers = $values['toNonClickers'] ?? null;
        $this->toNonOpeners = $values['toNonOpeners'] ?? null;
        $this->toNonPurchasers = $values['toNonPurchasers'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

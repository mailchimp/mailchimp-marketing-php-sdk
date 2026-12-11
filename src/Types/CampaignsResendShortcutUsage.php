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
 * Information about campaigns related through shortcuts.
 */
class CampaignsResendShortcutUsage extends JsonSerializableType
{
    /**
     * @var ?CampaignsResendShortcutUsageOriginalCampaign $originalCampaign The original campaign that was resent.
     */
    #[JsonProperty('original_campaign')]
    public ?CampaignsResendShortcutUsageOriginalCampaign $originalCampaign;

    /**
     * @var ?array<CampaignsResendShortcutUsageShortcutCampaignsItem> $shortcutCampaigns Campaigns that were created from Campaign Resend Shortcuts for this campaign
     */
    #[JsonProperty('shortcut_campaigns'), ArrayType([CampaignsResendShortcutUsageShortcutCampaignsItem::class])]
    public ?array $shortcutCampaigns;

    /**
     * @param array{
     *   originalCampaign?: ?CampaignsResendShortcutUsageOriginalCampaign,
     *   shortcutCampaigns?: ?array<CampaignsResendShortcutUsageShortcutCampaignsItem>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->originalCampaign = $values['originalCampaign'] ?? null;
        $this->shortcutCampaigns = $values['shortcutCampaigns'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

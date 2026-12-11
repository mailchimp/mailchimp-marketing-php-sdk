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
 * The original campaign that was resent.
 */
class CampaignsResendShortcutUsageOriginalCampaign extends JsonSerializableType
{
    /**
     * @var ?string $id ID for the resent campaign.
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?value-of<CampaignsResendShortcutUsageOriginalCampaignShortcutType> $shortcutType Which campaign resend shortcut was used.
     */
    #[JsonProperty('shortcut_type')]
    public ?string $shortcutType;

    /**
     * @var ?string $title The title of the original campaign.
     */
    #[JsonProperty('title')]
    public ?string $title;

    /**
     * @var ?int $webId The ID for the resent campaign used in the Mailchimp web application. View this campaign in your Mailchimp account at `https://{dc}.admin.mailchimp.com/campaigns/show/?id={web_id}`.
     */
    #[JsonProperty('web_id')]
    public ?int $webId;

    /**
     * @param array{
     *   id?: ?string,
     *   shortcutType?: ?value-of<CampaignsResendShortcutUsageOriginalCampaignShortcutType>,
     *   title?: ?string,
     *   webId?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->shortcutType = $values['shortcutType'] ?? null;
        $this->title = $values['title'] ?? null;
        $this->webId = $values['webId'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

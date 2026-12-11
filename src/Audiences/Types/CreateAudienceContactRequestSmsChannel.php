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

namespace Mailchimp\Audiences\Types;

use Mailchimp\Core\Json\JsonSerializableType;
use Mailchimp\Core\Json\JsonProperty;

class CreateAudienceContactRequestSmsChannel extends JsonSerializableType
{
    /**
     * @var ?CreateAudienceContactRequestSmsChannelMarketingConsent $marketingConsent A contact's current consent status for SMS marketing communications. See the [Audiences (BETA) documentation](https://mailchimp.com/developer/marketing/docs/audiences-introduction) to learn about supported values.
     */
    #[JsonProperty('marketing_consent')]
    public ?CreateAudienceContactRequestSmsChannelMarketingConsent $marketingConsent;

    /**
     * @var ?string $smsPhone SMS Phone Number
     */
    #[JsonProperty('sms_phone')]
    public ?string $smsPhone;

    /**
     * @param array{
     *   marketingConsent?: ?CreateAudienceContactRequestSmsChannelMarketingConsent,
     *   smsPhone?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->marketingConsent = $values['marketingConsent'] ?? null;
        $this->smsPhone = $values['smsPhone'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

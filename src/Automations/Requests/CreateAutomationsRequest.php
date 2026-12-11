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

namespace Mailchimp\Automations\Requests;

use Mailchimp\Core\Json\JsonSerializableType;
use Mailchimp\Automations\Types\CreateAutomationsRequestRecipients;
use Mailchimp\Core\Json\JsonProperty;
use Mailchimp\Automations\Types\CreateAutomationsRequestSettings;
use Mailchimp\Automations\Types\CreateAutomationsRequestTriggerSettings;

class CreateAutomationsRequest extends JsonSerializableType
{
    /**
     * @var CreateAutomationsRequestRecipients $recipients List settings for the Automation.
     */
    #[JsonProperty('recipients')]
    public CreateAutomationsRequestRecipients $recipients;

    /**
     * @var ?CreateAutomationsRequestSettings $settings The settings for the Automation workflow.
     */
    #[JsonProperty('settings')]
    public ?CreateAutomationsRequestSettings $settings;

    /**
     * @var CreateAutomationsRequestTriggerSettings $triggerSettings Trigger settings for the Automation.
     */
    #[JsonProperty('trigger_settings')]
    public CreateAutomationsRequestTriggerSettings $triggerSettings;

    /**
     * @param array{
     *   recipients: CreateAutomationsRequestRecipients,
     *   triggerSettings: CreateAutomationsRequestTriggerSettings,
     *   settings?: ?CreateAutomationsRequestSettings,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->recipients = $values['recipients'];
        $this->settings = $values['settings'] ?? null;
        $this->triggerSettings = $values['triggerSettings'];
    }
}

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
use Mailchimp\Automations\Types\UpdateEmailAutomationsRequestDelay;
use Mailchimp\Core\Json\JsonProperty;
use Mailchimp\Automations\Types\UpdateEmailAutomationsRequestSettings;

class UpdateEmailAutomationsRequest extends JsonSerializableType
{
    /**
     * @var ?UpdateEmailAutomationsRequestDelay $delay The delay settings for an automation email.
     */
    #[JsonProperty('delay')]
    public ?UpdateEmailAutomationsRequestDelay $delay;

    /**
     * @var ?UpdateEmailAutomationsRequestSettings $settings Settings for the campaign including the email subject, from name, and from email address.
     */
    #[JsonProperty('settings')]
    public ?UpdateEmailAutomationsRequestSettings $settings;

    /**
     * @param array{
     *   delay?: ?UpdateEmailAutomationsRequestDelay,
     *   settings?: ?UpdateEmailAutomationsRequestSettings,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->delay = $values['delay'] ?? null;
        $this->settings = $values['settings'] ?? null;
    }
}

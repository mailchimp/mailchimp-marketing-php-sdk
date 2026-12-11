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
 * A workflow's runtime settings for an Automation.
 */
class AutomationWorkflowEmailTriggerSettingsRuntime extends JsonSerializableType
{
    /**
     * @var ?array<value-of<AutomationWorkflowEmailTriggerSettingsRuntimeDaysItem>> $days The days an Automation workflow can send.
     */
    #[JsonProperty('days'), ArrayType(['string'])]
    public ?array $days;

    /**
     * @var ?AutomationWorkflowEmailTriggerSettingsRuntimeHours $hours The hours an Automation workflow can send.
     */
    #[JsonProperty('hours')]
    public ?AutomationWorkflowEmailTriggerSettingsRuntimeHours $hours;

    /**
     * @param array{
     *   days?: ?array<value-of<AutomationWorkflowEmailTriggerSettingsRuntimeDaysItem>>,
     *   hours?: ?AutomationWorkflowEmailTriggerSettingsRuntimeHours,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->days = $values['days'] ?? null;
        $this->hours = $values['hours'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

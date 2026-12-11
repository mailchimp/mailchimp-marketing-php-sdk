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
 * The delay settings for an Automation email.
 */
class AutomationWorkflowEmailDelay extends JsonSerializableType
{
    /**
     * @var ?value-of<AutomationWorkflowEmailDelayAction> $action The action that triggers the delay of an Automation email.
     */
    #[JsonProperty('action')]
    public ?string $action;

    /**
     * @var ?string $actionDescription The user-friendly description of the action that triggers an Automation email.
     */
    #[JsonProperty('action_description')]
    public ?string $actionDescription;

    /**
     * @var ?int $amount The delay amount for an Automation email.
     */
    #[JsonProperty('amount')]
    public ?int $amount;

    /**
     * @var ?value-of<AutomationWorkflowEmailDelayDirection> $direction Whether the delay settings describe before or after the delay action of an Automation email.
     */
    #[JsonProperty('direction')]
    public ?string $direction;

    /**
     * @var ?string $fullDescription The user-friendly description of the delay and trigger action settings for an Automation email.
     */
    #[JsonProperty('full_description')]
    public ?string $fullDescription;

    /**
     * @var ?value-of<AutomationWorkflowEmailDelayType> $type The type of delay for an Automation email.
     */
    #[JsonProperty('type')]
    public ?string $type;

    /**
     * @param array{
     *   action?: ?value-of<AutomationWorkflowEmailDelayAction>,
     *   actionDescription?: ?string,
     *   amount?: ?int,
     *   direction?: ?value-of<AutomationWorkflowEmailDelayDirection>,
     *   fullDescription?: ?string,
     *   type?: ?value-of<AutomationWorkflowEmailDelayType>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->action = $values['action'] ?? null;
        $this->actionDescription = $values['actionDescription'] ?? null;
        $this->amount = $values['amount'] ?? null;
        $this->direction = $values['direction'] ?? null;
        $this->fullDescription = $values['fullDescription'] ?? null;
        $this->type = $values['type'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

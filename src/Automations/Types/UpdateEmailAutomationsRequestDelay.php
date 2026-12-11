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

namespace Mailchimp\Automations\Types;

use Mailchimp\Core\Json\JsonSerializableType;
use Mailchimp\Core\Json\JsonProperty;

/**
 * The delay settings for an automation email.
 */
class UpdateEmailAutomationsRequestDelay extends JsonSerializableType
{
    /**
     * @var value-of<UpdateEmailAutomationsRequestDelayAction> $action The action that triggers the delay of an automation emails.
     */
    #[JsonProperty('action')]
    public string $action;

    /**
     * @var ?int $amount The delay amount for an automation email.
     */
    #[JsonProperty('amount')]
    public ?int $amount;

    /**
     * @var ?value-of<UpdateEmailAutomationsRequestDelayDirection> $direction Whether the delay settings describe before or after the delay action of an automation email.
     */
    #[JsonProperty('direction')]
    public ?string $direction;

    /**
     * @var ?value-of<UpdateEmailAutomationsRequestDelayType> $type The type of delay for an automation email.
     */
    #[JsonProperty('type')]
    public ?string $type;

    /**
     * @param array{
     *   action: value-of<UpdateEmailAutomationsRequestDelayAction>,
     *   amount?: ?int,
     *   direction?: ?value-of<UpdateEmailAutomationsRequestDelayDirection>,
     *   type?: ?value-of<UpdateEmailAutomationsRequestDelayType>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->action = $values['action'];
        $this->amount = $values['amount'] ?? null;
        $this->direction = $values['direction'] ?? null;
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

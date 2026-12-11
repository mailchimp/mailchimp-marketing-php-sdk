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
 * An object describing the bounce summary for the campaign.
 */
class CampaignReportBounces extends JsonSerializableType
{
    /**
     * @var ?int $hardBounces The total number of hard bounced email addresses.
     */
    #[JsonProperty('hard_bounces')]
    public ?int $hardBounces;

    /**
     * @var ?int $softBounces The total number of soft bounced email addresses.
     */
    #[JsonProperty('soft_bounces')]
    public ?int $softBounces;

    /**
     * @var ?int $syntaxErrors The total number of addresses that were syntax-related bounces.
     */
    #[JsonProperty('syntax_errors')]
    public ?int $syntaxErrors;

    /**
     * @param array{
     *   hardBounces?: ?int,
     *   softBounces?: ?int,
     *   syntaxErrors?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->hardBounces = $values['hardBounces'] ?? null;
        $this->softBounces = $values['softBounces'] ?? null;
        $this->syntaxErrors = $values['syntaxErrors'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

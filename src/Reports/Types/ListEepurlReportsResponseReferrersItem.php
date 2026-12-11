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

namespace Mailchimp\Reports\Types;

use Mailchimp\Core\Json\JsonSerializableType;
use Mailchimp\Core\Json\JsonProperty;
use DateTime;
use Mailchimp\Core\Types\Date;

/**
 * A single instance of a campaign referral.
 */
class ListEepurlReportsResponseReferrersItem extends JsonSerializableType
{
    /**
     * @var ?int $clicks The number of clicks a single referrer generated.
     */
    #[JsonProperty('clicks')]
    public ?int $clicks;

    /**
     * @var ?DateTime $firstClick The timestamp for the first click from this referrer.
     */
    #[JsonProperty('first_click'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $firstClick;

    /**
     * @var ?DateTime $lastClick The timestamp for the last click from this referrer.
     */
    #[JsonProperty('last_click'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $lastClick;

    /**
     * @var ?string $referrer A referrer (truncated to 100 bytes).
     */
    #[JsonProperty('referrer')]
    public ?string $referrer;

    /**
     * @param array{
     *   clicks?: ?int,
     *   firstClick?: ?DateTime,
     *   lastClick?: ?DateTime,
     *   referrer?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->clicks = $values['clicks'] ?? null;
        $this->firstClick = $values['firstClick'] ?? null;
        $this->lastClick = $values['lastClick'] ?? null;
        $this->referrer = $values['referrer'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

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
 * Channel settings
 */
class ReportingFacebookAdChannel extends JsonSerializableType
{
    /**
     * @var ?bool $fbPlacementAudience Is this for facebook audience
     */
    #[JsonProperty('fb_placement_audience')]
    public ?bool $fbPlacementAudience;

    /**
     * @var ?bool $fbPlacementFeed Is this for facebook feed
     */
    #[JsonProperty('fb_placement_feed')]
    public ?bool $fbPlacementFeed;

    /**
     * @var ?bool $igPlacementFeed Is this for instagram feed
     */
    #[JsonProperty('ig_placement_feed')]
    public ?bool $igPlacementFeed;

    /**
     * @param array{
     *   fbPlacementAudience?: ?bool,
     *   fbPlacementFeed?: ?bool,
     *   igPlacementFeed?: ?bool,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->fbPlacementAudience = $values['fbPlacementAudience'] ?? null;
        $this->fbPlacementFeed = $values['fbPlacementFeed'] ?? null;
        $this->igPlacementFeed = $values['igPlacementFeed'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

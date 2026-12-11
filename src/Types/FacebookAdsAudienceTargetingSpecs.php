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

class FacebookAdsAudienceTargetingSpecs extends JsonSerializableType
{
    /**
     * @var ?int $gender
     */
    #[JsonProperty('gender')]
    public ?int $gender;

    /**
     * @var ?array<FacebookAdsAudienceTargetingSpecsInterestsItem> $interests
     */
    #[JsonProperty('interests'), ArrayType([FacebookAdsAudienceTargetingSpecsInterestsItem::class])]
    public ?array $interests;

    /**
     * @var ?FacebookAdsAudienceTargetingSpecsLocations $locations
     */
    #[JsonProperty('locations')]
    public ?FacebookAdsAudienceTargetingSpecsLocations $locations;

    /**
     * @var ?int $maxAge
     */
    #[JsonProperty('max_age')]
    public ?int $maxAge;

    /**
     * @var ?int $minAge
     */
    #[JsonProperty('min_age')]
    public ?int $minAge;

    /**
     * @param array{
     *   gender?: ?int,
     *   interests?: ?array<FacebookAdsAudienceTargetingSpecsInterestsItem>,
     *   locations?: ?FacebookAdsAudienceTargetingSpecsLocations,
     *   maxAge?: ?int,
     *   minAge?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->gender = $values['gender'] ?? null;
        $this->interests = $values['interests'] ?? null;
        $this->locations = $values['locations'] ?? null;
        $this->maxAge = $values['maxAge'] ?? null;
        $this->minAge = $values['minAge'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

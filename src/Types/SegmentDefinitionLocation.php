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
 * The geographic limits of a predicted location (`ipgeo`) condition.
 */
class SegmentDefinitionLocation extends JsonSerializableType
{
    /**
     * @var ?string $city
     */
    #[JsonProperty('city')]
    public ?string $city;

    /**
     * @var ?string $countryCode The two-letter country code.
     */
    #[JsonProperty('country_code')]
    public ?string $countryCode;

    /**
     * @var ?float $lat
     */
    #[JsonProperty('lat')]
    public ?float $lat;

    /**
     * @var ?float $lng
     */
    #[JsonProperty('lng')]
    public ?float $lng;

    /**
     * @var ?string $region
     */
    #[JsonProperty('region')]
    public ?string $region;

    /**
     * @param array{
     *   city?: ?string,
     *   countryCode?: ?string,
     *   lat?: ?float,
     *   lng?: ?float,
     *   region?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->city = $values['city'] ?? null;
        $this->countryCode = $values['countryCode'] ?? null;
        $this->lat = $values['lat'] ?? null;
        $this->lng = $values['lng'] ?? null;
        $this->region = $values['region'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

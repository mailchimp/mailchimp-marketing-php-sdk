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
 * Subscriber location information.
 */
class ListMembersLocation extends JsonSerializableType
{
    /**
     * @var ?string $countryCode The unique code for the location country.
     */
    #[JsonProperty('country_code')]
    public ?string $countryCode;

    /**
     * @var ?int $dstoff The offset for timezones where daylight saving time is observed.
     */
    #[JsonProperty('dstoff')]
    public ?int $dstoff;

    /**
     * @var ?int $gmtoff The time difference in hours from GMT.
     */
    #[JsonProperty('gmtoff')]
    public ?int $gmtoff;

    /**
     * @var ?float $latitude The location latitude.
     */
    #[JsonProperty('latitude')]
    public ?float $latitude;

    /**
     * @var ?float $longitude The location longitude.
     */
    #[JsonProperty('longitude')]
    public ?float $longitude;

    /**
     * @var ?string $region The region for the location.
     */
    #[JsonProperty('region')]
    public ?string $region;

    /**
     * @var ?string $timezone The timezone for the location.
     */
    #[JsonProperty('timezone')]
    public ?string $timezone;

    /**
     * @param array{
     *   countryCode?: ?string,
     *   dstoff?: ?int,
     *   gmtoff?: ?int,
     *   latitude?: ?float,
     *   longitude?: ?float,
     *   region?: ?string,
     *   timezone?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->countryCode = $values['countryCode'] ?? null;
        $this->dstoff = $values['dstoff'] ?? null;
        $this->gmtoff = $values['gmtoff'] ?? null;
        $this->latitude = $values['latitude'] ?? null;
        $this->longitude = $values['longitude'] ?? null;
        $this->region = $values['region'] ?? null;
        $this->timezone = $values['timezone'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

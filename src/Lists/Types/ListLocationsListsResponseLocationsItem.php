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

namespace Mailchimp\Lists\Types;

use Mailchimp\Core\Json\JsonSerializableType;
use Mailchimp\Core\Json\JsonProperty;

class ListLocationsListsResponseLocationsItem extends JsonSerializableType
{
    /**
     * @var ?string $cc The ISO 3166 2 digit country code.
     */
    #[JsonProperty('cc')]
    public ?string $cc;

    /**
     * @var ?string $country The name of the country.
     */
    #[JsonProperty('country')]
    public ?string $country;

    /**
     * @var ?float $percent The percent of subscribers in the country.
     */
    #[JsonProperty('percent')]
    public ?float $percent;

    /**
     * @var ?int $total The total number of subscribers in the country.
     */
    #[JsonProperty('total')]
    public ?int $total;

    /**
     * @param array{
     *   cc?: ?string,
     *   country?: ?string,
     *   percent?: ?float,
     *   total?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->cc = $values['cc'] ?? null;
        $this->country = $values['country'] ?? null;
        $this->percent = $values['percent'] ?? null;
        $this->total = $values['total'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

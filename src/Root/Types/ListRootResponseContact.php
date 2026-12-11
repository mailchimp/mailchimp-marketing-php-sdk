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

namespace Mailchimp\Root\Types;

use Mailchimp\Core\Json\JsonSerializableType;
use Mailchimp\Core\Json\JsonProperty;

/**
 * Information about the account contact.
 */
class ListRootResponseContact extends JsonSerializableType
{
    /**
     * @var ?string $addr1 The street address for the account contact.
     */
    #[JsonProperty('addr1')]
    public ?string $addr1;

    /**
     * @var ?string $addr2 The street address for the account contact.
     */
    #[JsonProperty('addr2')]
    public ?string $addr2;

    /**
     * @var ?string $city The city for the account contact.
     */
    #[JsonProperty('city')]
    public ?string $city;

    /**
     * @var ?string $company The company name for the account.
     */
    #[JsonProperty('company')]
    public ?string $company;

    /**
     * @var ?string $country The country for the account contact.
     */
    #[JsonProperty('country')]
    public ?string $country;

    /**
     * @var ?string $state The state for the account contact.
     */
    #[JsonProperty('state')]
    public ?string $state;

    /**
     * @var ?string $zip The zip code for the account contact.
     */
    #[JsonProperty('zip')]
    public ?string $zip;

    /**
     * @param array{
     *   addr1?: ?string,
     *   addr2?: ?string,
     *   city?: ?string,
     *   company?: ?string,
     *   country?: ?string,
     *   state?: ?string,
     *   zip?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->addr1 = $values['addr1'] ?? null;
        $this->addr2 = $values['addr2'] ?? null;
        $this->city = $values['city'] ?? null;
        $this->company = $values['company'] ?? null;
        $this->country = $values['country'] ?? null;
        $this->state = $values['state'] ?? null;
        $this->zip = $values['zip'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

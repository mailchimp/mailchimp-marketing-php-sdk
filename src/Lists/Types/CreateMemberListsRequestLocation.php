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
use Mailchimp\Core\Types\Union;

/**
 * Subscriber location information.
 */
class CreateMemberListsRequestLocation extends JsonSerializableType
{
    /**
     * @var (
     *    float
     *   |string
     * )|null $latitude
     */
    #[JsonProperty('latitude'), Union('float', 'string', 'null')]
    public float|string|null $latitude;

    /**
     * @var (
     *    float
     *   |string
     * )|null $longitude
     */
    #[JsonProperty('longitude'), Union('float', 'string', 'null')]
    public float|string|null $longitude;

    /**
     * @param array{
     *   latitude?: (
     *    float
     *   |string
     * )|null,
     *   longitude?: (
     *    float
     *   |string
     * )|null,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->latitude = $values['latitude'] ?? null;
        $this->longitude = $values['longitude'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

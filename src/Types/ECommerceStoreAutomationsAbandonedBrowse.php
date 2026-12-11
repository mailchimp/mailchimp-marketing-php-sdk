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
 * abandonedBrowse automation details. abandonedBrowse is also known as Product Retargeting Email or Retarget Site Visitors on the web.
 */
class ECommerceStoreAutomationsAbandonedBrowse extends JsonSerializableType
{
    /**
     * @var ?string $id Unique ID of automation parent campaign.
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?bool $isSupported Whether this store supports the abandonedBrowse automation.
     */
    #[JsonProperty('is_supported')]
    public ?bool $isSupported;

    /**
     * @var ?value-of<ECommerceStoreAutomationsAbandonedBrowseStatus> $status Status of the abandonedBrowse automation.
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @param array{
     *   id?: ?string,
     *   isSupported?: ?bool,
     *   status?: ?value-of<ECommerceStoreAutomationsAbandonedBrowseStatus>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->isSupported = $values['isSupported'] ?? null;
        $this->status = $values['status'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

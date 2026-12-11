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
 * Details for the automations attached to this store.
 */
class ECommerceStoreAutomations extends JsonSerializableType
{
    /**
     * @var ?ECommerceStoreAutomationsAbandonedBrowse $abandonedBrowse abandonedBrowse automation details. abandonedBrowse is also known as Product Retargeting Email or Retarget Site Visitors on the web.
     */
    #[JsonProperty('abandoned_browse')]
    public ?ECommerceStoreAutomationsAbandonedBrowse $abandonedBrowse;

    /**
     * @var ?ECommerceStoreAutomationsAbandonedCart $abandonedCart abandonedCart automation details.
     */
    #[JsonProperty('abandoned_cart')]
    public ?ECommerceStoreAutomationsAbandonedCart $abandonedCart;

    /**
     * @param array{
     *   abandonedBrowse?: ?ECommerceStoreAutomationsAbandonedBrowse,
     *   abandonedCart?: ?ECommerceStoreAutomationsAbandonedCart,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->abandonedBrowse = $values['abandonedBrowse'] ?? null;
        $this->abandonedCart = $values['abandonedCart'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

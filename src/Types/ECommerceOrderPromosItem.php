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

class ECommerceOrderPromosItem extends JsonSerializableType
{
    /**
     * @var ?float $amountDiscounted The amount of discount applied on the total price. For example if the total cost was $100 and the customer paid $95.5, amount_discounted will be 4.5 For free shipping set amount_discounted to 0
     */
    #[JsonProperty('amount_discounted')]
    public ?float $amountDiscounted;

    /**
     * @var ?string $code The Promo Code
     */
    #[JsonProperty('code')]
    public ?string $code;

    /**
     * @var ?value-of<ECommerceOrderPromosItemType> $type Type of discount. For free shipping set type to fixed
     */
    #[JsonProperty('type')]
    public ?string $type;

    /**
     * @param array{
     *   amountDiscounted?: ?float,
     *   code?: ?string,
     *   type?: ?value-of<ECommerceOrderPromosItemType>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->amountDiscounted = $values['amountDiscounted'] ?? null;
        $this->code = $values['code'] ?? null;
        $this->type = $values['type'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

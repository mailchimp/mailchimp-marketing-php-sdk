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

namespace Mailchimp\Ecommerce\Types;

use Mailchimp\Core\Json\JsonSerializableType;
use Mailchimp\Core\Json\JsonProperty;
use Mailchimp\Core\Types\Union;

class UpdateStoreOrderEcommerceRequestPromosItem extends JsonSerializableType
{
    /**
     * @var (
     *    float
     *   |string
     * ) $amountDiscounted
     */
    #[JsonProperty('amount_discounted'), Union('float', 'string')]
    public float|string $amountDiscounted;

    /**
     * @var string $code The Promo Code
     */
    #[JsonProperty('code')]
    public string $code;

    /**
     * @var value-of<UpdateStoreOrderEcommerceRequestPromosItemType> $type Type of discount. For free shipping set type to fixed
     */
    #[JsonProperty('type')]
    public string $type;

    /**
     * @param array{
     *   amountDiscounted: (
     *    float
     *   |string
     * ),
     *   code: string,
     *   type: value-of<UpdateStoreOrderEcommerceRequestPromosItemType>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->amountDiscounted = $values['amountDiscounted'];
        $this->code = $values['code'];
        $this->type = $values['type'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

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
use Mailchimp\Types\EcommerceStoresOrdersPost;

/**
 * Information about a specific order line.
 */
class CreateStoreOrderEcommerceRequestLinesItem extends JsonSerializableType
{
    /**
     * @var (
     *    float
     *   |string
     * )|null $discount
     */
    #[JsonProperty('discount'), Union('float', 'string', 'null')]
    public float|string|null $discount;

    /**
     * @var string $id A unique identifier for the order line item.
     */
    #[JsonProperty('id')]
    public string $id;

    /**
     * @var (
     *    float
     *   |string
     * ) $price
     */
    #[JsonProperty('price'), Union('float', 'string')]
    public float|string $price;

    /**
     * @var ?EcommerceStoresOrdersPost $product
     */
    #[JsonProperty('product')]
    public ?EcommerceStoresOrdersPost $product;

    /**
     * @var string $productId A unique identifier for the product associated with the order line item.
     */
    #[JsonProperty('product_id')]
    public string $productId;

    /**
     * @var string $productVariantId A unique identifier for the product variant associated with the order line item.
     */
    #[JsonProperty('product_variant_id')]
    public string $productVariantId;

    /**
     * @var int $quantity The quantity of an order line item.
     */
    #[JsonProperty('quantity')]
    public int $quantity;

    /**
     * @param array{
     *   id: string,
     *   price: (
     *    float
     *   |string
     * ),
     *   productId: string,
     *   productVariantId: string,
     *   quantity: int,
     *   discount?: (
     *    float
     *   |string
     * )|null,
     *   product?: ?EcommerceStoresOrdersPost,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->discount = $values['discount'] ?? null;
        $this->id = $values['id'];
        $this->price = $values['price'];
        $this->product = $values['product'] ?? null;
        $this->productId = $values['productId'];
        $this->productVariantId = $values['productVariantId'];
        $this->quantity = $values['quantity'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

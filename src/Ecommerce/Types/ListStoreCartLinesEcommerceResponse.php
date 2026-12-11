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
use Mailchimp\Core\Types\ArrayType;
use Mailchimp\Types\ECommerceCartLineItem;

/**
 * A collection of a cart's line items.
 */
class ListStoreCartLinesEcommerceResponse extends JsonSerializableType
{
    /**
     * @var ?array<ListStoreCartLinesEcommerceResponseLinksItem> $links A list of link types and descriptions for the API schema documents.
     */
    #[JsonProperty('_links'), ArrayType([ListStoreCartLinesEcommerceResponseLinksItem::class])]
    public ?array $links;

    /**
     * @var ?string $cartId The cart id.
     */
    #[JsonProperty('cart_id')]
    public ?string $cartId;

    /**
     * @var ?array<ECommerceCartLineItem> $lines An array of objects, each representing a cart's line item.
     */
    #[JsonProperty('lines'), ArrayType([ECommerceCartLineItem::class])]
    public ?array $lines;

    /**
     * @var ?string $storeId The store id.
     */
    #[JsonProperty('store_id')]
    public ?string $storeId;

    /**
     * @var ?int $totalItems The total number of items matching the query regardless of pagination.
     */
    #[JsonProperty('total_items')]
    public ?int $totalItems;

    /**
     * @param array{
     *   links?: ?array<ListStoreCartLinesEcommerceResponseLinksItem>,
     *   cartId?: ?string,
     *   lines?: ?array<ECommerceCartLineItem>,
     *   storeId?: ?string,
     *   totalItems?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->links = $values['links'] ?? null;
        $this->cartId = $values['cartId'] ?? null;
        $this->lines = $values['lines'] ?? null;
        $this->storeId = $values['storeId'] ?? null;
        $this->totalItems = $values['totalItems'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

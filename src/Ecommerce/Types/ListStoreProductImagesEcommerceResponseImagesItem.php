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

/**
 * Information about a specific product image.
 */
class ListStoreProductImagesEcommerceResponseImagesItem extends JsonSerializableType
{
    /**
     * @var ?array<ListStoreProductImagesEcommerceResponseImagesItemLinksItem> $links A list of link types and descriptions for the API schema documents.
     */
    #[JsonProperty('_links'), ArrayType([ListStoreProductImagesEcommerceResponseImagesItemLinksItem::class])]
    public ?array $links;

    /**
     * @var ?string $id A unique identifier for the product image.
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?string $url The URL for a product image.
     */
    #[JsonProperty('url')]
    public ?string $url;

    /**
     * @var ?array<string> $variantIds The list of product variants using the image.
     */
    #[JsonProperty('variant_ids'), ArrayType(['string'])]
    public ?array $variantIds;

    /**
     * @param array{
     *   links?: ?array<ListStoreProductImagesEcommerceResponseImagesItemLinksItem>,
     *   id?: ?string,
     *   url?: ?string,
     *   variantIds?: ?array<string>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->links = $values['links'] ?? null;
        $this->id = $values['id'] ?? null;
        $this->url = $values['url'] ?? null;
        $this->variantIds = $values['variantIds'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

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

namespace Mailchimp\Reporting\Types;

use Mailchimp\Core\Json\JsonSerializableType;
use Mailchimp\Core\Json\JsonProperty;

class ListFacebookAdEcommerceProductActivityReportingResponseProductsItem extends JsonSerializableType
{
    /**
     * @var ?string $currencyCode
     */
    #[JsonProperty('currency_code')]
    public ?string $currencyCode;

    /**
     * @var ?string $imageUrl
     */
    #[JsonProperty('image_url')]
    public ?string $imageUrl;

    /**
     * @var ?int $recommendationPurchased
     */
    #[JsonProperty('recommendation_purchased')]
    public ?int $recommendationPurchased;

    /**
     * @var ?int $recommendationTotal
     */
    #[JsonProperty('recommendation_total')]
    public ?int $recommendationTotal;

    /**
     * @var ?string $sku
     */
    #[JsonProperty('sku')]
    public ?string $sku;

    /**
     * @var ?string $title
     */
    #[JsonProperty('title')]
    public ?string $title;

    /**
     * @var ?float $totalPurchased
     */
    #[JsonProperty('total_purchased')]
    public ?float $totalPurchased;

    /**
     * @var ?float $totalRevenue
     */
    #[JsonProperty('total_revenue')]
    public ?float $totalRevenue;

    /**
     * @param array{
     *   currencyCode?: ?string,
     *   imageUrl?: ?string,
     *   recommendationPurchased?: ?int,
     *   recommendationTotal?: ?int,
     *   sku?: ?string,
     *   title?: ?string,
     *   totalPurchased?: ?float,
     *   totalRevenue?: ?float,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->currencyCode = $values['currencyCode'] ?? null;
        $this->imageUrl = $values['imageUrl'] ?? null;
        $this->recommendationPurchased = $values['recommendationPurchased'] ?? null;
        $this->recommendationTotal = $values['recommendationTotal'] ?? null;
        $this->sku = $values['sku'] ?? null;
        $this->title = $values['title'] ?? null;
        $this->totalPurchased = $values['totalPurchased'] ?? null;
        $this->totalRevenue = $values['totalRevenue'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

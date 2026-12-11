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
use Mailchimp\Core\Types\ArrayType;

/**
 * Assign subscribers to interests to group them together. Interests are referred to as 'group names' in the Mailchimp application.
 */
class Interest extends JsonSerializableType
{
    /**
     * @var ?array<InterestLinksItem> $links A list of link types and descriptions for the API schema documents.
     */
    #[JsonProperty('_links'), ArrayType([InterestLinksItem::class])]
    public ?array $links;

    /**
     * @var ?string $categoryId The id for the interest category.
     */
    #[JsonProperty('category_id')]
    public ?string $categoryId;

    /**
     * @var ?int $displayOrder The display order for interests.
     */
    #[JsonProperty('display_order')]
    public ?int $displayOrder;

    /**
     * @var ?string $id The ID for the interest.
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?string $listId The ID for the list that this interest belongs to.
     */
    #[JsonProperty('list_id')]
    public ?string $listId;

    /**
     * @var ?string $name The name of the interest. This can be shown publicly on a subscription form.
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var ?string $subscriberCount The number of subscribers associated with this interest.
     */
    #[JsonProperty('subscriber_count')]
    public ?string $subscriberCount;

    /**
     * @param array{
     *   links?: ?array<InterestLinksItem>,
     *   categoryId?: ?string,
     *   displayOrder?: ?int,
     *   id?: ?string,
     *   listId?: ?string,
     *   name?: ?string,
     *   subscriberCount?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->links = $values['links'] ?? null;
        $this->categoryId = $values['categoryId'] ?? null;
        $this->displayOrder = $values['displayOrder'] ?? null;
        $this->id = $values['id'] ?? null;
        $this->listId = $values['listId'] ?? null;
        $this->name = $values['name'] ?? null;
        $this->subscriberCount = $values['subscriberCount'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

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

namespace Mailchimp\LandingPages\Requests;

use Mailchimp\Core\Json\JsonSerializableType;
use Mailchimp\Core\Json\JsonProperty;
use Mailchimp\LandingPages\Types\UpdateLandingPagesRequestTracking;

class UpdateLandingPagesRequest extends JsonSerializableType
{
    /**
     * @var ?string $description The description of this landing page.
     */
    #[JsonProperty('description')]
    public ?string $description;

    /**
     * @var ?string $listId The list's ID associated with this landing page.
     */
    #[JsonProperty('list_id')]
    public ?string $listId;

    /**
     * @var ?string $name The name of this landing page.
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var ?string $storeId The ID of the store associated with this landing page.
     */
    #[JsonProperty('store_id')]
    public ?string $storeId;

    /**
     * @var ?string $title The title of this landing page seen in the browser's title bar.
     */
    #[JsonProperty('title')]
    public ?string $title;

    /**
     * @var ?UpdateLandingPagesRequestTracking $tracking The tracking settings applied to this landing page.
     */
    #[JsonProperty('tracking')]
    public ?UpdateLandingPagesRequestTracking $tracking;

    /**
     * @param array{
     *   description?: ?string,
     *   listId?: ?string,
     *   name?: ?string,
     *   storeId?: ?string,
     *   title?: ?string,
     *   tracking?: ?UpdateLandingPagesRequestTracking,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->description = $values['description'] ?? null;
        $this->listId = $values['listId'] ?? null;
        $this->name = $values['name'] ?? null;
        $this->storeId = $values['storeId'] ?? null;
        $this->title = $values['title'] ?? null;
        $this->tracking = $values['tracking'] ?? null;
    }
}

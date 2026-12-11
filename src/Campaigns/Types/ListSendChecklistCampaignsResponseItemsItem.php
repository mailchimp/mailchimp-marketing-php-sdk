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

namespace Mailchimp\Campaigns\Types;

use Mailchimp\Core\Json\JsonSerializableType;
use Mailchimp\Core\Json\JsonProperty;

class ListSendChecklistCampaignsResponseItemsItem extends JsonSerializableType
{
    /**
     * @var ?string $details Details about the specific feedback item.
     */
    #[JsonProperty('details')]
    public ?string $details;

    /**
     * @var ?string $heading The heading for the specific item.
     */
    #[JsonProperty('heading')]
    public ?string $heading;

    /**
     * @var ?int $id The ID for the specific item.
     */
    #[JsonProperty('id')]
    public ?int $id;

    /**
     * @var ?value-of<ListSendChecklistCampaignsResponseItemsItemType> $type The item type.
     */
    #[JsonProperty('type')]
    public ?string $type;

    /**
     * @param array{
     *   details?: ?string,
     *   heading?: ?string,
     *   id?: ?int,
     *   type?: ?value-of<ListSendChecklistCampaignsResponseItemsItemType>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->details = $values['details'] ?? null;
        $this->heading = $values['heading'] ?? null;
        $this->id = $values['id'] ?? null;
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

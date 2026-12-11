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
 * A single marketing permission a subscriber has either opted-in to or opted-out of.
 */
class ListMembersMarketingPermissionsItem extends JsonSerializableType
{
    /**
     * @var ?bool $enabled If the subscriber has opted-in to the marketing permission.
     */
    #[JsonProperty('enabled')]
    public ?bool $enabled;

    /**
     * @var ?string $marketingPermissionId The id for the marketing permission on the list
     */
    #[JsonProperty('marketing_permission_id')]
    public ?string $marketingPermissionId;

    /**
     * @var ?string $text The text of the marketing permission.
     */
    #[JsonProperty('text')]
    public ?string $text;

    /**
     * @param array{
     *   enabled?: ?bool,
     *   marketingPermissionId?: ?string,
     *   text?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->enabled = $values['enabled'] ?? null;
        $this->marketingPermissionId = $values['marketingPermissionId'] ?? null;
        $this->text = $values['text'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

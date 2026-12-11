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

namespace Mailchimp\AuthorizedApps\Types;

use Mailchimp\Core\Json\JsonSerializableType;
use Mailchimp\Core\Json\JsonProperty;
use Mailchimp\Core\Types\ArrayType;

/**
 * An authorized app.
 */
class ListAuthorizedAppsResponseAppsItem extends JsonSerializableType
{
    /**
     * @var ?array<ListAuthorizedAppsResponseAppsItemLinksItem> $links A list of link types and descriptions for the API schema documents.
     */
    #[JsonProperty('_links'), ArrayType([ListAuthorizedAppsResponseAppsItemLinksItem::class])]
    public ?array $links;

    /**
     * @var ?string $description A short description of the application.
     */
    #[JsonProperty('description')]
    public ?string $description;

    /**
     * @var ?int $id The ID for the application.
     */
    #[JsonProperty('id')]
    public ?int $id;

    /**
     * @var ?string $name The name of the application.
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var ?array<string> $users An array of usernames for users who have linked the app.
     */
    #[JsonProperty('users'), ArrayType(['string'])]
    public ?array $users;

    /**
     * @param array{
     *   links?: ?array<ListAuthorizedAppsResponseAppsItemLinksItem>,
     *   description?: ?string,
     *   id?: ?int,
     *   name?: ?string,
     *   users?: ?array<string>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->links = $values['links'] ?? null;
        $this->description = $values['description'] ?? null;
        $this->id = $values['id'] ?? null;
        $this->name = $values['name'] ?? null;
        $this->users = $values['users'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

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

namespace Mailchimp\FileManager\Types;

use Mailchimp\Core\Json\JsonSerializableType;
use Mailchimp\Core\Json\JsonProperty;
use Mailchimp\Core\Types\ArrayType;
use DateTime;
use Mailchimp\Core\Types\Date;

/**
 * An individual folder listed in the File Manager.
 */
class ListFoldersFileManagerResponseFoldersItem extends JsonSerializableType
{
    /**
     * @var ?array<ListFoldersFileManagerResponseFoldersItemLinksItem> $links A list of link types and descriptions for the API schema documents.
     */
    #[JsonProperty('_links'), ArrayType([ListFoldersFileManagerResponseFoldersItemLinksItem::class])]
    public ?array $links;

    /**
     * @var ?DateTime $createdAt The date and time a file was added to the File Manager in ISO 8601 format.
     */
    #[JsonProperty('created_at'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $createdAt;

    /**
     * @var ?string $createdBy The username of the profile that created the folder.
     */
    #[JsonProperty('created_by')]
    public ?string $createdBy;

    /**
     * @var ?int $fileCount The number of files in the folder.
     */
    #[JsonProperty('file_count')]
    public ?int $fileCount;

    /**
     * @var ?int $id The unique id for the folder.
     */
    #[JsonProperty('id')]
    public ?int $id;

    /**
     * @var ?string $name The name of the folder.
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @param array{
     *   links?: ?array<ListFoldersFileManagerResponseFoldersItemLinksItem>,
     *   createdAt?: ?DateTime,
     *   createdBy?: ?string,
     *   fileCount?: ?int,
     *   id?: ?int,
     *   name?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->links = $values['links'] ?? null;
        $this->createdAt = $values['createdAt'] ?? null;
        $this->createdBy = $values['createdBy'] ?? null;
        $this->fileCount = $values['fileCount'] ?? null;
        $this->id = $values['id'] ?? null;
        $this->name = $values['name'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

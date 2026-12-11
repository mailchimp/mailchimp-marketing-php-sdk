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
use Mailchimp\Types\GalleryFile;

/**
 * A list of available images and files stored in the File Manager for the account.
 */
class ListFolderFilesFileManagerResponse extends JsonSerializableType
{
    /**
     * @var ?array<ListFolderFilesFileManagerResponseLinksItem> $links A list of link types and descriptions for the API schema documents.
     */
    #[JsonProperty('_links'), ArrayType([ListFolderFilesFileManagerResponseLinksItem::class])]
    public ?array $links;

    /**
     * @var ?array<GalleryFile> $files  A list of files and images in an account.
     */
    #[JsonProperty('files'), ArrayType([GalleryFile::class])]
    public ?array $files;

    /**
     * @var ?float $totalFileSize The total size of all File Manager files in bytes.
     */
    #[JsonProperty('total_file_size')]
    public ?float $totalFileSize;

    /**
     * @var ?int $totalItems The total number of items matching the query regardless of pagination.
     */
    #[JsonProperty('total_items')]
    public ?int $totalItems;

    /**
     * @param array{
     *   links?: ?array<ListFolderFilesFileManagerResponseLinksItem>,
     *   files?: ?array<GalleryFile>,
     *   totalFileSize?: ?float,
     *   totalItems?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->links = $values['links'] ?? null;
        $this->files = $values['files'] ?? null;
        $this->totalFileSize = $values['totalFileSize'] ?? null;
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

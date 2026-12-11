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

namespace Mailchimp\AccountExports\Types;

use Mailchimp\Core\Json\JsonSerializableType;
use Mailchimp\Core\Json\JsonProperty;
use Mailchimp\Core\Types\ArrayType;
use DateTime;
use Mailchimp\Core\Types\Date;

/**
 * An account export.
 */
class ListAccountExportsResponseExportsItem extends JsonSerializableType
{
    /**
     * @var ?array<ListAccountExportsResponseExportsItemLinksItem> $links A list of link types and descriptions for the API schema documents.
     */
    #[JsonProperty('_links'), ArrayType([ListAccountExportsResponseExportsItemLinksItem::class])]
    public ?array $links;

    /**
     * @var ?string $downloadUrl If the export is finished, the download URL for an export. URLs are only valid for 90 days after the export completes.
     */
    #[JsonProperty('download_url')]
    public ?string $downloadUrl;

    /**
     * @var ?int $exportId The ID for the export.
     */
    #[JsonProperty('export_id')]
    public ?int $exportId;

    /**
     * @var ?DateTime $finished If finished, the finish time for the export.
     */
    #[JsonProperty('finished'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $finished;

    /**
     * @var ?int $sizeInBytes The size of the uncompressed export in bytes.
     */
    #[JsonProperty('size_in_bytes')]
    public ?int $sizeInBytes;

    /**
     * @var ?DateTime $started Start time for the export.
     */
    #[JsonProperty('started'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $started;

    /**
     * @param array{
     *   links?: ?array<ListAccountExportsResponseExportsItemLinksItem>,
     *   downloadUrl?: ?string,
     *   exportId?: ?int,
     *   finished?: ?DateTime,
     *   sizeInBytes?: ?int,
     *   started?: ?DateTime,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->links = $values['links'] ?? null;
        $this->downloadUrl = $values['downloadUrl'] ?? null;
        $this->exportId = $values['exportId'] ?? null;
        $this->finished = $values['finished'] ?? null;
        $this->sizeInBytes = $values['sizeInBytes'] ?? null;
        $this->started = $values['started'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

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

namespace Mailchimp\SmsCampaigns\Requests;

use Mailchimp\Core\Json\JsonSerializableType;
use Mailchimp\Core\Json\JsonProperty;
use Mailchimp\Core\Types\ArrayType;

class CreateSmsCampaignsRequest extends JsonSerializableType
{
    /**
     * @var string $name The name of the campaign.
     */
    #[JsonProperty('name')]
    public string $name;

    /**
     * @var int $listId The numeric ID of the list to send the campaign to.
     */
    #[JsonProperty('list_id')]
    public int $listId;

    /**
     * @var ?string $folderId The ID of the folder to place this campaign in.
     */
    #[JsonProperty('folder_id')]
    public ?string $folderId;

    /**
     * @var ?array<int> $segments The segment IDs to target for this campaign.
     */
    #[JsonProperty('segments'), ArrayType(['integer'])]
    public ?array $segments;

    /**
     * @var ?array<int> $excludedSegments The segment IDs to exclude from this campaign.
     */
    #[JsonProperty('excluded_segments'), ArrayType(['integer'])]
    public ?array $excludedSegments;

    /**
     * @param array{
     *   name: string,
     *   listId: int,
     *   folderId?: ?string,
     *   segments?: ?array<int>,
     *   excludedSegments?: ?array<int>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->name = $values['name'];
        $this->listId = $values['listId'];
        $this->folderId = $values['folderId'] ?? null;
        $this->segments = $values['segments'] ?? null;
        $this->excludedSegments = $values['excludedSegments'] ?? null;
    }
}

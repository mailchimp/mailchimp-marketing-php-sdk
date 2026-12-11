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

namespace Mailchimp\Lists\Requests;

use Mailchimp\Core\Json\JsonSerializableType;
use Mailchimp\Core\Json\JsonProperty;
use Mailchimp\Lists\Types\CreateMemberTagListsRequestTagsItem;
use Mailchimp\Core\Types\ArrayType;

class CreateMemberTagListsRequest extends JsonSerializableType
{
    /**
     * @var ?bool $isSyncing When is_syncing is true, automations based on the tags in the request will not fire
     */
    #[JsonProperty('is_syncing')]
    public ?bool $isSyncing;

    /**
     * @var array<CreateMemberTagListsRequestTagsItem> $tags A list of tags assigned to the list member.
     */
    #[JsonProperty('tags'), ArrayType([CreateMemberTagListsRequestTagsItem::class])]
    public array $tags;

    /**
     * @param array{
     *   tags: array<CreateMemberTagListsRequestTagsItem>,
     *   isSyncing?: ?bool,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->isSyncing = $values['isSyncing'] ?? null;
        $this->tags = $values['tags'];
    }
}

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

namespace Mailchimp\Conversations\Requests;

use Mailchimp\Core\Json\JsonSerializableType;
use Mailchimp\Conversations\Types\ListConversationsRequestHasUnreadMessages;

class ListConversationsRequest extends JsonSerializableType
{
    /**
     * @var ?array<string> $fields A comma-separated list of fields to return. Reference parameters of sub-objects with dot notation.
     */
    public ?array $fields;

    /**
     * @var ?array<string> $excludeFields A comma-separated list of fields to exclude. Reference parameters of sub-objects with dot notation.
     */
    public ?array $excludeFields;

    /**
     * @var ?int $count The number of records to return. Default value is 10. Maximum value is 1000
     */
    public ?int $count;

    /**
     * @var ?int $offset Used for [pagination](https://mailchimp.com/developer/marketing/docs/methods-parameters/#pagination), this is the number of records from a collection to skip. Default value is 0.
     */
    public ?int $offset;

    /**
     * @var ?value-of<ListConversationsRequestHasUnreadMessages> $hasUnreadMessages Whether the conversation has any unread messages.
     */
    public ?string $hasUnreadMessages;

    /**
     * @var ?string $listId The unique id for the list.
     */
    public ?string $listId;

    /**
     * @var ?string $campaignId The unique id for the campaign.
     */
    public ?string $campaignId;

    /**
     * @param array{
     *   fields?: ?array<string>,
     *   excludeFields?: ?array<string>,
     *   count?: ?int,
     *   offset?: ?int,
     *   hasUnreadMessages?: ?value-of<ListConversationsRequestHasUnreadMessages>,
     *   listId?: ?string,
     *   campaignId?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->fields = $values['fields'] ?? null;
        $this->excludeFields = $values['excludeFields'] ?? null;
        $this->count = $values['count'] ?? null;
        $this->offset = $values['offset'] ?? null;
        $this->hasUnreadMessages = $values['hasUnreadMessages'] ?? null;
        $this->listId = $values['listId'] ?? null;
        $this->campaignId = $values['campaignId'] ?? null;
    }
}

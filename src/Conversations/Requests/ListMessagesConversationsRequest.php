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
use Mailchimp\Conversations\Types\ListMessagesConversationsRequestIsRead;
use DateTime;

class ListMessagesConversationsRequest extends JsonSerializableType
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
     * @var ?value-of<ListMessagesConversationsRequestIsRead> $isRead Whether a conversation message has been marked as read.
     */
    public ?string $isRead;

    /**
     * @var ?DateTime $beforeTimestamp Restrict the response to messages created before the set time. Uses ISO 8601 time format: 2015-10-21T15:41:36+00:00.
     */
    public ?DateTime $beforeTimestamp;

    /**
     * @var ?DateTime $sinceTimestamp Restrict the response to messages created after the set time. Uses ISO 8601 time format: 2015-10-21T15:41:36+00:00.
     */
    public ?DateTime $sinceTimestamp;

    /**
     * @param array{
     *   fields?: ?array<string>,
     *   excludeFields?: ?array<string>,
     *   isRead?: ?value-of<ListMessagesConversationsRequestIsRead>,
     *   beforeTimestamp?: ?DateTime,
     *   sinceTimestamp?: ?DateTime,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->fields = $values['fields'] ?? null;
        $this->excludeFields = $values['excludeFields'] ?? null;
        $this->isRead = $values['isRead'] ?? null;
        $this->beforeTimestamp = $values['beforeTimestamp'] ?? null;
        $this->sinceTimestamp = $values['sinceTimestamp'] ?? null;
    }
}

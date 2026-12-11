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
use DateTime;
use Mailchimp\Core\Json\JsonProperty;
use Mailchimp\Core\Types\Date;

/**
 * The most recent Note added about this member.
 */
class ListsSegmentsMembersLastNote extends JsonSerializableType
{
    /**
     * @var ?DateTime $createdAt The date and time the note was created in ISO 8601 format.
     */
    #[JsonProperty('created_at'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $createdAt;

    /**
     * @var ?string $createdBy The author of the note.
     */
    #[JsonProperty('created_by')]
    public ?string $createdBy;

    /**
     * @var ?string $note The content of the note.
     */
    #[JsonProperty('note')]
    public ?string $note;

    /**
     * @var ?int $noteId The note id.
     */
    #[JsonProperty('note_id')]
    public ?int $noteId;

    /**
     * @param array{
     *   createdAt?: ?DateTime,
     *   createdBy?: ?string,
     *   note?: ?string,
     *   noteId?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->createdAt = $values['createdAt'] ?? null;
        $this->createdBy = $values['createdBy'] ?? null;
        $this->note = $values['note'] ?? null;
        $this->noteId = $values['noteId'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

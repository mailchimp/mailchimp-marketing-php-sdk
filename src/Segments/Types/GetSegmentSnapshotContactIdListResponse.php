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

namespace Mailchimp\Segments\Types;

use Mailchimp\Core\Json\JsonSerializableType;
use Mailchimp\Core\Json\JsonProperty;
use Mailchimp\Core\Types\ArrayType;

/**
 * A list of the members in a segment snapshot.
 */
class GetSegmentSnapshotContactIdListResponse extends JsonSerializableType
{
    /**
     * @var ?array<GetSegmentSnapshotContactIdListResponseLinksItem> $links A list of link types and descriptions for the API schema documents.
     */
    #[JsonProperty('_links'), ArrayType([GetSegmentSnapshotContactIdListResponseLinksItem::class])]
    public ?array $links;

    /**
     * @var ?array<GetSegmentSnapshotContactIdListResponseMembersItem> $members A list of the members in a segment snapshot.
     */
    #[JsonProperty('members'), ArrayType([GetSegmentSnapshotContactIdListResponseMembersItem::class])]
    public ?array $members;

    /**
     * @var ?string $nextCursor A cursor pointing to the last item on this page of the collection. Paginate through a collection of records by setting the `cursor` parameter on a subsequent request to this value.
     */
    #[JsonProperty('next_cursor')]
    public ?string $nextCursor;

    /**
     * @var ?int $totalItems The total number of members in the snapshot. It is the same on each page.
     */
    #[JsonProperty('total_items')]
    public ?int $totalItems;

    /**
     * @param array{
     *   links?: ?array<GetSegmentSnapshotContactIdListResponseLinksItem>,
     *   members?: ?array<GetSegmentSnapshotContactIdListResponseMembersItem>,
     *   nextCursor?: ?string,
     *   totalItems?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->links = $values['links'] ?? null;
        $this->members = $values['members'] ?? null;
        $this->nextCursor = $values['nextCursor'] ?? null;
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

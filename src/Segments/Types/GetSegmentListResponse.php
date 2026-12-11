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
 * A list of segments. Each segment contains only its metadata.
 */
class GetSegmentListResponse extends JsonSerializableType
{
    /**
     * @var ?array<GetSegmentListResponseLinksItem> $links A list of link types and descriptions for the API schema documents.
     */
    #[JsonProperty('_links'), ArrayType([GetSegmentListResponseLinksItem::class])]
    public ?array $links;

    /**
     * @var ?string $nextCursor A cursor pointing to the last item on this page of the collection. Paginate through a collection of records by setting the `cursor` parameter on a subsequent request to this value.
     */
    #[JsonProperty('next_cursor')]
    public ?string $nextCursor;

    /**
     * @var ?array<GetSegmentListResponseSegmentsItem> $segments The segments of the list. The `read_only` property of each segment shows if you can update it.
     */
    #[JsonProperty('segments'), ArrayType([GetSegmentListResponseSegmentsItem::class])]
    public ?array $segments;

    /**
     * @var ?int $totalItems The total number of segments that match the request. It does not change with `count` or `cursor`.
     */
    #[JsonProperty('total_items')]
    public ?int $totalItems;

    /**
     * @param array{
     *   links?: ?array<GetSegmentListResponseLinksItem>,
     *   nextCursor?: ?string,
     *   segments?: ?array<GetSegmentListResponseSegmentsItem>,
     *   totalItems?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->links = $values['links'] ?? null;
        $this->nextCursor = $values['nextCursor'] ?? null;
        $this->segments = $values['segments'] ?? null;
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

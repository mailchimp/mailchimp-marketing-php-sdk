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

namespace Mailchimp\Segments\Requests;

use Mailchimp\Core\Json\JsonSerializableType;
use Mailchimp\Segments\Types\GetSegmentListRequestSortField;
use Mailchimp\Segments\Types\GetSegmentListRequestSortDir;

class GetSegmentListRequest extends JsonSerializableType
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
     * @var ?int $count The number of segments to return. The default is 10. Use a whole number from 1 to 1000. If you use a different value, the API returns a 400 error. The API does not change the value.
     */
    public ?int $count;

    /**
     * @var ?string $cursor To get the next page of segments, set `cursor` to the `next_cursor` value from the previous response. Do not make or change a cursor value. If you do, pagination can stop without notice. To get the first page, do not include `cursor`. If a response does not contain `next_cursor`, there are no more pages. If segments are created or deleted while you get the pages, the response can skip or repeat a segment.
     */
    public ?string $cursor;

    /**
     * @var string $listId The unique ID of the list to get segments from.
     */
    public string $listId;

    /**
     * @var ?value-of<GetSegmentListRequestSortField> $sortField The field to sort the segments by.
     */
    public ?string $sortField;

    /**
     * @var ?value-of<GetSegmentListRequestSortDir> $sortDir The sort direction. The default is DESC. Use ASC or DESC. The value is not case-sensitive. If you use a different value, the API returns a 400 error.
     */
    public ?string $sortDir;

    /**
     * @param array{
     *   listId: string,
     *   fields?: ?array<string>,
     *   excludeFields?: ?array<string>,
     *   count?: ?int,
     *   cursor?: ?string,
     *   sortField?: ?value-of<GetSegmentListRequestSortField>,
     *   sortDir?: ?value-of<GetSegmentListRequestSortDir>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->fields = $values['fields'] ?? null;
        $this->excludeFields = $values['excludeFields'] ?? null;
        $this->count = $values['count'] ?? null;
        $this->cursor = $values['cursor'] ?? null;
        $this->listId = $values['listId'];
        $this->sortField = $values['sortField'] ?? null;
        $this->sortDir = $values['sortDir'] ?? null;
    }
}

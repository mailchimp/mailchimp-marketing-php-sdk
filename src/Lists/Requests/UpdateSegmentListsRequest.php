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
use Mailchimp\Lists\Types\UpdateSegmentListsRequestOptions;
use Mailchimp\Core\Types\ArrayType;

class UpdateSegmentListsRequest extends JsonSerializableType
{
    /**
     * @var ?string $name The name of the segment.
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var ?UpdateSegmentListsRequestOptions $options The [conditions of the segment](https://mailchimp.com/help/save-and-manage-segments/). Static and fuzzy segments don't have conditions.
     */
    #[JsonProperty('options')]
    public ?UpdateSegmentListsRequestOptions $options;

    /**
     * @var ?array<string> $staticSegment An array of emails to be used for a static segment. Any emails provided that are not present on the list will be ignored. Passing an empty array for an existing static segment will reset that segment and remove all members. This field cannot be provided with the `options` field.
     */
    #[JsonProperty('static_segment'), ArrayType(['string'])]
    public ?array $staticSegment;

    /**
     * @param array{
     *   name?: ?string,
     *   options?: ?UpdateSegmentListsRequestOptions,
     *   staticSegment?: ?array<string>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->name = $values['name'] ?? null;
        $this->options = $values['options'] ?? null;
        $this->staticSegment = $values['staticSegment'] ?? null;
    }
}

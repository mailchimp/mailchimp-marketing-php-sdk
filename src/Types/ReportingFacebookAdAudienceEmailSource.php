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
use Mailchimp\Core\Json\JsonProperty;

class ReportingFacebookAdAudienceEmailSource extends JsonSerializableType
{
    /**
     * @var ?bool $isSegment Is the source reference a segment
     */
    #[JsonProperty('is_segment')]
    public ?bool $isSegment;

    /**
     * @var ?string $listName Associated list name to the source
     */
    #[JsonProperty('list_name')]
    public ?string $listName;

    /**
     * @var ?string $name Email source name
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var ?string $segmentType Segment type if this source is tied to a segment
     */
    #[JsonProperty('segment_type')]
    public ?string $segmentType;

    /**
     * @var ?string $type Type of the email source
     */
    #[JsonProperty('type')]
    public ?string $type;

    /**
     * @param array{
     *   isSegment?: ?bool,
     *   listName?: ?string,
     *   name?: ?string,
     *   segmentType?: ?string,
     *   type?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->isSegment = $values['isSegment'] ?? null;
        $this->listName = $values['listName'] ?? null;
        $this->name = $values['name'] ?? null;
        $this->segmentType = $values['segmentType'] ?? null;
        $this->type = $values['type'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

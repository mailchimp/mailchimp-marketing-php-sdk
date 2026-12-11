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
use Mailchimp\Types\SegmentDefinition;
use Mailchimp\Core\Json\JsonProperty;

class CreateSegmentRequest extends JsonSerializableType
{
    /**
     * @var SegmentDefinition $definition
     */
    #[JsonProperty('definition')]
    public SegmentDefinition $definition;

    /**
     * @var string $listId The unique ID of the list that contains the segment.
     */
    #[JsonProperty('list_id')]
    public string $listId;

    /**
     * @var string $name The name of the segment.
     */
    #[JsonProperty('name')]
    public string $name;

    /**
     * @param array{
     *   definition: SegmentDefinition,
     *   listId: string,
     *   name: string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->definition = $values['definition'];
        $this->listId = $values['listId'];
        $this->name = $values['name'];
    }
}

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

class CreateListSurveyActionReplicateListsRequest extends JsonSerializableType
{
    /**
     * @var ?string $title The title for the replicated survey.
     */
    #[JsonProperty('title')]
    public ?string $title;

    /**
     * @var ?string $listId The unique ID of the audience for the replicated survey. Defaults to the source survey audience.
     */
    #[JsonProperty('list_id')]
    public ?string $listId;

    /**
     * @param array{
     *   title?: ?string,
     *   listId?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->title = $values['title'] ?? null;
        $this->listId = $values['listId'] ?? null;
    }
}

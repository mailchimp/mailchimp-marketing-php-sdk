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
use Mailchimp\Core\Types\ArrayType;

class BatchAddOrRemoveMembersListsRequest extends JsonSerializableType
{
    /**
     * @var ?array<string> $membersToAdd An array of emails to be used for a static segment. Any emails provided that are not present on the list will be ignored. A maximum of 500 members can be sent.
     */
    #[JsonProperty('members_to_add'), ArrayType(['string'])]
    public ?array $membersToAdd;

    /**
     * @var ?array<string> $membersToRemove An array of emails to be used for a static segment. Any emails provided that are not present on the list will be ignored. A maximum of 500 members can be sent.
     */
    #[JsonProperty('members_to_remove'), ArrayType(['string'])]
    public ?array $membersToRemove;

    /**
     * @param array{
     *   membersToAdd?: ?array<string>,
     *   membersToRemove?: ?array<string>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->membersToAdd = $values['membersToAdd'] ?? null;
        $this->membersToRemove = $values['membersToRemove'] ?? null;
    }
}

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

namespace Mailchimp\Lists\Types;

use Mailchimp\Core\Json\JsonSerializableType;
use Mailchimp\Core\Json\JsonProperty;

/**
 * Add or remove tags on a member by declaring a tag either active or inactive on a member.
 */
class CreateMemberTagListsRequestTagsItem extends JsonSerializableType
{
    /**
     * @var string $name The name of the tag.
     */
    #[JsonProperty('name')]
    public string $name;

    /**
     * @var value-of<CreateMemberTagListsRequestTagsItemStatus> $status The status for the tag on the member, pass in active to add a tag or inactive to remove it.
     */
    #[JsonProperty('status')]
    public string $status;

    /**
     * @param array{
     *   name: string,
     *   status: value-of<CreateMemberTagListsRequestTagsItemStatus>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->name = $values['name'];
        $this->status = $values['status'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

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

namespace Mailchimp\ActivityFeed\Types;

use Mailchimp\Core\Json\JsonSerializableType;
use Mailchimp\Core\Json\JsonProperty;
use Mailchimp\Core\Types\ArrayType;

/**
 * An array of Chimp Chatter messages. There's a maximum of 200 messages present for an account.
 */
class ListChimpChatterActivityFeedResponse extends JsonSerializableType
{
    /**
     * @var ?array<ListChimpChatterActivityFeedResponseLinksItem> $links A list of link types and descriptions for the API schema documents.
     */
    #[JsonProperty('_links'), ArrayType([ListChimpChatterActivityFeedResponseLinksItem::class])]
    public ?array $links;

    /**
     * @var ?array<ListChimpChatterActivityFeedResponseChimpChatterItem> $chimpChatter An array of Chimp Chatter messages. There's a maximum of 200 messages present for an account.
     */
    #[JsonProperty('chimp_chatter'), ArrayType([ListChimpChatterActivityFeedResponseChimpChatterItem::class])]
    public ?array $chimpChatter;

    /**
     * @var ?int $totalItems The total number of items matching the query regardless of pagination.
     */
    #[JsonProperty('total_items')]
    public ?int $totalItems;

    /**
     * @param array{
     *   links?: ?array<ListChimpChatterActivityFeedResponseLinksItem>,
     *   chimpChatter?: ?array<ListChimpChatterActivityFeedResponseChimpChatterItem>,
     *   totalItems?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->links = $values['links'] ?? null;
        $this->chimpChatter = $values['chimpChatter'] ?? null;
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

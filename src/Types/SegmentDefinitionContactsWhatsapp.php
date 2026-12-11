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
use Mailchimp\Core\Types\ArrayType;

class SegmentDefinitionContactsWhatsapp extends JsonSerializableType
{
    /**
     * @var ?array<SegmentDefinitionContactsWhatsappMarketingItem> $marketing The marketing subscription statuses that the segment includes on this channel. Each entry selects one or more statuses. The segment includes the contacts of all entries.
     */
    #[JsonProperty('marketing'), ArrayType([SegmentDefinitionContactsWhatsappMarketingItem::class])]
    public ?array $marketing;

    /**
     * @var ?array<SegmentDefinitionContactsWhatsappTransactionalItem> $transactional Reserved. Do not use this property. If a request includes it, the API returns a 400 error.
     */
    #[JsonProperty('transactional'), ArrayType([SegmentDefinitionContactsWhatsappTransactionalItem::class])]
    public ?array $transactional;

    /**
     * @param array{
     *   marketing?: ?array<SegmentDefinitionContactsWhatsappMarketingItem>,
     *   transactional?: ?array<SegmentDefinitionContactsWhatsappTransactionalItem>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->marketing = $values['marketing'] ?? null;
        $this->transactional = $values['transactional'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

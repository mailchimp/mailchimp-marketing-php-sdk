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

/**
 * The segments the campaign is sent to or excludes.
 */
class FacebookAdRecipientsSegments extends JsonSerializableType
{
    /**
     * @var ?array<FacebookAdRecipientsSegmentsExcludedItem> $excluded Segments whose contacts are excluded from the campaign's recipients.
     */
    #[JsonProperty('excluded'), ArrayType([FacebookAdRecipientsSegmentsExcludedItem::class])]
    public ?array $excluded;

    /**
     * @var ?array<FacebookAdRecipientsSegmentsTargetsItem> $targets Segments the campaign is sent to.
     */
    #[JsonProperty('targets'), ArrayType([FacebookAdRecipientsSegmentsTargetsItem::class])]
    public ?array $targets;

    /**
     * @param array{
     *   excluded?: ?array<FacebookAdRecipientsSegmentsExcludedItem>,
     *   targets?: ?array<FacebookAdRecipientsSegmentsTargetsItem>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->excluded = $values['excluded'] ?? null;
        $this->targets = $values['targets'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

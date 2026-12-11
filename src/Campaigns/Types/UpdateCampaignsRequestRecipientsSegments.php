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

namespace Mailchimp\Campaigns\Types;

use Mailchimp\Core\Json\JsonSerializableType;
use Mailchimp\Core\Json\JsonProperty;
use Mailchimp\Core\Types\ArrayType;

/**
 * The target and excluded segments for the campaign. A list you leave out keeps its current segments, unless `list_id` changes in the same request, which clears both. A GET response can be sent back with either `segments` or `segment_opts` edited: the one sent back unchanged is not written. Changing both in one request returns an error. A `segment_opts` change describes one target, so it replaces every current target and keeps the exclusions, except an exclusion of the new target, which is removed. Up to 10 segments in each list.
 */
class UpdateCampaignsRequestRecipientsSegments extends JsonSerializableType
{
    /**
     * @var ?array<mixed> $excluded Segments whose contacts are excluded. At most 10.
     */
    #[JsonProperty('excluded'), ArrayType(['mixed'])]
    public ?array $excluded;

    /**
     * @var ?array<mixed> $targets Segments to send to. At most 10.
     */
    #[JsonProperty('targets'), ArrayType(['mixed'])]
    public ?array $targets;

    /**
     * @param array{
     *   excluded?: ?array<mixed>,
     *   targets?: ?array<mixed>,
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

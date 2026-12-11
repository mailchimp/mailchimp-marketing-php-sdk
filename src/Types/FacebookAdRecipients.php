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

/**
 * High level audience information for who the outreach targets.
 */
class FacebookAdRecipients extends JsonSerializableType
{
    /**
     * @var ?string $listId The unique list id.
     */
    #[JsonProperty('list_id')]
    public ?string $listId;

    /**
     * @var ?bool $listIsActive The status of the list used, namely if it's deleted or disabled.
     */
    #[JsonProperty('list_is_active')]
    public ?bool $listIsActive;

    /**
     * @var ?string $listName The name of the list.
     */
    #[JsonProperty('list_name')]
    public ?string $listName;

    /**
     * @var ?int $recipientCount Count of the recipients on the associated list. Formatted as an integer.
     */
    #[JsonProperty('recipient_count')]
    public ?int $recipientCount;

    /**
     * @var ?FacebookAdRecipientsSegmentOpts $segmentOpts An object representing all segmentation options. This object should contain a `saved_segment_id` to use an existing segment, or you can create a new segment by including both `match` and `conditions` options.
     */
    #[JsonProperty('segment_opts')]
    public ?FacebookAdRecipientsSegmentOpts $segmentOpts;

    /**
     * @var ?FacebookAdRecipientsSegments $segments The segments the campaign is sent to or excludes.
     */
    #[JsonProperty('segments')]
    public ?FacebookAdRecipientsSegments $segments;

    /**
     * @var ?string $segmentText A description of the [segment](https://mailchimp.com/help/save-and-manage-segments/) used for the campaign. Formatted as a string marked up with HTML.
     */
    #[JsonProperty('segment_text')]
    public ?string $segmentText;

    /**
     * @param array{
     *   listId?: ?string,
     *   listIsActive?: ?bool,
     *   listName?: ?string,
     *   recipientCount?: ?int,
     *   segmentOpts?: ?FacebookAdRecipientsSegmentOpts,
     *   segments?: ?FacebookAdRecipientsSegments,
     *   segmentText?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->listId = $values['listId'] ?? null;
        $this->listIsActive = $values['listIsActive'] ?? null;
        $this->listName = $values['listName'] ?? null;
        $this->recipientCount = $values['recipientCount'] ?? null;
        $this->segmentOpts = $values['segmentOpts'] ?? null;
        $this->segments = $values['segments'] ?? null;
        $this->segmentText = $values['segmentText'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

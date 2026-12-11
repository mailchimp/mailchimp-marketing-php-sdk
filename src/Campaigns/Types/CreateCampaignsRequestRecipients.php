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

/**
 * List settings for the campaign.
 */
class CreateCampaignsRequestRecipients extends JsonSerializableType
{
    /**
     * @var string $listId The unique list id.
     */
    #[JsonProperty('list_id')]
    public string $listId;

    /**
     * @var ?CreateCampaignsRequestRecipientsSegmentOpts $segmentOpts An object representing all segmentation options. This object should contain a `saved_segment_id` to use an existing segment, or you can create a new segment by including both `match` and `conditions` options.
     */
    #[JsonProperty('segment_opts')]
    public ?CreateCampaignsRequestRecipientsSegmentOpts $segmentOpts;

    /**
     * @var ?CreateCampaignsRequestRecipientsSegments $segments The target and excluded segments for the new campaign. If `segment_opts` is sent too, as when another campaign's GET recipients are copied, it must describe the target these segments give the campaign, or the request returns an error. Up to 10 segments in each list.
     */
    #[JsonProperty('segments')]
    public ?CreateCampaignsRequestRecipientsSegments $segments;

    /**
     * @param array{
     *   listId: string,
     *   segmentOpts?: ?CreateCampaignsRequestRecipientsSegmentOpts,
     *   segments?: ?CreateCampaignsRequestRecipientsSegments,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->listId = $values['listId'];
        $this->segmentOpts = $values['segmentOpts'] ?? null;
        $this->segments = $values['segments'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

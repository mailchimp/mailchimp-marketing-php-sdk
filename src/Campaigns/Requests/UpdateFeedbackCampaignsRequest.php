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

namespace Mailchimp\Campaigns\Requests;

use Mailchimp\Core\Json\JsonSerializableType;
use Mailchimp\Core\Json\JsonProperty;

class UpdateFeedbackCampaignsRequest extends JsonSerializableType
{
    /**
     * @var ?int $blockId The block id for the editable block that the feedback addresses.
     */
    #[JsonProperty('block_id')]
    public ?int $blockId;

    /**
     * @var ?bool $isComplete The status of feedback.
     */
    #[JsonProperty('is_complete')]
    public ?bool $isComplete;

    /**
     * @var ?string $message The content of the feedback.
     */
    #[JsonProperty('message')]
    public ?string $message;

    /**
     * @param array{
     *   blockId?: ?int,
     *   isComplete?: ?bool,
     *   message?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->blockId = $values['blockId'] ?? null;
        $this->isComplete = $values['isComplete'] ?? null;
        $this->message = $values['message'] ?? null;
    }
}

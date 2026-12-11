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
 * Additional content properties.
 */
class SmsCampaignContentProperties extends JsonSerializableType
{
    /**
     * @var ?string $contentType The content type of the message.
     */
    #[JsonProperty('content_type')]
    public ?string $contentType;

    /**
     * @var ?string $sender The sender identifier for the message.
     */
    #[JsonProperty('sender')]
    public ?string $sender;

    /**
     * @var ?string $optoutMessageLanguage The language of the opt-out message.
     */
    #[JsonProperty('optout_message_language')]
    public ?string $optoutMessageLanguage;

    /**
     * @param array{
     *   contentType?: ?string,
     *   sender?: ?string,
     *   optoutMessageLanguage?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->contentType = $values['contentType'] ?? null;
        $this->sender = $values['sender'] ?? null;
        $this->optoutMessageLanguage = $values['optoutMessageLanguage'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

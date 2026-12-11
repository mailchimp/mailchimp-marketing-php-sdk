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

namespace Mailchimp\Automations\Types;

use Mailchimp\Core\Json\JsonSerializableType;
use Mailchimp\Core\Json\JsonProperty;

/**
 * Settings for the campaign including the email subject, from name, and from email address.
 */
class UpdateEmailAutomationsRequestSettings extends JsonSerializableType
{
    /**
     * @var ?string $fromName The 'from' name for the Automation (not an email address).
     */
    #[JsonProperty('from_name')]
    public ?string $fromName;

    /**
     * @var ?string $previewText The preview text for the campaign.
     */
    #[JsonProperty('preview_text')]
    public ?string $previewText;

    /**
     * @var ?string $replyTo The reply-to email address for the Automation.
     */
    #[JsonProperty('reply_to')]
    public ?string $replyTo;

    /**
     * @var ?string $subjectLine The subject line for the campaign.
     */
    #[JsonProperty('subject_line')]
    public ?string $subjectLine;

    /**
     * @var ?string $title The title of the Automation.
     */
    #[JsonProperty('title')]
    public ?string $title;

    /**
     * @param array{
     *   fromName?: ?string,
     *   previewText?: ?string,
     *   replyTo?: ?string,
     *   subjectLine?: ?string,
     *   title?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->fromName = $values['fromName'] ?? null;
        $this->previewText = $values['previewText'] ?? null;
        $this->replyTo = $values['replyTo'] ?? null;
        $this->subjectLine = $values['subjectLine'] ?? null;
        $this->title = $values['title'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

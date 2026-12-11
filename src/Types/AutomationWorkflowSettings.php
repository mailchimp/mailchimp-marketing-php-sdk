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
 * The settings for the Automation workflow.
 */
class AutomationWorkflowSettings extends JsonSerializableType
{
    /**
     * @var ?bool $authenticate Whether Mailchimp [authenticated](https://mailchimp.com/help/about-email-authentication/) the Automation. Defaults to `true`.
     */
    #[JsonProperty('authenticate')]
    public ?bool $authenticate;

    /**
     * @var ?bool $autoFooter Whether to automatically append Mailchimp's [default footer](https://mailchimp.com/help/about-campaign-footers/) to the Automation.
     */
    #[JsonProperty('auto_footer')]
    public ?bool $autoFooter;

    /**
     * @var ?string $fromName The 'from' name for the Automation (not an email address).
     */
    #[JsonProperty('from_name')]
    public ?string $fromName;

    /**
     * @var ?bool $inlineCss Whether to automatically inline the CSS included with the Automation content.
     */
    #[JsonProperty('inline_css')]
    public ?bool $inlineCss;

    /**
     * @var ?string $replyTo The reply-to email address for the Automation.
     */
    #[JsonProperty('reply_to')]
    public ?string $replyTo;

    /**
     * @var ?string $title The title of the Automation.
     */
    #[JsonProperty('title')]
    public ?string $title;

    /**
     * @var ?string $toName The Automation's custom 'To' name, typically the first name [audience field](https://mailchimp.com/help/getting-started-with-merge-tags/).
     */
    #[JsonProperty('to_name')]
    public ?string $toName;

    /**
     * @var ?bool $useConversation Whether to use Mailchimp Conversation feature to manage replies
     */
    #[JsonProperty('use_conversation')]
    public ?bool $useConversation;

    /**
     * @param array{
     *   authenticate?: ?bool,
     *   autoFooter?: ?bool,
     *   fromName?: ?string,
     *   inlineCss?: ?bool,
     *   replyTo?: ?string,
     *   title?: ?string,
     *   toName?: ?string,
     *   useConversation?: ?bool,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->authenticate = $values['authenticate'] ?? null;
        $this->autoFooter = $values['autoFooter'] ?? null;
        $this->fromName = $values['fromName'] ?? null;
        $this->inlineCss = $values['inlineCss'] ?? null;
        $this->replyTo = $values['replyTo'] ?? null;
        $this->title = $values['title'] ?? null;
        $this->toName = $values['toName'] ?? null;
        $this->useConversation = $values['useConversation'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

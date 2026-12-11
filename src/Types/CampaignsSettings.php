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
 * The settings for your campaign, including subject, from name, reply-to address, and more.
 */
class CampaignsSettings extends JsonSerializableType
{
    /**
     * @var ?bool $authenticate Whether Mailchimp [authenticated](https://mailchimp.com/help/about-email-authentication/) the campaign. Defaults to `true`.
     */
    #[JsonProperty('authenticate')]
    public ?bool $authenticate;

    /**
     * @var ?array<string> $autoFbPost An array of [Facebook](https://mailchimp.com/help/connect-or-disconnect-the-facebook-integration/) page ids to auto-post to.
     */
    #[JsonProperty('auto_fb_post'), ArrayType(['string'])]
    public ?array $autoFbPost;

    /**
     * @var ?bool $autoFooter Automatically append Mailchimp's [default footer](https://mailchimp.com/help/about-campaign-footers/) to the campaign.
     */
    #[JsonProperty('auto_footer')]
    public ?bool $autoFooter;

    /**
     * @var ?bool $autoTweet Automatically tweet a link to the [campaign archive](https://mailchimp.com/help/about-email-campaign-archives-and-pages/) page when the campaign is sent.
     */
    #[JsonProperty('auto_tweet')]
    public ?bool $autoTweet;

    /**
     * @var ?bool $dragAndDrop Whether the campaign uses the drag-and-drop editor.
     */
    #[JsonProperty('drag_and_drop')]
    public ?bool $dragAndDrop;

    /**
     * @var ?bool $fbComments Allows Facebook comments on the campaign (also force-enables the Campaign Archive toolbar). Defaults to `true`.
     */
    #[JsonProperty('fb_comments')]
    public ?bool $fbComments;

    /**
     * @var ?string $folderId If the campaign is listed in a folder, the id for that folder.
     */
    #[JsonProperty('folder_id')]
    public ?string $folderId;

    /**
     * @var ?string $fromName The 'from' name on the campaign (not an email address).
     */
    #[JsonProperty('from_name')]
    public ?string $fromName;

    /**
     * @var ?bool $inlineCss Automatically inline the CSS included with the campaign content.
     */
    #[JsonProperty('inline_css')]
    public ?bool $inlineCss;

    /**
     * @var ?string $previewText The preview text for the campaign.
     */
    #[JsonProperty('preview_text')]
    public ?string $previewText;

    /**
     * @var ?string $replyTo The reply-to email address for the campaign.
     */
    #[JsonProperty('reply_to')]
    public ?string $replyTo;

    /**
     * @var ?string $subjectLine The subject line for the campaign.
     */
    #[JsonProperty('subject_line')]
    public ?string $subjectLine;

    /**
     * @var ?int $templateId The id for the template used in this campaign.
     */
    #[JsonProperty('template_id')]
    public ?int $templateId;

    /**
     * @var ?bool $timewarp Send this campaign using [Timewarp](https://mailchimp.com/help/use-timewarp/).
     */
    #[JsonProperty('timewarp')]
    public ?bool $timewarp;

    /**
     * @var ?string $title The title of the campaign.
     */
    #[JsonProperty('title')]
    public ?string $title;

    /**
     * @var ?string $toName The campaign's custom 'To' name. Typically the first name [audience field](https://mailchimp.com/help/getting-started-with-merge-tags/).
     */
    #[JsonProperty('to_name')]
    public ?string $toName;

    /**
     * @var ?bool $useConversation Use Mailchimp Conversation feature to manage out-of-office replies.
     */
    #[JsonProperty('use_conversation')]
    public ?bool $useConversation;

    /**
     * @param array{
     *   authenticate?: ?bool,
     *   autoFbPost?: ?array<string>,
     *   autoFooter?: ?bool,
     *   autoTweet?: ?bool,
     *   dragAndDrop?: ?bool,
     *   fbComments?: ?bool,
     *   folderId?: ?string,
     *   fromName?: ?string,
     *   inlineCss?: ?bool,
     *   previewText?: ?string,
     *   replyTo?: ?string,
     *   subjectLine?: ?string,
     *   templateId?: ?int,
     *   timewarp?: ?bool,
     *   title?: ?string,
     *   toName?: ?string,
     *   useConversation?: ?bool,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->authenticate = $values['authenticate'] ?? null;
        $this->autoFbPost = $values['autoFbPost'] ?? null;
        $this->autoFooter = $values['autoFooter'] ?? null;
        $this->autoTweet = $values['autoTweet'] ?? null;
        $this->dragAndDrop = $values['dragAndDrop'] ?? null;
        $this->fbComments = $values['fbComments'] ?? null;
        $this->folderId = $values['folderId'] ?? null;
        $this->fromName = $values['fromName'] ?? null;
        $this->inlineCss = $values['inlineCss'] ?? null;
        $this->previewText = $values['previewText'] ?? null;
        $this->replyTo = $values['replyTo'] ?? null;
        $this->subjectLine = $values['subjectLine'] ?? null;
        $this->templateId = $values['templateId'] ?? null;
        $this->timewarp = $values['timewarp'] ?? null;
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

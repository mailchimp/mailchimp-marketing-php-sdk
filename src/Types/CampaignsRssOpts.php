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
use DateTime;
use Mailchimp\Core\Types\Date;

/**
 * [RSS](https://mailchimp.com/help/share-your-blog-posts-with-mailchimp/) options for a campaign.
 */
class CampaignsRssOpts extends JsonSerializableType
{
    /**
     * @var ?bool $constrainRssImg Whether to add CSS to images in the RSS feed to constrain their width in campaigns.
     */
    #[JsonProperty('constrain_rss_img')]
    public ?bool $constrainRssImg;

    /**
     * @var ?string $feedUrl The URL for the RSS feed.
     */
    #[JsonProperty('feed_url')]
    public ?string $feedUrl;

    /**
     * @var ?value-of<CampaignsRssOptsFrequency> $frequency The frequency of the RSS Campaign.
     */
    #[JsonProperty('frequency')]
    public ?string $frequency;

    /**
     * @var ?DateTime $lastSent The date the campaign was last sent.
     */
    #[JsonProperty('last_sent'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $lastSent;

    /**
     * @var ?CampaignsRssOptsSchedule $schedule The schedule for sending the RSS Campaign.
     */
    #[JsonProperty('schedule')]
    public ?CampaignsRssOptsSchedule $schedule;

    /**
     * @param array{
     *   constrainRssImg?: ?bool,
     *   feedUrl?: ?string,
     *   frequency?: ?value-of<CampaignsRssOptsFrequency>,
     *   lastSent?: ?DateTime,
     *   schedule?: ?CampaignsRssOptsSchedule,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->constrainRssImg = $values['constrainRssImg'] ?? null;
        $this->feedUrl = $values['feedUrl'] ?? null;
        $this->frequency = $values['frequency'] ?? null;
        $this->lastSent = $values['lastSent'] ?? null;
        $this->schedule = $values['schedule'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

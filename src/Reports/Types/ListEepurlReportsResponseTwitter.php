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

namespace Mailchimp\Reports\Types;

use Mailchimp\Core\Json\JsonSerializableType;
use Mailchimp\Core\Json\JsonProperty;
use Mailchimp\Core\Types\ArrayType;

/**
 * A summary of Twitter activity for a campaign.
 */
class ListEepurlReportsResponseTwitter extends JsonSerializableType
{
    /**
     * @var ?string $firstTweet The day and time of the first recorded tweet with a link to the campaign.
     */
    #[JsonProperty('first_tweet')]
    public ?string $firstTweet;

    /**
     * @var ?string $lastTweet The day and time of the last recorded tweet with a link to the campaign.
     */
    #[JsonProperty('last_tweet')]
    public ?string $lastTweet;

    /**
     * @var ?int $retweets The number of retweets that include a link to the campaign.
     */
    #[JsonProperty('retweets')]
    public ?int $retweets;

    /**
     * @var ?array<ListEepurlReportsResponseTwitterStatusesItem> $statuses A summary of tweets that include a link to the campaign.
     */
    #[JsonProperty('statuses'), ArrayType([ListEepurlReportsResponseTwitterStatusesItem::class])]
    public ?array $statuses;

    /**
     * @var ?int $tweets The number of tweets including a link to the campaign.
     */
    #[JsonProperty('tweets')]
    public ?int $tweets;

    /**
     * @param array{
     *   firstTweet?: ?string,
     *   lastTweet?: ?string,
     *   retweets?: ?int,
     *   statuses?: ?array<ListEepurlReportsResponseTwitterStatusesItem>,
     *   tweets?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->firstTweet = $values['firstTweet'] ?? null;
        $this->lastTweet = $values['lastTweet'] ?? null;
        $this->retweets = $values['retweets'] ?? null;
        $this->statuses = $values['statuses'] ?? null;
        $this->tweets = $values['tweets'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

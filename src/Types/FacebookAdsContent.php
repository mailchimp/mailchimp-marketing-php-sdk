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

class FacebookAdsContent extends JsonSerializableType
{
    /**
     * @var ?array<FacebookAdsContentAttachmentsItem> $attachments
     */
    #[JsonProperty('attachments'), ArrayType([FacebookAdsContentAttachmentsItem::class])]
    public ?array $attachments;

    /**
     * @var ?string $callToAction
     */
    #[JsonProperty('call_to_action')]
    public ?string $callToAction;

    /**
     * @var ?string $description
     */
    #[JsonProperty('description')]
    public ?string $description;

    /**
     * @var ?string $imageUrl
     */
    #[JsonProperty('image_url')]
    public ?string $imageUrl;

    /**
     * @var ?string $linkUrl
     */
    #[JsonProperty('link_url')]
    public ?string $linkUrl;

    /**
     * @var ?string $message
     */
    #[JsonProperty('message')]
    public ?string $message;

    /**
     * @var ?string $title
     */
    #[JsonProperty('title')]
    public ?string $title;

    /**
     * @param array{
     *   attachments?: ?array<FacebookAdsContentAttachmentsItem>,
     *   callToAction?: ?string,
     *   description?: ?string,
     *   imageUrl?: ?string,
     *   linkUrl?: ?string,
     *   message?: ?string,
     *   title?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->attachments = $values['attachments'] ?? null;
        $this->callToAction = $values['callToAction'] ?? null;
        $this->description = $values['description'] ?? null;
        $this->imageUrl = $values['imageUrl'] ?? null;
        $this->linkUrl = $values['linkUrl'] ?? null;
        $this->message = $values['message'] ?? null;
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

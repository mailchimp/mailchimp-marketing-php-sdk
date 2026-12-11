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

namespace Mailchimp\SmsCampaigns\Requests;

use Mailchimp\Core\Json\JsonSerializableType;
use Mailchimp\Core\Json\JsonProperty;
use Mailchimp\SmsCampaigns\Types\UpsertContentSmsCampaignsRequestMediaItem;
use Mailchimp\Core\Types\ArrayType;

class UpsertContentSmsCampaignsRequest extends JsonSerializableType
{
    /**
     * @var string $messageBody The SMS message body.
     */
    #[JsonProperty('message_body')]
    public string $messageBody;

    /**
     * @var ?array<UpsertContentSmsCampaignsRequestMediaItem> $media Attached images or files. Limited to one item. Omitting this field or sending an empty array removes any existing media; to keep the current media while updating other fields, re-send the media array.
     */
    #[JsonProperty('media'), ArrayType([UpsertContentSmsCampaignsRequestMediaItem::class])]
    public ?array $media;

    /**
     * @param array{
     *   messageBody: string,
     *   media?: ?array<UpsertContentSmsCampaignsRequestMediaItem>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->messageBody = $values['messageBody'];
        $this->media = $values['media'] ?? null;
    }
}

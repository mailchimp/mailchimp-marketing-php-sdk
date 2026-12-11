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

class CampaignContentVariateContentsItem extends JsonSerializableType
{
    /**
     * @var ?string $contentLabel Label used to identify the content option.
     */
    #[JsonProperty('content_label')]
    public ?string $contentLabel;

    /**
     * @var ?string $html The raw HTML for the campaign.
     */
    #[JsonProperty('html')]
    public ?string $html;

    /**
     * @var ?string $plainText The plain-text portion of the campaign. If left unspecified, we'll generate this automatically.
     */
    #[JsonProperty('plain_text')]
    public ?string $plainText;

    /**
     * @param array{
     *   contentLabel?: ?string,
     *   html?: ?string,
     *   plainText?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->contentLabel = $values['contentLabel'] ?? null;
        $this->html = $values['html'] ?? null;
        $this->plainText = $values['plainText'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

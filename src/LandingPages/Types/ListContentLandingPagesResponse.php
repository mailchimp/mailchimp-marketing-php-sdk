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

namespace Mailchimp\LandingPages\Types;

use Mailchimp\Core\Json\JsonSerializableType;
use Mailchimp\Core\Json\JsonProperty;
use Mailchimp\Core\Types\ArrayType;

/**
 * The HTML content for a landing page.
 */
class ListContentLandingPagesResponse extends JsonSerializableType
{
    /**
     * @var ?array<ListContentLandingPagesResponseLinksItem> $links A list of link types and descriptions for the API schema documents.
     */
    #[JsonProperty('_links'), ArrayType([ListContentLandingPagesResponseLinksItem::class])]
    public ?array $links;

    /**
     * @var ?string $html The raw HTML for the landing page.
     */
    #[JsonProperty('html')]
    public ?string $html;

    /**
     * @var ?string $json The JSON Structure for the landing page
     */
    #[JsonProperty('json')]
    public ?string $json;

    /**
     * @param array{
     *   links?: ?array<ListContentLandingPagesResponseLinksItem>,
     *   html?: ?string,
     *   json?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->links = $values['links'] ?? null;
        $this->html = $values['html'] ?? null;
        $this->json = $values['json'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

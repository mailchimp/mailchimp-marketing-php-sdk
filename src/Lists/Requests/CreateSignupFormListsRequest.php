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

namespace Mailchimp\Lists\Requests;

use Mailchimp\Core\Json\JsonSerializableType;
use Mailchimp\Lists\Types\CreateSignupFormListsRequestContentsItem;
use Mailchimp\Core\Json\JsonProperty;
use Mailchimp\Core\Types\ArrayType;
use Mailchimp\Lists\Types\CreateSignupFormListsRequestHeader;
use Mailchimp\Lists\Types\CreateSignupFormListsRequestStylesItem;

class CreateSignupFormListsRequest extends JsonSerializableType
{
    /**
     * @var ?array<CreateSignupFormListsRequestContentsItem> $contents The signup form body content.
     */
    #[JsonProperty('contents'), ArrayType([CreateSignupFormListsRequestContentsItem::class])]
    public ?array $contents;

    /**
     * @var ?CreateSignupFormListsRequestHeader $header Options for customizing your signup form header.
     */
    #[JsonProperty('header')]
    public ?CreateSignupFormListsRequestHeader $header;

    /**
     * @var ?array<CreateSignupFormListsRequestStylesItem> $styles An array of objects, each representing an element style for the signup form.
     */
    #[JsonProperty('styles'), ArrayType([CreateSignupFormListsRequestStylesItem::class])]
    public ?array $styles;

    /**
     * @param array{
     *   contents?: ?array<CreateSignupFormListsRequestContentsItem>,
     *   header?: ?CreateSignupFormListsRequestHeader,
     *   styles?: ?array<CreateSignupFormListsRequestStylesItem>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->contents = $values['contents'] ?? null;
        $this->header = $values['header'] ?? null;
        $this->styles = $values['styles'] ?? null;
    }
}

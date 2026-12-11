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

namespace Mailchimp\Lists\Types;

use Mailchimp\Core\Json\JsonSerializableType;
use Mailchimp\Core\Json\JsonProperty;
use Mailchimp\Core\Types\ArrayType;

/**
 * Collection of Element style for List Signup Forms.
 */
class CreateSignupFormListsRequestStylesItem extends JsonSerializableType
{
    /**
     * @var ?array<CreateSignupFormListsRequestStylesItemOptionsItem> $options A collection of options for a selector.
     */
    #[JsonProperty('options'), ArrayType([CreateSignupFormListsRequestStylesItemOptionsItem::class])]
    public ?array $options;

    /**
     * @var ?value-of<CreateSignupFormListsRequestStylesItemSelector> $selector A string that identifies the element selector.
     */
    #[JsonProperty('selector')]
    public ?string $selector;

    /**
     * @param array{
     *   options?: ?array<CreateSignupFormListsRequestStylesItemOptionsItem>,
     *   selector?: ?value-of<CreateSignupFormListsRequestStylesItemSelector>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->options = $values['options'] ?? null;
        $this->selector = $values['selector'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

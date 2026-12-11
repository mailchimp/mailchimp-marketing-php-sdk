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

/**
 * Collection of Content for List Signup Forms.
 */
class CreateSignupFormListsRequestContentsItem extends JsonSerializableType
{
    /**
     * @var ?value-of<CreateSignupFormListsRequestContentsItemSection> $section The content section name.
     */
    #[JsonProperty('section')]
    public ?string $section;

    /**
     * @var ?string $value The content section text.
     */
    #[JsonProperty('value')]
    public ?string $value;

    /**
     * @param array{
     *   section?: ?value-of<CreateSignupFormListsRequestContentsItemSection>,
     *   value?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->section = $values['section'] ?? null;
        $this->value = $values['value'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

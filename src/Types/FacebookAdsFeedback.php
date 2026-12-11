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

/**
 * Check if this ad is connected to a facebook page
 */
class FacebookAdsFeedback extends JsonSerializableType
{
    /**
     * @var ?string $audience Feedback regarding the audience of this Ad.
     */
    #[JsonProperty('audience')]
    public ?string $audience;

    /**
     * @var ?string $budget Feedback regarding the budget of this Ad.
     */
    #[JsonProperty('budget')]
    public ?string $budget;

    /**
     * @var ?string $compliance Feedback regarding the compliance of this Ad.
     */
    #[JsonProperty('compliance')]
    public ?string $compliance;

    /**
     * @var ?string $content Feedback regarding the content of this Ad.
     */
    #[JsonProperty('content')]
    public ?string $content;

    /**
     * @param array{
     *   audience?: ?string,
     *   budget?: ?string,
     *   compliance?: ?string,
     *   content?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->audience = $values['audience'] ?? null;
        $this->budget = $values['budget'] ?? null;
        $this->compliance = $values['compliance'] ?? null;
        $this->content = $values['content'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

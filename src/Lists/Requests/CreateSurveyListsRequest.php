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
use Mailchimp\Core\Json\JsonProperty;
use Mailchimp\Types\SurveySectionRequest;
use Mailchimp\Core\Types\ArrayType;

class CreateSurveyListsRequest extends JsonSerializableType
{
    /**
     * @var ?string $title The title of the survey.
     */
    #[JsonProperty('title')]
    public ?string $title;

    /**
     * @var ?array<SurveySectionRequest> $sections Initial survey sections.
     */
    #[JsonProperty('sections'), ArrayType([SurveySectionRequest::class])]
    public ?array $sections;

    /**
     * @param array{
     *   title?: ?string,
     *   sections?: ?array<SurveySectionRequest>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->title = $values['title'] ?? null;
        $this->sections = $values['sections'] ?? null;
    }
}

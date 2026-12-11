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

namespace Mailchimp\Reporting\Requests;

use Mailchimp\Core\Json\JsonSerializableType;
use Mailchimp\Reporting\Types\ListSurveyResponsesReportingRequestRespondentFamiliarityIs;

class ListSurveyResponsesReportingRequest extends JsonSerializableType
{
    /**
     * @var ?array<string> $fields A comma-separated list of fields to return. Reference parameters of sub-objects with dot notation.
     */
    public ?array $fields;

    /**
     * @var ?array<string> $excludeFields A comma-separated list of fields to exclude. Reference parameters of sub-objects with dot notation.
     */
    public ?array $excludeFields;

    /**
     * @var ?int $answeredQuestion The ID of the question that was answered.
     */
    public ?int $answeredQuestion;

    /**
     * @var ?string $choseAnswer The ID of the option chosen to filter responses on.
     */
    public ?string $choseAnswer;

    /**
     * @var ?value-of<ListSurveyResponsesReportingRequestRespondentFamiliarityIs> $respondentFamiliarityIs Filter survey responses by familiarity of the respondents.
     */
    public ?string $respondentFamiliarityIs;

    /**
     * @param array{
     *   fields?: ?array<string>,
     *   excludeFields?: ?array<string>,
     *   answeredQuestion?: ?int,
     *   choseAnswer?: ?string,
     *   respondentFamiliarityIs?: ?value-of<ListSurveyResponsesReportingRequestRespondentFamiliarityIs>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->fields = $values['fields'] ?? null;
        $this->excludeFields = $values['excludeFields'] ?? null;
        $this->answeredQuestion = $values['answeredQuestion'] ?? null;
        $this->choseAnswer = $values['choseAnswer'] ?? null;
        $this->respondentFamiliarityIs = $values['respondentFamiliarityIs'] ?? null;
    }
}

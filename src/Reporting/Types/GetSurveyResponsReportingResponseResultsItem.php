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

namespace Mailchimp\Reporting\Types;

use Mailchimp\Core\Json\JsonSerializableType;
use Mailchimp\Core\Json\JsonProperty;

/**
 * A single question and the response to that question.
 */
class GetSurveyResponsReportingResponseResultsItem extends JsonSerializableType
{
    /**
     * @var ?string $answer The answer to this survey question.
     */
    #[JsonProperty('answer')]
    public ?string $answer;

    /**
     * @var ?string $query The survey question.
     */
    #[JsonProperty('query')]
    public ?string $query;

    /**
     * @var ?string $questionId The unique ID for this question.
     */
    #[JsonProperty('question_id')]
    public ?string $questionId;

    /**
     * @var ?value-of<GetSurveyResponsReportingResponseResultsItemQuestionType> $questionType The type of question this is.
     */
    #[JsonProperty('question_type')]
    public ?string $questionType;

    /**
     * @param array{
     *   answer?: ?string,
     *   query?: ?string,
     *   questionId?: ?string,
     *   questionType?: ?value-of<GetSurveyResponsReportingResponseResultsItemQuestionType>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->answer = $values['answer'] ?? null;
        $this->query = $values['query'] ?? null;
        $this->questionId = $values['questionId'] ?? null;
        $this->questionType = $values['questionType'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

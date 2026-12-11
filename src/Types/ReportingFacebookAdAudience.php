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
 * Audience settings
 */
class ReportingFacebookAdAudience extends JsonSerializableType
{
    /**
     * @var ?ReportingFacebookAdAudienceEmailSource $emailSource
     */
    #[JsonProperty('email_source')]
    public ?ReportingFacebookAdAudienceEmailSource $emailSource;

    /**
     * @var ?bool $includeSourceInTarget To include list contacts as part of audience
     */
    #[JsonProperty('include_source_in_target')]
    public ?bool $includeSourceInTarget;

    /**
     * @var ?string $lookalikeCountryCode To find similar audience in given country
     */
    #[JsonProperty('lookalike_country_code')]
    public ?string $lookalikeCountryCode;

    /**
     * @var ?value-of<ReportingFacebookAdAudienceSourceType> $sourceType List or Facebook based audience
     */
    #[JsonProperty('source_type')]
    public ?string $sourceType;

    /**
     * @var ?ReportingFacebookAdAudienceTargetingSpecs $targetingSpecs
     */
    #[JsonProperty('targeting_specs')]
    public ?ReportingFacebookAdAudienceTargetingSpecs $targetingSpecs;

    /**
     * @var ?value-of<ReportingFacebookAdAudienceType> $type Type of the audience
     */
    #[JsonProperty('type')]
    public ?string $type;

    /**
     * @param array{
     *   emailSource?: ?ReportingFacebookAdAudienceEmailSource,
     *   includeSourceInTarget?: ?bool,
     *   lookalikeCountryCode?: ?string,
     *   sourceType?: ?value-of<ReportingFacebookAdAudienceSourceType>,
     *   targetingSpecs?: ?ReportingFacebookAdAudienceTargetingSpecs,
     *   type?: ?value-of<ReportingFacebookAdAudienceType>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->emailSource = $values['emailSource'] ?? null;
        $this->includeSourceInTarget = $values['includeSourceInTarget'] ?? null;
        $this->lookalikeCountryCode = $values['lookalikeCountryCode'] ?? null;
        $this->sourceType = $values['sourceType'] ?? null;
        $this->targetingSpecs = $values['targetingSpecs'] ?? null;
        $this->type = $values['type'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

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
 * Available triggers for Automation workflows.
 */
class AutomationWorkflowEmailTriggerSettings extends JsonSerializableType
{
    /**
     * @var ?AutomationWorkflowEmailTriggerSettingsRuntime $runtime A workflow's runtime settings for an Automation.
     */
    #[JsonProperty('runtime')]
    public ?AutomationWorkflowEmailTriggerSettingsRuntime $runtime;

    /**
     * @var ?int $workflowEmailsCount The number of emails in the Automation workflow.
     */
    #[JsonProperty('workflow_emails_count')]
    public ?int $workflowEmailsCount;

    /**
     * @var ?string $workflowTitle The title of the workflow type.
     */
    #[JsonProperty('workflow_title')]
    public ?string $workflowTitle;

    /**
     * @var value-of<AutomationWorkflowEmailTriggerSettingsWorkflowType> $workflowType The type of Automation workflow.
     */
    #[JsonProperty('workflow_type')]
    public string $workflowType;

    /**
     * @param array{
     *   workflowType: value-of<AutomationWorkflowEmailTriggerSettingsWorkflowType>,
     *   runtime?: ?AutomationWorkflowEmailTriggerSettingsRuntime,
     *   workflowEmailsCount?: ?int,
     *   workflowTitle?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->runtime = $values['runtime'] ?? null;
        $this->workflowEmailsCount = $values['workflowEmailsCount'] ?? null;
        $this->workflowTitle = $values['workflowTitle'] ?? null;
        $this->workflowType = $values['workflowType'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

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
 * Information about the contact.
 */
class ListSurveyQuestionAnswersReportingResponseAnswersItemContact extends JsonSerializableType
{
    /**
     * @var ?string $avatarUrl URL for the contact's avatar or profile image.
     */
    #[JsonProperty('avatar_url')]
    public ?string $avatarUrl;

    /**
     * @var ?bool $consentsToOneToOneMessaging Indicates whether a contact consents to 1:1 messaging.
     */
    #[JsonProperty('consents_to_one_to_one_messaging')]
    public ?bool $consentsToOneToOneMessaging;

    /**
     * @var ?string $contactId The ID of this contact.
     */
    #[JsonProperty('contact_id')]
    public ?string $contactId;

    /**
     * @var ?string $email The contact's email address.
     */
    #[JsonProperty('email')]
    public ?string $email;

    /**
     * @var ?string $emailId The MD5 hash of the lowercase version of the list member's email address.
     */
    #[JsonProperty('email_id')]
    public ?string $emailId;

    /**
     * @var ?string $fullName The contact's full name.
     */
    #[JsonProperty('full_name')]
    public ?string $fullName;

    /**
     * @var ?string $phone The contact's sms phone number.
     */
    #[JsonProperty('phone')]
    public ?string $phone;

    /**
     * @var ?value-of<ListSurveyQuestionAnswersReportingResponseAnswersItemContactStatus> $status The contact's current status.
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @param array{
     *   avatarUrl?: ?string,
     *   consentsToOneToOneMessaging?: ?bool,
     *   contactId?: ?string,
     *   email?: ?string,
     *   emailId?: ?string,
     *   fullName?: ?string,
     *   phone?: ?string,
     *   status?: ?value-of<ListSurveyQuestionAnswersReportingResponseAnswersItemContactStatus>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->avatarUrl = $values['avatarUrl'] ?? null;
        $this->consentsToOneToOneMessaging = $values['consentsToOneToOneMessaging'] ?? null;
        $this->contactId = $values['contactId'] ?? null;
        $this->email = $values['email'] ?? null;
        $this->emailId = $values['emailId'] ?? null;
        $this->fullName = $values['fullName'] ?? null;
        $this->phone = $values['phone'] ?? null;
        $this->status = $values['status'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

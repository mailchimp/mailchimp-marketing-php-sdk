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
use DateTime;
use Mailchimp\Core\Types\Date;

/**
 * The most recent message in the conversation.
 */
class ConversationLastMessage extends JsonSerializableType
{
    /**
     * @var ?string $fromEmail A label representing the email of the sender of this message.
     */
    #[JsonProperty('from_email')]
    public ?string $fromEmail;

    /**
     * @var ?string $fromLabel A label representing the sender of this message.
     */
    #[JsonProperty('from_label')]
    public ?string $fromLabel;

    /**
     * @var ?string $message The plain-text content of the message.
     */
    #[JsonProperty('message')]
    public ?string $message;

    /**
     * @var ?bool $read Whether this message has been marked as read.
     */
    #[JsonProperty('read')]
    public ?bool $read;

    /**
     * @var ?string $subject The subject of this message.
     */
    #[JsonProperty('subject')]
    public ?string $subject;

    /**
     * @var ?DateTime $timestamp The date and time the message was either sent or received in ISO 8601 format.
     */
    #[JsonProperty('timestamp'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $timestamp;

    /**
     * @param array{
     *   fromEmail?: ?string,
     *   fromLabel?: ?string,
     *   message?: ?string,
     *   read?: ?bool,
     *   subject?: ?string,
     *   timestamp?: ?DateTime,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->fromEmail = $values['fromEmail'] ?? null;
        $this->fromLabel = $values['fromLabel'] ?? null;
        $this->message = $values['message'] ?? null;
        $this->read = $values['read'] ?? null;
        $this->subject = $values['subject'] ?? null;
        $this->timestamp = $values['timestamp'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

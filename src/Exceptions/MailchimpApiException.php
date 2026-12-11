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

namespace Mailchimp\Exceptions;

use Throwable;

/**
 * This exception type will be thrown for any non-2XX API responses.
 */
class MailchimpApiException extends MailchimpException
{
    /**
     * @var mixed $body
     */
    private mixed $body;

    /**
     * @param string $message
     * @param int $statusCode
     * @param mixed $body
     * @param ?Throwable $previous
     */
    public function __construct(
        string $message,
        int $statusCode,
        mixed $body,
        ?Throwable $previous = null,
    ) {
        $this->body = $body;
        parent::__construct($message, $statusCode, $previous);
    }

    /**
     * Returns the body of the response that triggered the exception.
     *
     * @return mixed
     */
    public function getBody(): mixed
    {
        return $this->body;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        if (empty($this->body)) {
            return $this->message . '; Status Code: ' . $this->getCode() . "\n";
        }
        return $this->message . '; Status Code: ' . $this->getCode() . '; Body: ' . print_r($this->body, true) . "\n";
    }
}

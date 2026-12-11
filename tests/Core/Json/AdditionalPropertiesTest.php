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

namespace Mailchimp\Tests\Core\Json;

use PHPUnit\Framework\TestCase;
use Mailchimp\Core\Json\JsonEncoder;
use Mailchimp\Core\Json\JsonProperty;
use Mailchimp\Core\Json\JsonSerializableType;

class Person extends JsonSerializableType
{
    /**
     * @var string $name
     */
    #[JsonProperty('name')]
    private string $name;

    /**
     * @var string|null $email
     */
    #[JsonProperty('email')]
    private ?string $email;

    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @return string|null
     */
    public function getEmail(): ?string
    {
        return $this->email;
    }

    /**
     * @param array{
     *   name: string,
     *   email?: string|null,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->name = $values['name'];
        $this->email = $values['email'] ?? null;
    }
}

class AdditionalPropertiesTest extends TestCase
{
    public function testExtraProperties(): void
    {
        $expectedJson = JsonEncoder::encode(
            [
                'name' => 'john.doe',
                'email' => 'john.doe@example.com',
                'age' => 42
            ],
        );

        $person = Person::fromJson($expectedJson);
        $this->assertEquals('john.doe', $person->getName());
        $this->assertEquals('john.doe@example.com', $person->getEmail());
        $this->assertEquals(
            [
            'age' => 42
        ],
            $person->getAdditionalProperties(),
        );
    }
}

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

trait IntegerPropertyTrait
{
    /**
     * @var int $integerProperty
     */
    #[JsonProperty('integer_property')]
    public int $integerProperty;
}

class TypeWithTrait extends JsonSerializableType
{
    use IntegerPropertyTrait;

    /**
     * @var string $stringProperty
     */
    #[JsonProperty('string_property')]
    public string $stringProperty;

    /**
     * @param array{
     *   integerProperty: int,
     *   stringProperty: string,
     * } $values
     */
    public function __construct(array $values)
    {
        $this->integerProperty = $values['integerProperty'];
        $this->stringProperty = $values['stringProperty'];
    }
}

class TraitTest extends TestCase
{
    public function testTraitPropertyAndString(): void
    {
        $expectedJson = JsonEncoder::encode(
            [
                'integer_property' => 42,
                'string_property' => 'Hello, World!',
            ],
        );

        $object = TypeWithTrait::fromJson($expectedJson);
        $this->assertEquals(42, $object->integerProperty, 'integer_property should be 42.');
        $this->assertEquals('Hello, World!', $object->stringProperty, 'string_property should be "Hello, World!".');

        $actualJson = $object->toJson();
        $this->assertJsonStringEqualsJsonString($expectedJson, $actualJson, 'Serialized JSON does not match original JSON for ScalarTypesTestWithTrait.');
    }
}

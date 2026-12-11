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
use Mailchimp\Core\Types\Union;

class UnionProperty extends JsonSerializableType
{
    #[Union(new Union('string', 'integer'), 'null', ['integer' => 'integer'], UnionProperty::class)]
    #[JsonProperty('complexUnion')]
    public mixed $complexUnion;

    /**
     * @param array{
     *   complexUnion: string|int|null|array<int, int>|UnionProperty
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->complexUnion = $values['complexUnion'];
    }
}

class UnionPropertyTest extends TestCase
{
    public function testWithMapOfIntToInt(): void
    {
        $expectedJson = JsonEncoder::encode(
            [
                'complexUnion' => [1 => 100, 2 => 200]
            ],
        );

        $object = UnionProperty::fromJson($expectedJson);
        $this->assertIsArray($object->complexUnion, 'complexUnion should be an array.');
        $this->assertEquals([1 => 100, 2 => 200], $object->complexUnion, 'complexUnion should match the original map of int => int.');

        $actualJson = $object->toJson();
        $this->assertJsonStringEqualsJsonString($expectedJson, $actualJson, 'Serialized JSON does not match the original JSON.');
    }

    public function testWithNestedUnionPropertyType(): void
    {
        $expectedJson = JsonEncoder::encode(
            [
                'complexUnion' => new UnionProperty(
                    [
                        'complexUnion' => 'Nested String'
                    ]
                )
                    ],
        );

        $object = UnionProperty::fromJson($expectedJson);
        $this->assertInstanceOf(UnionProperty::class, $object->complexUnion, 'complexUnion should be an instance of UnionPropertyType.');
        $this->assertEquals('Nested String', $object->complexUnion->complexUnion, 'Nested complexUnion should match the original value.');

        $actualJson = $object->toJson();
        $this->assertJsonStringEqualsJsonString($expectedJson, $actualJson, 'Serialized JSON does not match the original JSON.');
    }

    public function testWithNull(): void
    {
        $expectedJson = '{}';

        $object = UnionProperty::fromJson($expectedJson);
        $this->assertNull($object->complexUnion, 'complexUnion should be null.');

        $actualJson = $object->toJson();
        $this->assertJsonStringEqualsJsonString($expectedJson, $actualJson, 'Serialized JSON does not match the original JSON.');
    }

    public function testWithInteger(): void
    {
        $expectedJson = JsonEncoder::encode(
            [
                'complexUnion' => 42
            ],
        );

        $object = UnionProperty::fromJson($expectedJson);
        $this->assertIsInt($object->complexUnion, 'complexUnion should be an integer.');
        $this->assertEquals(42, $object->complexUnion, 'complexUnion should match the original integer.');

        $actualJson = $object->toJson();
        $this->assertJsonStringEqualsJsonString($expectedJson, $actualJson, 'Serialized JSON does not match the original JSON.');
    }

    public function testWithString(): void
    {
        $expectedJson = JsonEncoder::encode(
            [
                'complexUnion' => 'Some String'
            ],
        );

        $object = UnionProperty::fromJson($expectedJson);
        $this->assertIsString($object->complexUnion, 'complexUnion should be a string.');
        $this->assertEquals('Some String', $object->complexUnion, 'complexUnion should match the original string.');

        $actualJson = $object->toJson();
        $this->assertJsonStringEqualsJsonString($expectedJson, $actualJson, 'Serialized JSON does not match the original JSON.');
    }
}

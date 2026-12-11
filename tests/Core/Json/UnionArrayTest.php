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

use DateTime;
use PHPUnit\Framework\TestCase;
use Mailchimp\Core\Json\JsonEncoder;
use Mailchimp\Core\Json\JsonProperty;
use Mailchimp\Core\Json\JsonSerializableType;
use Mailchimp\Core\Types\ArrayType;
use Mailchimp\Core\Types\Union;

class UnionArray extends JsonSerializableType
{
    /**
     * @var array<int, datetime|string|null> $mixedDates
     */
    #[ArrayType(['integer' => new Union('datetime', 'string', 'null')])]
    #[JsonProperty('mixed_dates')]
    public array $mixedDates;

    /**
     * @param array{
     *   mixedDates: array<int, datetime|string|null>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->mixedDates = $values['mixedDates'];
    }
}

class UnionArrayTest extends TestCase
{
    public function testUnionArray(): void
    {
        $expectedJson = JsonEncoder::encode(
            [
                'mixed_dates' => [
                    1 => '2023-01-01T12:00:00Z',
                    2 => null,
                    3 => 'Some String'
                ]
            ],
        );

        $object = UnionArray::fromJson($expectedJson);
        $this->assertInstanceOf(DateTime::class, $object->mixedDates[1], 'mixed_dates[1] should be a DateTime instance.');
        $this->assertEquals('2023-01-01 12:00:00', $object->mixedDates[1]->format('Y-m-d H:i:s'), 'mixed_dates[1] should have the correct datetime.');
        $this->assertNull($object->mixedDates[2], 'mixed_dates[2] should be null.');
        $this->assertEquals('Some String', $object->mixedDates[3], 'mixed_dates[3] should be "Some String".');

        $actualJson = $object->toJson();
        $this->assertJsonStringEqualsJsonString($expectedJson, $actualJson, 'Serialized JSON does not match original JSON for mixed_dates.');
    }
}

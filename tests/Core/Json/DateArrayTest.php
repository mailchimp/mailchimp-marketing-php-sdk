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

class DateArray extends JsonSerializableType
{
    /**
     * @var string[] $dates
     */
    #[ArrayType(['date'])]
    #[JsonProperty('dates')]
    public array $dates;

    /**
     * @param array{
     *   dates: string[],
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->dates = $values['dates'];
    }
}

class DateArrayTest extends TestCase
{
    public function testDateTimeInArrays(): void
    {
        $expectedJson = JsonEncoder::encode(
            [
                'dates' => ['2023-01-01', '2023-02-01', '2023-03-01']
            ],
        );

        $object = DateArray::fromJson($expectedJson);
        $this->assertInstanceOf(DateTime::class, $object->dates[0], 'dates[0] should be a DateTime instance.');
        $this->assertEquals('2023-01-01', $object->dates[0]->format('Y-m-d'), 'dates[0] should have the correct date.');
        $this->assertInstanceOf(DateTime::class, $object->dates[1], 'dates[1] should be a DateTime instance.');
        $this->assertEquals('2023-02-01', $object->dates[1]->format('Y-m-d'), 'dates[1] should have the correct date.');
        $this->assertInstanceOf(DateTime::class, $object->dates[2], 'dates[2] should be a DateTime instance.');
        $this->assertEquals('2023-03-01', $object->dates[2]->format('Y-m-d'), 'dates[2] should have the correct date.');

        $actualJson = $object->toJson();
        $this->assertJsonStringEqualsJsonString($expectedJson, $actualJson, 'Serialized JSON does not match original JSON for dates array.');
    }
}

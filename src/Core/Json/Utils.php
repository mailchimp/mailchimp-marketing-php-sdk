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

namespace Mailchimp\Core\Json;

use DateTime;
use Exception;
use JsonException;

class Utils
{
    /**
     * Determines if the given type represents a map.
     *
     * @param array<mixed> $type The type definition from the annotation.
     * @return bool True if the type is a map, false if it's a list.
     */
    public static function isMapType(array $type): bool
    {
        return count($type) === 1 && !array_is_list($type);
    }

    /**
     * Casts the key to the appropriate type based on the key type.
     *
     * @param mixed $key The key to be cast.
     * @param string $keyType The type to cast the key to ('string', 'integer', 'float').
     * @return int|string The casted key.
     * @throws JsonException
     */
    public static function castKey(mixed $key, string $keyType): int|string
    {
        if (!is_scalar($key)) {
            throw new JsonException("Key must be a scalar type.");
        }
        return match ($keyType) {
            'integer' => (int)$key,
            // PHP arrays don't support float keys; truncate to int
            'float' => (int)$key,
            'string' => (string)$key,
            default => is_int($key) ? $key : (string)$key,
        };
    }

    /**
     * Returns a human-readable representation of the input's type.
     *
     * @param mixed $input The input value to determine the type of.
     * @return string A readable description of the input type.
     */
    public static function getReadableType(mixed $input): string
    {
        if (is_object($input)) {
            return get_class($input);
        } elseif (is_array($input)) {
            return 'array(' . count($input) . ' items)';
        } elseif (is_null($input)) {
            return 'null';
        } else {
            return gettype($input);
        }
    }
}

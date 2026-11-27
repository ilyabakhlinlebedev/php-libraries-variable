<?php

/*
 * Copyright © 2026 Ilya Bakhlin Lebedev
 *
 * This file is part of ilyabakhlinlebedev/variable.
 *
 * ilyabakhlinlebedev/variable is free software: you can redistribute it and/or
 * modify it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or (at your
 * option) any later version.
 *
 * ilyabakhlinlebedev/variable is distributed in the hope that it will be
 * useful, but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the GNU General
 * Public License for more details.
 *
 * You should have received a copy of the GNU General Public License along with
 * ilyabakhlinlebedev/variable. If not, see <https://www.gnu.org/licenses/>.
 */

namespace IlyaBakhlinLebedev\Variable\Tests\Classes;

use IlyaBakhlinLebedev\Variable\Classes\Variable;
use IlyaBakhlinLebedev\Variable\Tests\Interfaces\VariableTest as VariableTestInterface;
use IlyaBakhlinLebedev\Variable\Tests\TestCase;

class VariableTest extends TestCase implements VariableTestInterface
{
    /**
     * @return array
     */
    public function provideMethodGetValue()
    {
        return [
            [
                "value" => false,
            ],
        ];
    }

    /**
     * @dataProvider provideMethodGetValue
     *
     * @param mixed $value
     *
     * @return void
     */
    public function testMethodGetValue($value)
    {
        $variable = new Variable($value);

        $this->assertSame($value, $variable->getValue());
    }

    /**
     * @return void
     */
    public function testMethodGetValueDefault()
    {
        $variable = new Variable();

        $this->assertSame(null, $variable->getValue());
    }
}

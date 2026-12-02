<?php

declare(strict_types=1);

namespace Tests\Rendering;

use App\Rendering\NameParts;
use PHPUnit\Framework\TestCase;

final class NamePartsTest extends TestCase
{
    /**
     * @dataProvider names
     */
    public function testSplit(string $name, string $first, string $last): void
    {
        $this->assertSame([$first, $last], NameParts::split($name));
    }

    public function names(): array
    {
        return [
            ['Avery Johnson', 'Avery', 'Johnson'],
            ['Mary Kate Smith', 'Mary Kate', 'Smith'],
            ['Mackenzie Rodriguez-Villanueva', 'Mackenzie', 'Rodriguez-Villanueva'],
            ['Juan de la Cruz', 'Juan', 'de la Cruz'],
            ['Pieter Van Dyke', 'Pieter', 'Van Dyke'],
            ['John Smith Jr.', 'John', 'Smith Jr.'],
            ['Robert Jones III', 'Robert', 'Jones III'],
            ['John Smith, Jr.', 'John', 'Smith, Jr.'],
            // A particle-looking first word stays the first name.
            ['De Andre Lee', 'De Andre', 'Lee'],
            ['Van Jr.', 'Van', 'Jr.'],
            ['  Sam   Lee ', 'Sam', 'Lee'],
            ['Pelé', '', 'Pelé'],
            ['', '', ''],
        ];
    }
}

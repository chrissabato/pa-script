<?php

declare(strict_types=1);

namespace Tests\Rendering;

use App\Rendering\SpotSheetLayout;
use PHPUnit\Framework\TestCase;

final class SpotSheetLayoutTest extends TestCase
{
    public function testEveryPlayerGetsACell(): void
    {
        foreach ([1, 5, 12, 18, 25, 32, 40, 55, 70] as $players) {
            $layout = SpotSheetLayout::forPlayers($players);
            $this->assertGreaterThanOrEqual($players, $layout['columns'] * $layout['rows'], "$players players");
        }
    }

    public function testCellsFitThePage(): void
    {
        foreach ([1, 12, 25, 40, 70] as $players) {
            $layout = SpotSheetLayout::forPlayers($players);
            $this->assertLessThanOrEqual(SpotSheetLayout::GRID_HEIGHT + 0.1, $layout['rows'] * $layout['cellHeight']);
            $this->assertLessThanOrEqual(SpotSheetLayout::PAGE_WIDTH + 0.1, $layout['columns'] * $layout['cellWidth']);
        }
    }

    public function testTypicalRosterSizes(): void
    {
        // Basketball-sized roster: two or three wide columns.
        $this->assertLessThanOrEqual(3, SpotSheetLayout::forPlayers(15)['columns']);
        // Soccer-sized roster: four columns of seven.
        $this->assertSame(4, SpotSheetLayout::forPlayers(28)['columns']);
        // Bigger rosters add columns rather than shrinking rows forever.
        $this->assertGreaterThan(SpotSheetLayout::forPlayers(28)['columns'], SpotSheetLayout::forPlayers(70)['columns']);
    }

    public function testNoPlayersStillLaysOut(): void
    {
        $this->assertSame(2, SpotSheetLayout::forPlayers(0)['columns']);
    }
}

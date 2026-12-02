<?php

declare(strict_types=1);

namespace App\Rendering;

/**
 * Sizes the spot sheet's grid: how many columns of players fill one
 * landscape page with the biggest cells, and the cell size in points that
 * the sheet's font sizes scale from.
 *
 * A cell holds a jersey number beside a name, so it reads best about three
 * times as wide as it is tall; a cell's usable size is the smaller of its
 * height and a third of its width.
 */
final class SpotSheetLayout
{
    /** Letter landscape less 0.35in margins, in points. */
    public const PAGE_WIDTH = 741.6;

    /** Page height less margins and the team header line, in points. */
    public const GRID_HEIGHT = 500.0;

    /** Cells read best this many times wider than tall. */
    private const ASPECT = 3.0;

    private const MIN_COLUMNS = 2;
    private const MAX_COLUMNS = 8;

    /** Tallest cell, so a short roster doesn't print one name per half page. */
    private const MAX_CELL_HEIGHT = 110.0;

    /**
     * @return array{columns: int, rows: int, cellWidth: float, cellHeight: float}
     */
    public static function forPlayers(int $players): array
    {
        $players = max(1, $players);
        $best = null;
        for ($columns = self::MIN_COLUMNS; $columns <= self::MAX_COLUMNS; $columns++) {
            $rows = (int) ceil($players / $columns);
            $width = self::PAGE_WIDTH / $columns;
            $height = min(self::GRID_HEIGHT / $rows, self::MAX_CELL_HEIGHT);
            $score = min($height, $width / self::ASPECT);
            // Strictly better only: ties keep fewer, wider columns.
            if ($best === null || $score > $best['score'] + 0.001) {
                $best = [
                    'columns' => $columns,
                    'rows' => $rows,
                    'cellWidth' => floor($width * 10) / 10,
                    'cellHeight' => floor($height * 10) / 10,
                    'score' => $score,
                ];
            }
        }
        unset($best['score']);

        return $best;
    }
}

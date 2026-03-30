<?php

namespace App\Views\Genres;

use App\Views\Layout\LayoutView;

class GenresView
{
    public function __construct(private array $genres) { }

    public function render(): string
    {
        $rows = array_map(fn($c) => $this->renderRow($c), $this->genres['genres']);
        $rowsHtml = implode("", $rows);

        $content = <<<HTML
        <h1>Műfajok</h1>

        <a href="/genres/create" class="btn btn-primary">Új műfaj</a>
        <br><br>

        <table class="table">
            {$this->renderTableHead()}
            <tbody>
                {$rowsHtml}
            </tbody>
        </table>
        HTML;

        return (new LayoutView($content, "Műfajok"))->render();
    }

    private function renderTableHead(): string
    {
        return <<<HTML
        <thead>
            <tr>
                <th>#</th>
                <th>Műfaj</th>
                <th class="text-right">Műveletek</th>
            </tr>
        </thead>
        HTML;
    }

    private function renderRow(array $c): string
    {
        $id = $c["id"];
        $genre = $c["name"];

        return <<<HTML
        <tr>
            <td>{$id}</td>
            <td>{$genre}</td>
            <td class="text-right">
                <a href="/genres/edit/{$id}" class="btn btn-sm btn-warning">Szerkesztés</a>
                <a href="/genres/delete/{$id}" class="btn btn-sm btn-danger" onclick="return confirm('Biztos törlöd?')">Törlés</a>
            </td>
        </tr>
        HTML;
    }
}
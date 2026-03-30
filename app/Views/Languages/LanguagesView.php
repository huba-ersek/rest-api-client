<?php

namespace App\Views\Languages;

use App\Views\Layout\LayoutView;

class LanguagesView
{
    public function __construct(private array $languages) { }

    public function render(): string
    {
        $rows = array_map(fn($c) => $this->renderRow($c), $this->languages['languages']);
        $rowsHtml = implode("", $rows);

        $content = <<<HTML
        <h1>Nyelvek</h1>

        <a href="/languages/create" class="btn btn-primary">Új nyelv</a>
        <br><br>

        <table class="table">
            {$this->renderTableHead()}
            <tbody>
                {$rowsHtml}
            </tbody>
        </table>
        HTML;

        return (new LayoutView($content, "Nyelvek"))->render();
    }

    private function renderTableHead(): string
    {
        return <<<HTML
        <thead>
            <tr>
                <th>#</th>
                <th>Nyelv</th>
                <th class="text-right">Műveletek</th>
            </tr>
        </thead>
        HTML;
    }

    private function renderRow(array $c): string
    {
        $id = $c["id"];
        $lang = $c["language"];

        return <<<HTML
        <tr>
            <td>{$id}</td>
            <td>{$lang}</td>
            <td class="text-right">
                <a href="/languages/edit/{$id}" class="btn btn-sm btn-warning">Szerkesztés</a>
                <a href="/languages/delete/{$id}" class="btn btn-sm btn-danger" onclick="return confirm('Biztos törlöd?')">Törlés</a>
            </td>
        </tr>
        HTML;
    }
}
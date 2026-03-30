<?php

namespace App\Views\Studios;

use App\Views\Layout\LayoutView;

class StudiosView
{
    public function __construct(private array $studios) { }

    public function render(): string
    {
        $rows = array_map(fn($c) => $this->renderRow($c), $this->studios['studios']);
        $rowsHtml = implode("", $rows);

        $content = <<<HTML
        <h1>Stúdiók</h1>

        <a href="/studios/create" class="btn btn-primary">Új stúdió</a>
        <br><br>

        <table class="table">
            {$this->renderTableHead()}
            <tbody>
                {$rowsHtml}
            </tbody>
        </table>
        HTML;

        return (new LayoutView($content, "Stúdiók"))->render();
    }

    private function renderTableHead(): string
    {
        return <<<HTML
        <thead>
            <tr>
                <th>#</th>
                <th>Stúdió</th>
                <th class="text-right">Műveletek</th>
            </tr>
        </thead>
        HTML;
    }

    private function renderRow(array $c): string
    {
        $id = $c["id"];
        $studio = $c["studio"];

        return <<<HTML
        <tr>
            <td>{$id}</td>
            <td>{$studio}</td>
            <td class="text-right">
                <a href="/studios/edit/{$id}" class="btn btn-sm btn-warning">Szerkesztés</a>
                <a href="/studios/delete/{$id}" class="btn btn-sm btn-danger" onclick="return confirm('Biztos törlöd?')">Törlés</a>
            </td>
        </tr>
        HTML;
    }
}
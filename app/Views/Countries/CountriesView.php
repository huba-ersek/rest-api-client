<?php

namespace App\Views\Countries;

use App\Views\Layout\LayoutView;

class CountriesView
{
    public function __construct(private array $countries) { }

    public function render(): string
    {
        $rows = array_map(fn($c) => $this->renderRow($c), $this->countries['countries']);
        $rowsHtml = implode("", $rows);

        $content = <<<HTML
        <h1>Országok</h1>

        <a href="/countries/create" class="btn btn-primary">Új ország</a>
        <br><br>

        <table class="table">
            {$this->renderTableHead()}
            <tbody>
                {$rowsHtml}
            </tbody>
        </table>
        HTML;

        return (new LayoutView($content, "Országok"))->render();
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
        $country = $c["country"];

        return <<<HTML
        <tr>
            <td>{$id}</td>
            <td>{$country}</td>
            <td class="text-right">
                <a href="/countries/edit/{$id}" class="btn btn-sm btn-warning">Szerkesztés</a>
                <a href="/countries/delete/{$id}" class="btn btn-sm btn-danger" onclick="return confirm('Biztos törlöd?')">Törlés</a>
            </td>
        </tr>
        HTML;
    }
}
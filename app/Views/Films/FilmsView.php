<?php

namespace App\Views\Films;

use App\Views\Layout\LayoutView;

// IndexView
class FilmsView
{
    public function __construct(private array $films) {}

    public function render(): string
    {
        $rows = array_map(fn($c) => $this->renderRow($c), $this->films['films']);
        $rowsHtml = implode("", $rows);

        $content = <<<HTML
        <h1>Filmek</h1>

        <!--{$this->renderSearchBar()}-->

        <a href="/films/create" class="btn btn-primary">Új film</a>
        <br><br>

        <table class="table">
            {$this->renderTableHead()}
            <tbody>
                {$rowsHtml}
            </tbody>
        </table>
        HTML;

        return (new LayoutView($content, "Filmek"))->render();
    }

    private function renderTableHead(): string
    {
        return <<<HTML
        <thead>
            <tr>
                <th>#</th>
                <th>Cím</th>
                <th>Kiadás éve</th>
                <th>Hossz</th>
                <th>Leírás</th>
                <th>Nyelv</th>
                <th>Ország</th>
                <th>Műfaj</th>
                <th>Stúdió</th>
                <th class="text-right">Műveletek</th>
            </tr>
        </thead>
        HTML;
    }

    private function renderRow(array $c): string
    {
        $id = $c["id"];
        $title = htmlspecialchars($c["title"]);
        $releaseYear = $c["release_year"];
        $duration = $c["duration_minutes"];
        $description = $c["description"];
        $language = $c["language"];
        $country = $c["country"];
        $genre = $c["genre"];
        $studio = $c["studio"];

        return <<<HTML
        <tr>
            <td>{$id}</td>
            <td>{$title}</td>
            <td>{$releaseYear}</td>
            <td>{$duration}</td>
            <td>{$description}</td>
            <td>{$language}</td>
            <td>{$country}</td>
            <td>{$genre}</td>
            <td>{$studio}</td>
            <td class="text-right">
                <a href="/films/edit/{$id}" class="btn btn-sm btn-warning">Szerkesztés</a>
                <a href="/films/delete/{$id}" class="btn btn-sm btn-danger" onclick="return confirm('Biztos törlöd?')">Törlés</a>
            </td>
        </tr>
        HTML;
    }

    private function renderSearchBar(): string
    {
        return <<<HTML
        <form method="get" action="/films" class="search-bar">
            <input type="search" name="needle" placeholder="Keresés..." class="search-input">
            <button type="submit" class="btn btn-secondary">Keres</button>
        </form>
        <br>
        HTML;
    }
}
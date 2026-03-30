<?php

namespace App\Views\Genres;

use App\Views\Layout\LayoutView;

class GenreFormView
{
    public function __construct(private ?array $genre = null) { }

    public function render(): string
    {
        $title = "Új műfaj létrehozása";
        $action = "/genres/create";
        $genre = "";
        if ($this->genre)
        {
            $id = $this->genre["id"];
            $genre = $this->genre["name"];
            $title = "Műfaj módosítása";
            $action = "/genres/edit/$id";
        }

        $content = <<<HTML
        <h1>$title</h1>

        <form method="post" action="{$action}" class="form">

            <label for="genre">Műfaj</label>    
            <input type="text" id="genre" name="genre" value="{$genre}" required>

            <br><br>
            <button type="submit" class="btn btn-primary">Mentés</button>
            <a href="/genres" class="btn btn-secondary">Mégse</a>

        </form>
        HTML;

        return (new LayoutView($content, $title))->render();
    }
}
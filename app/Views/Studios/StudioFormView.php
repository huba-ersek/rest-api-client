<?php

namespace App\Views\Studios;

use App\Views\Layout\LayoutView;

class StudioFormView
{
    public function __construct(private ?array $studio = null) { }

    public function render(): string
    {
        $title = "Új stúdió létrehozása";
        $action = "/studios/create";
        $studio = "";
        if ($this->studio)
        {
            $id = $this->studio["id"];
            $studio = $this->studio["studio"];
            $title = "Stúdió módosítása";
            $action = "/studios/edit/$id";
        }

        $content = <<<HTML
        <h1>$title</h1>

        <form method="post" action="{$action}" class="form">

            <label for="studio">Stúdió</label>    
            <input type="text" id="studio" name="studio" value="{$studio}" required>

            <br><br>
            <button type="submit" class="btn btn-primary">Mentés</button>
            <a href="/studios" class="btn btn-secondary">Mégse</a>

        </form>
        HTML;

        return (new LayoutView($content, $title))->render();
    }
}
<?php

namespace App\Views\Countries;

use App\Views\Layout\LayoutView;

class CountryFormView
{
    public function __construct(private ?array $country = null) { }

    public function render(): string
    {
        $title = "Új ország létrehozása";
        $action = "/countries/create";
        $country = "";
        if ($this->country)
        {
            $id = $this->country["id"];
            $country = $this->country["country"];
            $title = "Ország módosítása";
            $action = "/countries/edit/$id";
        }

        $content = <<<HTML
        <h1>$title</h1>

        <form method="post" action="{$action}" class="form">

            <label for="country">Ország</label>    
            <input type="text" id="country" name="country" value="{$country}" required>

            <br><br>
            <button type="submit" class="btn btn-primary">Mentés</button>
            <a href="/countries" class="btn btn-secondary">Mégse</a>

        </form>
        HTML;

        return (new LayoutView($content, $title))->render();
    }
}
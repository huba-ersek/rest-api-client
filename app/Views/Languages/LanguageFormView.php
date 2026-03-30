<?php

namespace App\Views\Languages;

use App\Views\Layout\LayoutView;

class LanguageFormView
{
    public function __construct(private ?array $language = null) { }

    public function render(): string
    {
        $title = "Új nyelv létrehozása";
        $action = "/languages/create";
        $lang = "";
        if ($this->language)
        {
            $id = $this->language["id"];
            $lang = $this->language["language"];
            $title = "Nyelv módosítása";
            $action = "/languages/edit/$id";
        }

        $content = <<<HTML
        <h1>$title</h1>

        <form method="post" action="{$action}" class="form">

            <label for="language">Nyelv</label>    
            <input type="text" id="language" name="language" value="{$lang}" required>

            <br><br>
            <button type="submit" class="btn btn-primary">Mentés</button>
            <a href="/languages" class="btn btn-secondary">Mégse</a>

        </form>
        HTML;

        return (new LayoutView($content, $title))->render();
    }
}
<?php

namespace App\Views\Films;

use App\Http\ApiRequest;
use App\Views\Layout\LayoutView;

class FilmFormView
{
    private ApiRequest $api;

    public function __construct(ApiRequest $api, private ?array $film = null)
    {
        $this->api = $api;
    }

    private static function renderTextInput(string $name, string $label, ?string $value = null): string
    {
        $valueProp = $value ? "value='$value'" : "";
        return "<label for='$name'>$label</label>
        <input type='text' id='$name' name='$name' $valueProp required>";
    }

    private static function renderTextAreaInput(string $name, string $label, ?string $value = null): string
    {
        $value = $value ?? "";
        return "<label for='$name'>$label</label>
        <textarea id='$name' name='$name' required>$value</textarea>";
    }

    private static function renderNumberInput(string $name, string $label, ?int $value = null, ?int $min = null, ?int $max = null, int $step = 1): string
    {
        $valueProp = $value ? "value='$value'" : "";
        $minProp = $min !== null ? "min='$min'" : "";
        $maxProp = $max !== null ? "max='$max'" : ""; 
        return "<label for='$name'>$label</label>
        <input type='number' id='$name' name='$name' $minProp $maxProp step='$step' $valueProp required>";
    }

    private static function renderSelect(string $name, string $label, array $idsAndValues, string $valueKey, ?string $value = null): string
    {
        $options = "";
        foreach ($idsAndValues as $v)
        {
            $id = $v["id"];
            $text = $v[$valueKey];
            $selected = $value === $text ? "selected" : "";
            $options .= "<option value='$id' $selected>$text</option>";
        }
        return <<<HTML
        <label for="{$name}">{$label}</label>
        <select name="{$name}" id="{$name}">
        $options
        </select>
        HTML;
    }

    public function render(): string
    {
        if ($this->film)
        {
            $id = $this->film["id"];
            //$filmTitle = htmlspecialchars($this->film["title"]);
        }

        $title = $this->film ? "Film módosítása" : "Új film létrehozása";
        $action = $this->film ? "/films/edit/$id" : "/films/create";

        $languages = $this->api->get("/languages")["languages"];
        $countries = $this->api->get("/countries")["countries"];
        $genres = $this->api->get("/genres")["genres"];
        $studios = $this->api->get("/studios")["studios"];

        $inputRenders = [
            self::renderTextInput("title", "Cím", $this->film ? $this->film["title"] : null),
            self::renderNumberInput("release_year", "Kiadás éve", $this->film ? $this->film["release_year"] : null, 1900, 2100),
            self::renderNumberInput("duration_minutes", "Hossz", $this->film ? $this->film["duration_minutes"] : null),
            self::renderTextAreaInput("description", "Leírás", $this->film ? $this->film["description"] : null),
            self::renderSelect("language_id", "Nyelv", $languages, "language", $this->film ? $this->film["language"] : null),
            self::renderSelect("country_id", "Ország", $countries, "country", $this->film ? $this->film["country"] : null),
            self::renderSelect("genre_id", "Műfaj", $genres, "name", $this->film ? $this->film["genre"] : null),
            self::renderSelect("studio_id", "Stúdió", $studios, "studio", $this->film ? $this->film["studio"] : null)
        ];
        $inputs = implode("<br>", $inputRenders);

        $content = <<<HTML
        <h1>$title</h1>

        <form method="post" action="{$action}" class="form">

            $inputs
            <br><br>
            <button type="submit" class="btn btn-primary">Mentés</button>
            <a href="/films" class="btn btn-secondary">Mégse</a>

        </form>
        HTML;

        return (new LayoutView($content, $title))->render();
    }
}
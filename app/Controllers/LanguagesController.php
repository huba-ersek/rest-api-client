<?php

namespace App\Controllers;

use App\Http\ApiRequest;
use App\Views\Languages\LanguagesView;
use App\Views\Languages\LanguageFormView;

class LanguagesController
{
    private ApiRequest $api;

    public function __construct()
    {
        $this->api = new ApiRequest();
    }

    public function index(): string
    {
        $languages = $this->api->get("/languages");
        return (new LanguagesView($languages))->render();
    }

    public function create(): string
    {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $this->api->post("/languages", [
                "language" => $_POST["language"]
            ]);

            header("Location: /languages");
            exit;
        }

        return (new LanguageFormView())->render();
    }

    public function edit(?int $id): string
    {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $this->api->patch("/languages/$id", [
                "language" => $_POST["language"]
            ]);

            header("Location: /languages");
            exit;
        }

        $lang = $this->api->get("/languages/$id");
        return (new LanguageFormView($lang))->render();
    }

    public function delete(?int $id): void
    {
        $this->api->delete("/languages/$id");

        header("Location: /languages");
        exit;
    }
}
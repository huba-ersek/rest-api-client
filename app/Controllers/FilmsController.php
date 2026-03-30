<?php

namespace App\Controllers;

use App\Http\ApiRequest;
use App\Views\Films\FilmsView;
use App\Views\Films\FilmFormView;

class FilmsController
{
    private ApiRequest $api;

    public function __construct()
    {
        $this->api = new ApiRequest();
    }

    public function index(): string
    {
        $films = $this->api->get("/films");
        return (new FilmsView($films))->render();
    }

    public function create(): string
    {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $this->api->post("/films", [
                "title" => $_POST["title"],
                "release_year" => $_POST["release_year"],
                "duration_minutes" => $_POST["duration_minutes"],
                "description" => $_POST["description"],
                "language_id" => $_POST["language_id"],
                "country_id" => $_POST["country_id"],
                "genre_id" => $_POST["genre_id"],
                "studio_id" => $_POST["studio_id"]
            ]);

            header("Location: /films");
            exit;
        }

        return (new FilmFormView($this->api))->render();
    }

    public function edit(?int $id): string
    {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $this->api->patch("/films/$id", [
                "title" => $_POST["title"],
                "release_year" => $_POST["release_year"],
                "duration_minutes" => $_POST["duration_minutes"],
                "description" => $_POST["description"],
                "language_id" => $_POST["language_id"],
                "country_id" => $_POST["country_id"],
                "genre_id" => $_POST["genre_id"],
                "studio_id" => $_POST["studio_id"]
            ]);

            header("Location: /films");
            exit;
        }

        $film = $this->api->get("/films/$id");
        return (new FilmFormView($this->api, $film))->render();
    }

    public function delete(?int $id): void
    {
        $this->api->delete("/films/$id");

        header("Location: /films");
        exit;
    }
}
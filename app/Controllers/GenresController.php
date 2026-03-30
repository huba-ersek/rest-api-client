<?php

namespace App\Controllers;

use App\Http\ApiRequest;
use App\Views\Genres\GenresView;
use App\Views\Genres\GenreFormView;

class GenresController
{
    private ApiRequest $api;

    public function __construct()
    {
        $this->api = new ApiRequest();
    }

    public function index(): string
    {
        $genres = $this->api->get("/genres");
        return (new GenresView($genres))->render();
    }

    public function create(): string
    {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $this->api->post("/genres", [
                "name" => $_POST["genre"]
            ]);

            header("Location: /genres");
            exit;
        }

        return (new GenreFormView())->render();
    }

    public function edit(?int $id): string
    {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $this->api->patch("/genres/$id", [
                "name" => $_POST["genre"]
            ]);

            header("Location: /genres");
            exit;
        }

        $lang = $this->api->get("/genres/$id");
        return (new GenreFormView($lang))->render();
    }

    public function delete(?int $id): void
    {
        $this->api->delete("/genres/$id");

        header("Location: /genres");
        exit;
    }
}
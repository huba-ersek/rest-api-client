<?php

namespace App\Controllers;

use App\Http\ApiRequest;
use App\Views\Studios\StudiosView;
use App\Views\Studios\StudioFormView;

class StudiosController
{
    private ApiRequest $api;

    public function __construct()
    {
        $this->api = new ApiRequest();
    }

    public function index(): string
    {
        $studios = $this->api->get("/studios");
        return (new StudiosView($studios))->render();
    }

    public function create(): string
    {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $this->api->post("/studios", [
                "studio" => $_POST["studio"]
            ]);

            header("Location: /studios");
            exit;
        }

        return (new StudioFormView())->render();
    }

    public function edit(?int $id): string
    {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $this->api->patch("/studios/$id", [
                "studio" => $_POST["studio"]
            ]);

            header("Location: /studios");
            exit;
        }

        $lang = $this->api->get("/studios/$id");
        return (new StudioFormView($lang))->render();
    }

    public function delete(?int $id): void
    {
        $this->api->delete("/studios/$id");

        header("Location: /studios");
        exit;
    }
}
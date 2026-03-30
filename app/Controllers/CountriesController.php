<?php

namespace App\Controllers;

use App\Http\ApiRequest;
use App\Views\Countries\CountriesView;
use App\Views\Countries\CountryFormView;

class CountriesController
{
    private ApiRequest $api;

    public function __construct()
    {
        $this->api = new ApiRequest();
    }

    public function index(): string
    {
        $countries = $this->api->get("/countries");
        return (new CountriesView($countries))->render();
    }

    public function create(): string
    {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $this->api->post("/countries", [
                "country" => $_POST["country"]
            ]);

            header("Location: /countries");
            exit;
        }

        return (new CountryFormView())->render();
    }

    public function edit(?int $id): string
    {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $this->api->patch("/countries/$id", [
                "country" => $_POST["country"]
            ]);

            header("Location: /countries");
            exit;
        }

        $lang = $this->api->get("/countries/$id");
        return (new CountryFormView($lang))->render();
    }

    public function delete(?int $id): void
    {
        $this->api->delete("/countries/$id");

        header("Location: /countries");
        exit;
    }
}
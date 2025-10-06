<?php

class HomeController {
    public function index() {
        echo "Welcome to the homepage!";
    }

    public function show($id) {
        echo "Viewing item with ID: " . $id;
    }
}
?>

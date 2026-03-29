<?php

it('loads the welcome page', function () {
    $this->get('/')->assertSuccessful();
});

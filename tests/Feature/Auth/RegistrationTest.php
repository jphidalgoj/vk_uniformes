<?php

test('registration is disabled for public users', function () {
    $response = $this->get('/register');

    $response->assertNotFound();
});

<?php

test('route root returns a successful response', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});

it('route about returns a successful response', function () {
    $response = $this->get('/about');

    $response->assertStatus(200);
});

it('route contact returns a successful response', function () {
    $response = $this->get('/contact');

    $response->assertStatus(200);
});
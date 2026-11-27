<?php

test('all three index pages load with DataTables', function () {
    foreach (['/', '/members', '/loans'] as $url) {
        $response = $this->get($url);

        $response->assertOk();
        $response->assertSee('data-table');
    }
});

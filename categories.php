<?php

function getCategories()
{
    $url = 'http://microservice_nginx/api/categories.php';

    $response = @file_get_contents($url);

    if ($response === false) {
        return [];
    }

    $result = json_decode($response, true);

    if (
        isset($result['success']) &&
        $result['success'] === true &&
        isset($result['data'])
    ) {
        return $result['data'];
    }

    return [];
}
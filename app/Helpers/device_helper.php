<?php

function getDeviceId()
{
    $request  = service('request');
    $response = service('response');

    // If device_id cookie does not exist, create one
    if (!$request->getCookie('device_id')) {

        // Generate unique ID
        $deviceId = bin2hex(random_bytes(16));  

        // Save cookie (5 years)
        $response->setCookie(
            'device_id',
            $deviceId,
            60 * 60 * 24 // expires in 24 hours
            //60 * 60 * 24 * 365 * 5 // expires in 5 years
        );

        return $deviceId;
    }

    // Return user’s existing device ID
    return $request->getCookie('device_id');
}

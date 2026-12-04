<?php



return [

    'URL_DEMO'          => env('APP_URL'). '/gio-hang',

    'URL_CALLBACK'      => env('APP_URL'). '/order-success',

    'config' => [

        "apiKey"        => "0trmrZIk2RoUIIO0gW5nfTd8qdsMNY", //Là key dùng để xác định tài khoản nào đang được sử dụng.

        "encryptKey"    => "MIGfMA0GCSqGSIb3DQEBAQUAA4GNADCBiQKBgQDKzshe001RFavM/7F64NeexBn9OontxiJGR2C8XQs0iJOQIRAEY7TUdajSarWz29PdlYUyqgq61ZLsJuI6mPR6LBJjjCPqgsnGjf/jkp0NSLN++asK8Uu2WA+PPGoaBcQ2SYUe+wIqpzp5Sq5NB77ldPxI5vgTi29xwxHW2KF/TwIDAQAB", //Là key dùng để mã hóa dữ liệu truyền tới Alepay.

        "checksumKey"   => "jfiuw6MSxuCMFTVwJErjhvd9Na1iRX", //Là key dùng để tạo checksum data.

        "callbackUrl"   => env('APP_URL').'/order-success',

        "env"           => "live"

    ]

];



?>


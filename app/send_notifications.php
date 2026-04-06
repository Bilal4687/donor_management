<?php

require_once 'NotificationLab/vendor/autoload.php';
// require_once 'config/database.php';
require_once 'config/theme_settings.php';

use Google\Auth\Credentials\ServiceAccountCredentials;
use Google\Auth\HttpHandler\HttpHandlerFactory;

function sendPushNotifications($userIds, $title, $body, $image, $link)
{
    global $conn;

    $serviceAccount = [
        "type" => "service_account",
        "project_id" => "hello-noti-68a97",
        "private_key_id" => "2f219255bad48ec289ddd2074e55721fb728ca64",
        "private_key" => "-----BEGIN PRIVATE KEY-----\nMIIEvQIBADANBgkqhkiG9w0BAQEFAASCBKcwggSjAgEAAoIBAQCkREyXwZQswsqw\nWr/38eS3Bq6L0oZrZvHiVCtek3LG0AM6tR5TnKtepo4c/wpbbMofgxPRa0WkUweR\nc0ljTGSo1rvZSQBQf+x5xvGBALdSLR3NVwmb9Q4z76APWJBzBXMuoWnRY/lqbJqA\nMKt3/yWB3/duK8MDkR78XIh3KsV8m9hGbpJG0fbXVtjMc3yB0GBbd3r4qLjTsifK\ncgPJbXb3FTVcQTR4dYIzk3L/7ZZ0UJPaVp8DeO3Y6kdxt71OfgJCPtJWsDS127zH\nV5INO5ol1ZLfOzDS38xdxiLVd0B24EjzWOz/vvzl9z74lrJOR/7dGF/E5o7h4DSx\ntQNITPANAgMBAAECggEAF4igxTBwF0Dprf4KY64tm2/Ny5gOjE4+2DNBKrcK1LiS\nGzPok4euC4zmw6O3AFB5Mq43ms34t76c0SCdrSgRgcOQkmQsMzGTQlfCBhPWr7i+\np3T7750vpY7ZNRRLTuyYdbVIBj4sSlbN2btfTX0/NTijkmPwTU9aC5isL7pvzwFV\nUDgTxeXis0kV1Nf11dWw57X0xWy/VuOAQi1SUtld4wO7BYnwkWFxqhvc6Tm+jlIj\ngIBEhTIw/hwh8rG+iSPx5mAnYJfLMNQ/JVMso3L454qTRDL6ZyLw679GR6aqxhH6\nYD3lWH3X1lsA31z4UImMkoRQVrEEqq3502y7m1d/JwKBgQDYnkv5xFkDBSSzaXk7\nARa81o+pod6QOJC2FU+hvmj7CistN0mNcyslDRX3iBz2JVXDJFG2201SirW+7gm6\nvyP3QNuFK2lLHXSzLSCytMehwoCVoENYj9ZadtxY+9nVeYpBJqhUeLLWu9lIFQar\no2pSJPB4w1V2+jv+UJvgU8FFYwKBgQDCIX3+jSR/3+OU+0iZKrmAG8mNtdUAyR0Y\nikMAZW3c/BIR9jL3LUw1JVufYiFPiGVAN+ngirA2Lux7kWg9kMnKFjHMc353m9N1\nldfYHebl8CGj1cRKxhC6UF7oE2tNL79hkv9ueBUpEmxUBt8CXk7mj63IxxTqq6v1\n0BXQV+lnzwKBgQDV3XOlZPV8xdc2Sywl1S1dw3iTQf065p35J5E3X4bGU4PNYIh9\n3vb53bGSchAl9TZ3M6R5pIrys4A8wUdZ2NzpgF87W2DZiHtva16dEV8HlcDd+RyE\nk35OUou6Tu0ClrypFkGbJI9s8onTYO71BqIx98ZzdGcs0GHq9Crxj7+BgQKBgDne\nYgCPcmHsC5tNjMabxdA6eEqV+XjSeqnmDTMBCU7mlTxld6vXBPCSwk0wo11h+0y5\nXi5hKUX9luD+52Py1TQ4iX+4repZuR9EG6OAxmOkwWJlRq5DfJkNfD0SDNplcVdU\nym/Tu/sSUth5c+Dw2/Q+wD8pmUKbChesf9QrYJhhAoGAEK0TxzmpgwsawxfsYaTK\nj4retSaZ4ujAYVU2xhtFf9x6qcEw1onk/kNfMHYlLUoRKXsMoTQKwRRiYnQyBkQJ\n8vttPtWHDsT8yfm5T/Az4YQmYiftoBNahznL+98cUqGfxzlWYyrLSazhcXHdcNXW\nj4h3JqtSwzlDUmIro0Myuts=\n-----END PRIVATE KEY-----\n",
        "client_email" => "firebase-adminsdk-jjxdp@hello-noti-68a97.iam.gserviceaccount.com",
        "client_id" => "103749338849748712606",
        "auth_uri" => "https://accounts.google.com/o/oauth2/auth",
        "token_uri" => "https://oauth2.googleapis.com/token",
        "auth_provider_x509_cert_url" => "https://www.googleapis.com/oauth2/v1/certs",
        "client_x509_cert_url" => "https://www.googleapis.com/robot/v1/metadata/x509/firebase-adminsdk-jjxdp%40hello-noti-68a97.iam.gserviceaccount.com",
        "universe_domain" => "googleapis.com"
    ];


    $credential = new ServiceAccountCredentials(
        "https://www.googleapis.com/auth/firebase.messaging",
        $serviceAccount
    );

    $token = $credential->fetchAuthToken(HttpHandlerFactory::build());

    $ch = curl_init("https://fcm.googleapis.com/v1/projects/hello-noti-68a97/messages:send");

    $headers = [

        'Content-Type: application/json',
        'Authorization: Bearer ' . $token['access_token']

    ];
    
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $userIdsString = implode(',', $userIds);
    $sql1 = "SELECT device_token FROM user_devices WHERE user_id IN ($userIdsString)";
    $result1 = mysqli_query($conn, $sql1);

    if ($result1) {
        while ($row1 = mysqli_fetch_assoc($result1)) {
            $deviceToken = $row1['device_token'];

            $data = [
                "message" => [
                    "token" => $deviceToken,
                    "notification" => [
                        "title" => $title,
                        "body" => $body,
                        "image" => $image
                    ],
                    "webpush" => [
                        "fcm_options" => [
                            "link" => $link
                        ]
                    ]
                ]
            ];

            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

            $response = curl_exec($ch);

            if ($response === false) {
                // echo "Error: " . curl_error($ch);
                // error_log("Error sending notification. Error: " . curl_error($ch));
            } else {
                // echo "Notification sent successfully<br>";
            }
        }
        mysqli_free_result($result1);
    } else {
        echo "Failed to fetch device tokens<br>";
        error_log("Failed to fetch device tokens");
    }

    curl_close($ch);
}


?>

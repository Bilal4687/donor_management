<?php
// // Fetch data from the theme_settings table
$sql = "SELECT * FROM theme_settings WHERE theme_id = 1"; // Assuming the theme_id is 1

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Output data of the first row (assuming only one row is expected)
    $row = $result->fetch_assoc();

    // Store fetched values into variables
    $appName = $row['app_name'];
    $appLogoPath = $row['app_logo_path'];
    $loginFormLogoPath = $row['login_form_logo_path'];
    $footerLabel = $row['footer_label'];
    $footerLabelLinks = $row['footer_label_links'];
    $bgColor = $row['bg_color'];
    $textColor = $row['text_color'];
    $cardShape = $row['card_shape'];

} else {
    echo "0 results";
}

define('APP_NAME', $appName);
define('APP_LOGO_PATH', $appLogoPath);
define('LOGIN_FORM_LOGO_PATH', $loginFormLogoPath);
define('FOOTER_LABLE', $footerLabel);
define('FOOTER_LABLE_LINKS', $footerLabelLinks);
define('BG_COLOR', $bgColor);
define('TEXT_COLOR', $textColor);
define('CARD_SHAPE', $cardShape);

?>
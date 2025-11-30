<?php
session_start();

header("Access-Control-Allow-Origin: *");
header('Content-Type: application/json');

require "../includes/database_connect.php";

$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : NULL;
$city_name = isset($_GET["city"]) ? $_GET["city"] : "";

if (empty($city_name)) {
    echo json_encode(["error" => "City parameter is missing."]);
    return;
}

$sql_1 = "SELECT * FROM cities WHERE name = ?";
$stmt = $conn->prepare($sql_1);
$stmt->bind_param("s", $city_name);
$stmt->execute();
$result_1 = $stmt->get_result();

if (!$result_1) {
    echo json_encode(["error" => "Something went wrong!"]);
    return;
}

$city = $result_1->fetch_assoc();
if (!$city) {
    echo json_encode(["error" => "Sorry! We do not have any PG listed in this city."]);
    return;
}
$city_id = $city['id'];

$sql_2 = "SELECT * FROM properties WHERE city_id = ?";
$stmt2 = $conn->prepare($sql_2);
$stmt2->bind_param("i", $city_id);
$stmt2->execute();
$result_2 = $stmt2->get_result();

if (!$result_2) {
    echo json_encode(["error" => "Something went wrong!"]);
    return;
}
$properties = $result_2->fetch_all(MYSQLI_ASSOC);

$sql_3 = "SELECT *
            FROM interested_users_properties iup
            INNER JOIN properties p ON iup.property_id = p.id
            WHERE p.city_id = ?";
$stmt3 = $conn->prepare($sql_3);
$stmt3->bind_param("i", $city_id);
$stmt3->execute();
$result_3 = $stmt3->get_result();

if (!$result_3) {
    echo json_encode(["error" => "Something went wrong!"]);
    return;
}
$interested_users_properties = $result_3->fetch_all(MYSQLI_ASSOC);

$new_properties = array();
foreach ($properties as $property) {
    $property_images = glob("../img/properties/" . $property['id'] . "/*");
    if (count($property_images) > 0) {
        $property_image = "img/properties/" . $property['id'] . "/" . basename($property_images[0]);
    } else {
        $property_image = "img/properties/1/46ebbb537aa9fb0a.jpg"; // fallback image from property 1
    }

    $interested_users_count = 0;
    $is_interested = false;
    foreach ($interested_users_properties as $interested_user_property) {
        if ($interested_user_property['property_id'] == $property['id']) {
            $interested_users_count++;

            if ($interested_user_property['user_id'] == $user_id) {
                $is_interested = true;
            }
        }
    }
    $property['interested_users_count'] = $interested_users_count;
    $property['is_interested'] = $is_interested;
    $property['image'] = $property_image;
    $new_properties[] = $property;
}

echo json_encode($new_properties);

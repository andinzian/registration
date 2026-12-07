<?php
$conn = new mysqli("localhost", "root", "", "Registration");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Please submit the signup form.");
}

$businessName = trim($_POST["businessName"] ?? "");
$firstName = trim($_POST["firstName"] ?? "");
$lastName = trim($_POST["lastName"] ?? "");
$businessRole = trim($_POST["businessRole"] ?? "");
$businessEmail = trim($_POST["businessEmail"] ?? "");
$businessPhone = preg_replace("/\D+/", "", $_POST["businessPhone"] ?? "");
$addressLine1 = trim($_POST["addressLine1"] ?? "");
$addressLine2 = trim($_POST["addressLine2"] ?? "");
$city = trim($_POST["city"] ?? "");
$state = trim($_POST["state"] ?? "");
$postalCode = trim($_POST["postalCode"] ?? "");
$businessType = trim($_POST["businessType"] ?? "");
$businessWebsite = trim($_POST["businessWebsite"] ?? "");
$subscriptionGoals = trim($_POST["subscriptionGoals"] ?? "");
$preferredContactMethod = $_POST["preferredContactMethod"] ?? "";

if ($businessName === "" || $firstName === "" || $lastName === "") {
    die("Business name, first name, and last name are required.");
}

if ($businessPhone === "") {
    $businessPhone = null;
}

if ($preferredContactMethod === "") {
    $preferredContactMethod = null;
}

$sql = "INSERT INTO `Login` (
    `Business_Name`, `First_name`, `Last_name`, `Your_Role_at_the_Business`,
    `Business_Email`, `Business_Phone`, `Srtreet_address`, `Address_line_2`,
    `City`, `State_or_province`, `Postal_or_ZIP_code`, `Business_Type`,
    `Business_Website_or_Socal_Media_Link`, `What_you_hope_from_the_subscription`,
    `preferred_contract_method`
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Could not prepare the signup: " . $conn->error);
}

$stmt->bind_param(
    "sssssssssssssss",
    $businessName,
    $firstName,
    $lastName,
    $businessRole,
    $businessEmail,
    $businessPhone,
    $addressLine1,
    $addressLine2,
    $city,
    $state,
    $postalCode,
    $businessType,
    $businessWebsite,
    $subscriptionGoals,
    $preferredContactMethod
);

if ($stmt->execute()) {
    echo "Your signup was saved successfully. <a href=\"index.html\">Return to the form</a>.";
} else {
    echo "Could not save your signup: " . htmlspecialchars($stmt->error, ENT_QUOTES, "UTF-8");
}

$stmt->close();
$conn->close();
?>

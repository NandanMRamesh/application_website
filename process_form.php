<?php
// Enable error reporting for development
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set content type to JSON
header('Content-Type: application/json');

// Process form data
try {
    // Get POST data
    $firstName = isset($_POST['firstName']) ? htmlspecialchars($_POST['firstName']) : '';
    $lastName = isset($_POST['lastName']) ? htmlspecialchars($_POST['lastName']) : '';
    $email = isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '';
    $phone = isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : '';
    $address = isset($_POST['address']) ? htmlspecialchars($_POST['address']) : '';
    $city = isset($_POST['city']) ? htmlspecialchars($_POST['city']) : '';
    $state = isset($_POST['state']) ? htmlspecialchars($_POST['state']) : '';
    $zipcode = isset($_POST['zipcode']) ? htmlspecialchars($_POST['zipcode']) : '';
    $dob = isset($_POST['dob']) ? htmlspecialchars($_POST['dob']) : '';
    $gender = isset($_POST['gender']) ? htmlspecialchars($_POST['gender']) : '';
    $qualification = isset($_POST['qualification']) ? htmlspecialchars($_POST['qualification']) : '';
    $experience = isset($_POST['experience']) ? htmlspecialchars($_POST['experience']) : '';
    $terms = isset($_POST['terms']) ? htmlspecialchars($_POST['terms']) : 'No';

    // Validate required fields
    if (empty($firstName) || empty($lastName) || empty($email) || empty($phone)) {
        throw new Exception('Required fields are missing');
    }

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception('Invalid email format');
    }

    // Optional: Save to database or file
    // For now, we'll just return success
    
    // Prepare response
    $response = array(
        'success' => true,
        'message' => 'Application submitted successfully',
        'data' => array(
            'firstName' => $firstName,
            'lastName' => $lastName,
            'email' => $email,
            'phone' => $phone,
            'address' => $address,
            'city' => $city,
            'state' => $state,
            'zipcode' => $zipcode,
            'dob' => $dob,
            'gender' => $gender,
            'qualification' => $qualification,
            'experience' => $experience,
            'terms' => $terms,
            'submissionTime' => date('Y-m-d H:i:s')
        )
    );

    // Optional: Log the submission
    $logData = json_encode($response['data']) . "\n";
    file_put_contents('submissions.log', $logData, FILE_APPEND);

    echo json_encode($response);

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(array(
        'success' => false,
        'message' => $e->getMessage()
    ));
}
?>

<?php
// Set page title and description
$page_title = "Home";
$page_description = "LifeFlow Blood Bank connects donors to recipients, saving lives through the gift of blood donation. Schedule an appointment, request blood, or learn about upcoming blood drives.";

// Include header
include 'includes/header.php';

// Include database connection
include 'includes/db_connect.php';
?>

<!-- Main Content -->
<main>
    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="hero-bg" style="background-image: url('https://pixabay.com/get/g7997e718cfedfd18b1c4c18fbd397fb0dcd167b21c16ed9cf026044431850670ee4378c610f5ad8dfcc39a9c90690a9214f6da187eaf87994766b43f5118e9e6_1280.jpg');"></div>
        <div class="hero-overlay"></div>
        <div class="container">
            <div class="hero-content">
                <h1>Give the Gift of Life</h1>
                <p>Your donation can save up to three lives. Join our mission to ensure blood is available for those who need it most.</p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="#donate" class="btn btn-primary">Donate Now</a>
                    <a href="#appointment" class="btn btn-outline">Schedule Appointment</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Blood Inventory Section -->
    <section class="section bg-gray-100">
        <div class="container">
            <div class="card">
                <h2 class="text-2xl font-bold mb-4 text-center">Current Blood Availability</h2>
                <p class="text-center mb-6">Updated hourly. Last update: <span><?php echo date('F j, Y, g:i a'); ?></span></p>
                
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Blood Type</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Needed</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Get blood inventory from database
                            $sql = "SELECT * FROM blood_types ORDER BY type";
                            $result = $conn->query($sql);
                            
                            if ($result && $result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    $status_class = get_blood_type_status_class($row['status']);
                                    ?>
                                    <tr>
                                        <td class="font-medium"><?php echo $row['type']; ?></td>
                                        <td class="text-center">
                                            <span class="badge <?php echo $status_class; ?>">
                                                <?php echo $row['status']; ?>
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <?php if ($row['urgently_needed']): ?>
                                                <span class="text-sm font-medium text-red-800">Urgent</span>
                                            <?php elseif ($row['needed']): ?>
                                                <span class="text-sm">Yes</span>
                                            <?php else: ?>
                                                <span class="text-sm">No</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                ?>
                                <tr>
                                    <td colspan="3" class="text-center py-4">No blood inventory information available</td>
                                </tr>
                                <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-4 text-center">
                    <a href="#request" class="btn btn-primary">Request Blood</a>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="section">
        <div class="container">
            <div class="section-title">
                <h2>Our Mission</h2>
                <div class="section-divider"></div>
                <p class="text-lg text-gray-700 mb-8">
                    At LifeFlow Blood Bank, we are committed to ensuring a safe and adequate supply of blood and blood products for all patients in need. We connect donors to recipients, saving lives through the gift of blood donation.
                </p>
            </div>
            
            <div class="row">
                <div class="col col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-heartbeat"></i>
                        </div>
                        <h3 class="text-xl font-bold mb-3">Save Lives</h3>
                        <p>Each donation can save up to three lives and help countless patients recover from trauma and illness.</p>
                    </div>
                </div>
                
                <div class="col col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-hospital"></i>
                        </div>
                        <h3 class="text-xl font-bold mb-3">Support Hospitals</h3>
                        <p>We provide critical blood supplies to over 75 hospitals and medical facilities in our region.</p>
                    </div>
                </div>
                
                <div class="col col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h3 class="text-xl font-bold mb-3">Community Focus</h3>
                        <p>Creating a network of donors and volunteers dedicated to helping others in our community.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Donate Section -->
    <section id="donate" class="section bg-gray-100">
        <div class="container">
            <div class="section-title">
                <h2>Donate Blood</h2>
                <div class="section-divider"></div>
                <p class="text-lg text-gray-700">
                    Your blood donation can help save lives and improve the health of many patients. The donation process is safe, simple, and takes only about 45 minutes of your time.
                </p>
            </div>
            
            <div class="row mb-5">
                <div class="col col-lg-6 mb-4">
                    <h3 class="text-2xl font-bold mb-6">The Donation Process</h3>
                    <div>
                        <img 
                            src="https://images.unsplash.com/photo-1579154204601-01588f351e67?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&h=500"
                            alt="Blood donation preparation" 
                            class="rounded shadow mb-6 w-100" 
                        />
                        
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex mb-4">
                                    <div class="bg-primary text-white rounded-full w-8 h-8 d-flex align-items-center justify-content-center font-bold mr-3 flex-shrink-0">1</div>
                                    <div>
                                        <h4 class="font-bold text-lg mb-1">Registration</h4>
                                        <p>You'll complete a registration form and show identification.</p>
                                    </div>
                                </div>
                                
                                <div class="d-flex mb-4">
                                    <div class="bg-primary text-white rounded-full w-8 h-8 d-flex align-items-center justify-content-center font-bold mr-3 flex-shrink-0">2</div>
                                    <div>
                                        <h4 class="font-bold text-lg mb-1">Health Screening</h4>
                                        <p>A brief health history and mini-physical to ensure your safety.</p>
                                    </div>
                                </div>
                                
                                <div class="d-flex mb-4">
                                    <div class="bg-primary text-white rounded-full w-8 h-8 d-flex align-items-center justify-content-center font-bold mr-3 flex-shrink-0">3</div>
                                    <div>
                                        <h4 class="font-bold text-lg mb-1">Blood Donation</h4>
                                        <p>The actual donation takes about 8-10 minutes for whole blood.</p>
                                    </div>
                                </div>
                                
                                <div class="d-flex">
                                    <div class="bg-primary text-white rounded-full w-8 h-8 d-flex align-items-center justify-content-center font-bold mr-3 flex-shrink-0">4</div>
                                    <div>
                                        <h4 class="font-bold text-lg mb-1">Refreshment & Rest</h4>
                                        <p>Enjoy snacks and drinks while you rest for 10-15 minutes.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col col-lg-6">
                    <h3 class="text-2xl font-bold mb-6">Eligibility Requirements</h3>
                    <div class="card mb-6">
                        <div class="card-body">
                            <h4 class="font-bold text-lg mb-4">Basic Requirements</h4>
                            <ul class="space-y-3">
                                <li class="icon-text">
                                    <i class="fas fa-check text-primary"></i>
                                    <span>Be at least 17 years old (16 with parental consent in some states)</span>
                                </li>
                                <li class="icon-text">
                                    <i class="fas fa-check text-primary"></i>
                                    <span>Weigh at least 110 pounds</span>
                                </li>
                                <li class="icon-text">
                                    <i class="fas fa-check text-primary"></i>
                                    <span>Be in good general health and feeling well</span>
                                </li>
                                <li class="icon-text">
                                    <i class="fas fa-check text-primary"></i>
                                    <span>Have not donated whole blood in the last 56 days</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="card">
                        <div class="card-body">
                            <h4 class="font-bold text-lg mb-4">Restrictions</h4>
                            <p class="mb-4">Some conditions may prevent you from donating blood temporarily or permanently:</p>
                            <ul class="space-y-3">
                                <li class="icon-text">
                                    <i class="fas fa-times text-red-800"></i>
                                    <span>Low hemoglobin or iron levels</span>
                                </li>
                                <li class="icon-text">
                                    <i class="fas fa-times text-red-800"></i>
                                    <span>Certain medications or recent vaccinations</span>
                                </li>
                                <li class="icon-text">
                                    <i class="fas fa-times text-red-800"></i>
                                    <span>Travel to certain countries in the past 3 years</span>
                                </li>
                                <li class="icon-text">
                                    <i class="fas fa-times text-red-800"></i>
                                    <span>Certain medical conditions or treatments</span>
                                </li>
                            </ul>
                            <p class="mt-4 text-gray-600">A full health screening will be conducted before donation.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-center">
                <a href="#appointment" class="btn btn-primary btn-lg">Schedule Your Donation</a>
            </div>
        </div>
    </section>

    <!-- Appointment Section -->
    <section id="appointment" class="section">
        <div class="container">
            <div class="section-title">
                <h2>Schedule an Appointment</h2>
                <div class="section-divider"></div>
                <p class="text-lg text-gray-700">
                    Schedule your blood donation appointment at a time that's convenient for you. The entire process takes about an hour.
                </p>
            </div>
            
            <div class="row">
                <div class="col col-lg-6 mb-4">
                    <img 
                        src="images/dp1.jpeg" 
                        alt="Blood donation center" 
                        class="rounded shadow mb-6 w-100" 
                    />
                    
                    <div class="card">
                        <div class="card-body">
                            <h3 class="text-xl font-bold mb-4">What to Expect</h3>
                            <ul class="space-y-3">
                                <li class="icon-text">
                                    <i class="fas fa-check text-primary"></i>
                                    <span>The entire process takes about one hour</span>
                                </li>
                                <li class="icon-text">
                                    <i class="fas fa-check text-primary"></i>
                                    <span>Eat a healthy meal and drink plenty of water before your appointment</span>
                                </li>
                                <li class="icon-text">
                                    <i class="fas fa-check text-primary"></i>
                                    <span>Bring a valid ID and list of medications you're taking</span>
                                </li>
                                <li class="icon-text">
                                    <i class="fas fa-check text-primary"></i>
                                    <span>Wear comfortable clothing with sleeves that can be rolled up</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="col col-lg-6">
                    <div class="card">
                        <div class="card-body">
                            <h3 class="text-xl font-bold mb-6">Book Your Appointment</h3>
                            
                            <?php
                            // Process form submission
                            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['appointment_submit'])) {
                                $first_name = clean_input($_POST['first_name']);
                                $last_name = clean_input($_POST['last_name']);
                                $email = clean_input($_POST['email']);
                                $phone = clean_input($_POST['phone']);
                                $blood_type = isset($_POST['blood_type']) ? clean_input($_POST['blood_type']) : '';
                                $date = clean_input($_POST['date']);
                                $time = clean_input($_POST['time']);
                                $comments = clean_input($_POST['comments']);
                                
                                // Validate data
                                $errors = [];
                                
                                if (empty($first_name)) {
                                    $errors[] = "First name is required";
                                }
                                
                                if (empty($last_name)) {
                                    $errors[] = "Last name is required";
                                }
                                
                                if (empty($email)) {
                                    $errors[] = "Email is required";
                                } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                                    $errors[] = "Invalid email format";
                                }
                                
                                if (empty($phone)) {
                                    $errors[] = "Phone number is required";
                                }
                                
                                if (empty($date)) {
                                    $errors[] = "Date is required";
                                }
                                
                                if (empty($time)) {
                                    $errors[] = "Time is required";
                                }
                                
                                // If no errors, insert into database
                                if (empty($errors)) {
                                    $sql = "INSERT INTO appointments (first_name, last_name, email, phone, blood_type, date, time, comments) 
                                            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
                                            
                                    $stmt = $conn->prepare($sql);
                                    $stmt->bind_param("ssssssss", $first_name, $last_name, $email, $phone, $blood_type, $date, $time, $comments);
                                    
                                    if ($stmt->execute()) {
                                        echo '<div class="alert alert-success mb-4">Your appointment has been scheduled successfully!</div>';
                                    } else {
                                        echo '<div class="alert alert-danger mb-4">Error: ' . $conn->error . '</div>';
                                    }
                                    
                                    $stmt->close();
                                } else {
                                    echo '<div class="alert alert-danger mb-4">';
                                    echo '<strong>Please fix the following errors:</strong>';
                                    echo '<ul>';
                                    foreach ($errors as $error) {
                                        echo '<li>' . $error . '</li>';
                                    }
                                    echo '</ul>';
                                    echo '</div>';
                                }
                            }
                            ?>
                            
                            <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']) . '#appointment'; ?>" method="POST" id="appointment-form">
                                <div class="row">
                                    <div class="col col-md-6">
                                        <div class="form-group">
                                            <label for="first_name" class="form-label">First Name</label>
                                            <input type="text" class="form-control" id="first_name" name="first_name" required>
                                        </div>
                                    </div>
                                    <div class="col col-md-6">
                                        <div class="form-group">
                                            <label for="last_name" class="form-label">Last Name</label>
                                            <input type="text" class="form-control" id="last_name" name="last_name" required>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label for="email" class="form-label">Email Address</label>
                                    <input type="email" class="form-control" id="email" name="email" required>
                                </div>
                                
                                <div class="form-group">
                                    <label for="phone" class="form-label">Phone Number</label>
                                    <input type="tel" class="form-control" id="phone" name="phone" required>
                                </div>
                                
                                <div class="form-group">
                                    <label for="blood_type" class="form-label">Blood Type (if known)</label>
                                    <select class="form-select" id="blood_type" name="blood_type">
                                        <option value="">I don't know</option>
                                        <option value="A+">A+</option>
                                        <option value="A-">A-</option>
                                        <option value="B+">B+</option>
                                        <option value="B-">B-</option>
                                        <option value="AB+">AB+</option>
                                        <option value="AB-">AB-</option>
                                        <option value="O+">O+</option>
                                        <option value="O-">O-</option>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label for="date" class="form-label">Preferred Date</label>
                                    <input type="date" class="form-control" id="date" name="date" required>
                                </div>
                                
                                <div class="form-group">
                                    <label for="time" class="form-label">Preferred Time</label>
                                    <select class="form-select" id="time" name="time" required>
                                        <option value="">Select a time</option>
                                        <option value="9:00 AM">9:00 AM</option>
                                        <option value="10:00 AM">10:00 AM</option>
                                        <option value="11:00 AM">11:00 AM</option>
                                        <option value="12:00 PM">12:00 PM</option>
                                        <option value="1:00 PM">1:00 PM</option>
                                        <option value="2:00 PM">2:00 PM</option>
                                        <option value="3:00 PM">3:00 PM</option>
                                        <option value="4:00 PM">4:00 PM</option>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label for="comments" class="form-label">Additional Information</label>
                                    <textarea class="form-control form-textarea" id="comments" name="comments" placeholder="Any medical conditions or other information you'd like to share"></textarea>
                                </div>
                                
                                <button type="submit" name="appointment_submit" class="btn btn-primary btn-block">Schedule Appointment</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Request Blood Section -->
    <section id="request" class="section bg-gray-100">
        <div class="container">
            <div class="section-title">
                <h2>Request Blood</h2>
                <div class="section-divider"></div>
                <p class="text-lg text-gray-700">
                    If you are a healthcare provider or a patient in need of blood, you can submit a request here. Emergency requests should be made by phone.
                </p>
            </div>
            
            <div class="card mx-auto" style="max-width: 800px;">
                <div class="card-body">
                    <div class="alert alert-warning mb-6">
                        <div class="d-flex">
                            <i class="fas fa-exclamation-triangle text-yellow-800 mr-3"></i>
                            <p class="text-sm text-yellow-800">
                                <strong>Important:</strong> For emergency requests, please call our 24-hour hotline at <strong>(555) 123-4567</strong>.
                            </p>
                        </div>
                    </div>
                    
                    <?php
                    // Process form submission
                    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['request_submit'])) {
                        $name = clean_input($_POST['name']);
                        $relation = clean_input($_POST['relation']);
                        $email = clean_input($_POST['email']);
                        $phone = clean_input($_POST['phone']);
                        $blood_type = clean_input($_POST['blood_type']);
                        $units = (int)clean_input($_POST['units']);
                        $hospital_name = clean_input($_POST['hospital_name']);
                        $needed_by_date = clean_input($_POST['needed_by_date']);
                        $medical_reason = clean_input($_POST['medical_reason']);
                        $doctor_info = clean_input($_POST['doctor_info']);
                        $verify = isset($_POST['verify']) ? 1 : 0;
                        
                        // Validate data
                        $errors = [];
                        
                        if (empty($name)) {
                            $errors[] = "Full name is required";
                        }
                        
                        if (empty($relation)) {
                            $errors[] = "Relation to patient is required";
                        }
                        
                        if (empty($email)) {
                            $errors[] = "Email is required";
                        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                            $errors[] = "Invalid email format";
                        }
                        
                        if (empty($phone)) {
                            $errors[] = "Phone number is required";
                        }
                        
                        if (empty($blood_type)) {
                            $errors[] = "Blood type is required";
                        }
                        
                        if ($units < 1) {
                            $errors[] = "At least 1 unit is required";
                        }
                        
                        if (empty($hospital_name)) {
                            $errors[] = "Hospital name is required";
                        }
                        
                        if (empty($needed_by_date)) {
                            $errors[] = "Needed by date is required";
                        }
                        
                        if (empty($medical_reason)) {
                            $errors[] = "Medical reason is required";
                        }
                        
                        if (empty($doctor_info)) {
                            $errors[] = "Doctor information is required";
                        }
                        
                        if (!$verify) {
                            $errors[] = "You must verify the information";
                        }
                        
                        // If no errors, insert into database
                        if (empty($errors)) {
                            $sql = "INSERT INTO blood_requests (name, relation, email, phone, blood_type, units, hospital_name, needed_by_date, medical_reason, doctor_info, verify) 
                                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                                    
                            $stmt = $conn->prepare($sql);
                            $stmt->bind_param("sssssissssi", $name, $relation, $email, $phone, $blood_type, $units, $hospital_name, $needed_by_date, $medical_reason, $doctor_info, $verify);
                            
                            if ($stmt->execute()) {
                                echo '<div class="alert alert-success mb-4">Your blood request has been submitted successfully. We will contact you shortly.</div>';
                            } else {
                                echo '<div class="alert alert-danger mb-4">Error: ' . $conn->error . '</div>';
                            }
                            
                            $stmt->close();
                        } else {
                            echo '<div class="alert alert-danger mb-4">';
                            echo '<strong>Please fix the following errors:</strong>';
                            echo '<ul>';
                            foreach ($errors as $error) {
                                echo '<li>' . $error . '</li>';
                            }
                            echo '</ul>';
                            echo '</div>';
                        }
                    }
                    ?>
                    
                    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']) . '#request'; ?>" method="POST" id="blood-request-form">
                        <h3 class="text-xl font-bold mb-4">Requestor Information</h3>
                        <div class="row">
                            <div class="col col-md-6">
                                <div class="form-group">
                                    <label for="name" class="form-label">Full Name</label>
                                    <input type="text" class="form-control" id="name" name="name" required>
                                </div>
                            </div>
                            <div class="col col-md-6">
                                <div class="form-group">
                                    <label for="relation" class="form-label">Relation to Patient</label>
                                    <select class="form-select" id="relation" name="relation" required>
                                        <option value="">Select relation</option>
                                        <option value="self">Self</option>
                                        <option value="family">Family Member</option>
                                        <option value="hospital">Hospital Staff</option>
                                        <option value="doctor">Doctor</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col col-md-6">
                                <div class="form-group">
                                    <label for="request_email" class="form-label">Email Address</label>
                                    <input type="email" class="form-control" id="request_email" name="email" required>
                                </div>
                            </div>
                            <div class="col col-md-6">
                                <div class="form-group">
                                    <label for="request_phone" class="form-label">Phone Number</label>
                                    <input type="tel" class="form-control" id="request_phone" name="phone" required>
                                </div>
                            </div>
                        </div>
                        
                        <h3 class="text-xl font-bold mb-4 mt-4">Blood Request Details</h3>
                        <div class="row">
                            <div class="col col-md-6">
                                <div class="form-group">
                                    <label for="request_blood_type" class="form-label">Blood Type Needed</label>
                                    <select class="form-select" id="request_blood_type" name="blood_type" required>
                                        <option value="">Select blood type</option>
                                        <option value="A+">A+</option>
                                        <option value="A-">A-</option>
                                        <option value="B+">B+</option>
                                        <option value="B-">B-</option>
                                        <option value="AB+">AB+</option>
                                        <option value="AB-">AB-</option>
                                        <option value="O+">O+</option>
                                        <option value="O-">O-</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col col-md-6">
                                <div class="form-group">
                                    <label for="units" class="form-label">Units Needed</label>
                                    <input type="number" class="form-control" id="units" name="units" min="1" max="10" value="1" required>
                                </div>
                            </div>
                            <div class="col col-md-6">
                                <div class="form-group">
                                    <label for="hospital_name" class="form-label">Hospital/Medical Facility</label>
                                    <input type="text" class="form-control" id="hospital_name" name="hospital_name" required>
                                </div>
                            </div>
                            <div class="col col-md-6">
                                <div class="form-group">
                                    <label for="needed_by_date" class="form-label">Needed By (Date)</label>
                                    <input type="date" class="form-control" id="needed_by_date" name="needed_by_date" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="medical_reason" class="form-label">Medical Reason</label>
                            <textarea class="form-control form-textarea" id="medical_reason" name="medical_reason" rows="3" placeholder="Explain the medical condition requiring blood" required></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label for="doctor_info" class="form-label">Doctor's Name & Contact Information</label>
                            <textarea class="form-control form-textarea" id="doctor_info" name="doctor_info" rows="2" placeholder="Doctor's name, hospital, and contact details" required></textarea>
                        </div>
                        
                        <div class="form-check mb-4">
                            <input type="checkbox" class="form-check-input" id="verify" name="verify" required>
                            <label class="form-label" for="verify">
                                I verify that all the information provided is accurate and complete to the best of my knowledge.
                            </label>
                        </div>
                        
                        <button type="submit" name="request_submit" class="btn btn-primary btn-block">Submit Blood Request</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Events Section -->
    <section id="events" class="section">
        <div class="container">
            <div class="section-title">
                <h2>Upcoming Blood Drives</h2>
                <div class="section-divider"></div>
                <p class="text-lg text-gray-700">
                    Join us at one of our upcoming community blood drives. Walk-ins are welcome, but appointments are recommended.
                </p>
            </div>
            
            <div class="row mb-5">
                <?php
                // Get events from database
                $sql = "SELECT * FROM events ORDER BY date";
                $result = $conn->query($sql);
                
                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        ?>
                        <div class="col col-md-6 col-lg-4">
                            <div class="event-card card">
                                <div class="card-header">
                                    <span class="format-date"><?php echo $row['date']; ?></span> • <?php echo $row['time']; ?>
                                </div>
                                <div class="card-body">
                                    <h3 class="card-title"><?php echo $row['title']; ?></h3>
                                    <p><?php echo $row['address']; ?></p>
                                    <div class="event-info d-flex align-items-center text-gray-600">
                                        <i class="fas fa-map-marker-alt mr-2"></i>
                                        <span><?php echo $row['location']; ?></span>
                                    </div>
                                    <p class="mb-4"><?php echo $row['description']; ?></p>
                                    <a href="#appointment" class="btn btn-primary">Schedule Appointment</a>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    ?>
                    <div class="col text-center py-8">
                        <p>No upcoming blood drives at this time. Please check back later.</p>
                    </div>
                    <?php
                }
                ?>
            </div>
            
            <div class="mx-auto" style="max-width: 800px;">
                <h3 class="text-2xl font-bold mb-6 text-center">Host a Blood Drive</h3>
                <div class="card">
                    <div class="card-body">
                        <p class="text-gray-700 mb-6">
                            Hosting a blood drive at your workplace, school, place of worship, or community organization is a great way to bring people together for a life-saving cause. Our team will work with you to organize a successful event.
                        </p>
                        <div class="row">
                            <div class="col col-md-6 mb-4">
                                <h4 class="font-bold text-lg mb-3">We Provide:</h4>
                                <ul class="space-y-2">
                                    <li class="icon-text">
                                        <i class="fas fa-check text-primary"></i>
                                        <span>Planning assistance and coordination</span>
                                    </li>
                                    <li class="icon-text">
                                        <i class="fas fa-check text-primary"></i>
                                        <span>Professional medical staff and equipment</span>
                                    </li>
                                    <li class="icon-text">
                                        <i class="fas fa-check text-primary"></i>
                                        <span>Promotional materials and recruitment tools</span>
                                    </li>
                                    <li class="icon-text">
                                        <i class="fas fa-check text-primary"></i>
                                        <span>Post-drive results and impact report</span>
                                    </li>
                                </ul>
                            </div>
                            <div class="col col-md-6">
                                <h4 class="font-bold text-lg mb-3">Requirements:</h4>
                                <ul class="space-y-2">
                                    <li class="icon-text">
                                        <i class="fas fa-check text-primary"></i>
                                        <span>Indoor space of at least 500 square feet</span>
                                    </li>
                                    <li class="icon-text">
                                        <i class="fas fa-check text-primary"></i>
                                        <span>Commitment to recruit at least 25 potential donors</span>
                                    </li>
                                    <li class="icon-text">
                                        <i class="fas fa-check text-primary"></i>
                                        <span>On-site coordinator to work with our team</span>
                                    </li>
                                    <li class="icon-text">
                                        <i class="fas fa-check text-primary"></i>
                                        <span>4-hour minimum time commitment</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="mt-4 text-center">
                            <a href="#contact" class="btn btn-primary">Host a Blood Drive</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="section bg-gray-100">
        <div class="container">
            <div class="section-title">
                <h2>Testimonials</h2>
                <div class="section-divider"></div>
                <p class="text-lg text-gray-700">
                    Read stories from blood recipients and donors about how blood donation has impacted their lives.
                </p>
            </div>
            
            <div class="row">
                <?php
                // Get testimonials from database
                $sql = "SELECT * FROM testimonials";
                $result = $conn->query($sql);
                
                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        ?>
                        <div class="col col-md-6 col-lg-4">
                            <div class="testimonial-card card">
                                <div class="testimonial-header">
                                    <img 
                                        src="<?php echo $row['avatar_url']; ?>" 
                                        alt="<?php echo $row['name']; ?>" 
                                        class="testimonial-img" 
                                    />
                                    <div class="testimonial-meta">
                                        <h4><?php echo $row['name']; ?></h4>
                                        <p><?php echo $row['role']; ?></p>
                                    </div>
                                </div>
                                <div class="testimonial-quote">
                                    <p>"<?php echo $row['content']; ?>"</p>
                                </div>
                                <div class="text-primary mt-3">
                                    <i class="fas fa-quote-right"></i>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    ?>
                    <div class="col text-center py-8">
                        <p>No testimonials available</p>
                    </div>
                    <?php
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Educational Resources Section -->
    <section class="section">
        <div class="container">
            <div class="section-title">
                <h2>Educational Resources</h2>
                <div class="section-divider"></div>
                <p class="text-lg text-gray-700">
                    Learn more about blood donation, blood types, and how your contribution helps save lives.
                </p>
            </div>
            
            <div class="row mb-5">
                <?php
                // Get blog posts from database
                $sql = "SELECT * FROM blog_posts ORDER BY date DESC";
                $result = $conn->query($sql);
                
                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        ?>
                        <div class="col col-md-6 col-lg-4">
                            <div class="blog-card card">
                                <img 
                                    src="<?php echo $row['image_url']; ?>" 
                                    alt="<?php echo $row['title']; ?>" 
                                    class="blog-img" 
                                />
                                <div class="card-body">
                                    <h3 class="card-title"><?php echo $row['title']; ?></h3>
                                    <p class="blog-meta format-date"><?php echo $row['date']; ?></p>
                                    <p class="blog-excerpt">
                                        <?php echo $row['excerpt']; ?>
                                    </p>
                                    <a href="blog.php?slug=<?php echo $row['slug']; ?>" class="read-more text-primary">
                                        Read More
                                        <i class="fas fa-arrow-right ml-2"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    ?>
                    <div class="col text-center py-8">
                        <p>No blog posts available</p>
                    </div>
                    <?php
                }
                ?>
            </div>
            
            <div class="mx-auto" style="max-width: 800px;">
                <h3 class="text-2xl font-bold mb-6 text-center">Frequently Asked Questions</h3>
                <div class="card">
                    <div class="card-body">
                        <div class="space-y-6">
                            <?php
                            // Get FAQs from database
                            $sql = "SELECT * FROM faqs ORDER BY `order`";
                            $result = $conn->query($sql);
                            
                            if ($result && $result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    ?>
                                    <div class="faq-item">
                                        <h4 class="faq-question"><?php echo $row['question']; ?></h4>
                                        <p class="faq-answer"><?php echo $row['answer']; ?></p>
                                    </div>
                                    <?php
                                }
                            } else {
                                ?>
                                <div class="text-center py-4">
                                    <p>No FAQs available</p>
                                </div>
                                <?php
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="section bg-gray-100">
        <div class="container">
            <div class="section-title">
                <h2>Contact Us</h2>
                <div class="section-divider"></div>
                <p class="text-lg text-gray-700">
                    Have questions or need more information? We're here to help. Reach out to us through any of the following channels.
                </p>
            </div>
            
            <div class="row">
                <div class="col col-lg-6 mb-4">
                    <div class="card mb-8">
                        <div class="card-body">
                            <h3 class="text-xl font-bold mb-6">Get in Touch</h3>
                            
                            <div class="space-y-4">
                                <div class="contact-info-item">
                                    <i class="fas fa-map-marker-alt contact-icon"></i>
                                    <div class="contact-details">
                                        <h4 class="font-bold mb-1">Main Center Address</h4>
                                        <p class="text-gray-700">Manipal Institute of Technology,<br> 
                                         Manipal,Karnataka ,Udupi-574148.</p>
                                    </div>
                                </div>
                                
                                <div class="contact-info-item">
                                    <i class="fas fa-phone-alt contact-icon"></i>
                                    <div class="contact-details">
                                        <h4 class="font-bold mb-1">Phone Numbers</h4>
                                        <p class="text-gray-700">Main: (555) 123-4567<br>Emergency: (555) 987-6543<br>Manager:+91 9008424063</p>
                                    </div>
                                </div>
                                
                                <div class="contact-info-item">
                                    <i class="fas fa-envelope contact-icon"></i>
                                    <div class="contact-details">
                                        <h4 class="font-bold mb-1">Email Addresses</h4>
                                        <p class="text-gray-700">General Inquiries: bloodbanksupport@lifeflow.org<br>Donation Support: donate@lifeflow.org</p>
                                    </div>
                                </div>
                                
                                <div class="contact-info-item">
                                    <i class="fas fa-clock contact-icon"></i>
                                    <div class="contact-details">
                                        <h4 class="font-bold mb-1">Operating Hours</h4>
                                        <p class="text-gray-700">Monday - Friday: 8:00 AM - 6:00 PM<br>Saturday: 9:00 AM - 3:00 PM<br>Sunday: Closed</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card">
                        <div class="card-body">
                            <h3 class="text-xl font-bold mb-4">Connect With Us</h3>
                            <div class="social-links">
                                <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                                <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                                <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                                <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                                <a href="#" class="social-link"><i class="fab fa-youtube"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col col-lg-6">
                    <div class="card">
                        <div class="card-body">
                            <h3 class="text-xl font-bold mb-6">Send Us a Message</h3>
                            
                            <?php
                            // Process form submission
                            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_submit'])) {
                                $name = clean_input($_POST['contact_name']);
                                $email = clean_input($_POST['contact_email']);
                                $phone = clean_input($_POST['contact_phone']);
                                $subject = clean_input($_POST['subject']);
                                $message = clean_input($_POST['message']);
                                
                                // Validate data
                                $errors = [];
                                
                                if (empty($name)) {
                                    $errors[] = "Full name is required";
                                }
                                
                                if (empty($email)) {
                                    $errors[] = "Email is required";
                                } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                                    $errors[] = "Invalid email format";
                                }
                                
                                if (empty($subject)) {
                                    $errors[] = "Subject is required";
                                }
                                
                                if (empty($message)) {
                                    $errors[] = "Message is required";
                                }
                                
                                // If no errors, insert into database
                                if (empty($errors)) {
                                    $sql = "INSERT INTO contact_messages (name, email, phone, subject, message) 
                                            VALUES (?, ?, ?, ?, ?)";
                                            
                                    $stmt = $conn->prepare($sql);
                                    $stmt->bind_param("sssss", $name, $email, $phone, $subject, $message);
                                    
                                    if ($stmt->execute()) {
                                        echo '<div class="alert alert-success mb-4">Your message has been sent successfully. We will get back to you shortly.</div>';
                                    } else {
                                        echo '<div class="alert alert-danger mb-4">Error: ' . $conn->error . '</div>';
                                    }
                                    
                                    $stmt->close();
                                } else {
                                    echo '<div class="alert alert-danger mb-4">';
                                    echo '<strong>Please fix the following errors:</strong>';
                                    echo '<ul>';
                                    foreach ($errors as $error) {
                                        echo '<li>' . $error . '</li>';
                                    }
                                    echo '</ul>';
                                    echo '</div>';
                                }
                            }
                            ?>
                            
                            <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']) . '#contact'; ?>" method="POST" id="contact-form">
                                <div class="row">
                                    <div class="col col-md-6">
                                        <div class="form-group">
                                            <label for="contact_name" class="form-label">Full Name</label>
                                            <input type="text" class="form-control" id="contact_name" name="contact_name" required>
                                        </div>
                                    </div>
                                    <div class="col col-md-6">
                                        <div class="form-group">
                                            <label for="contact_email" class="form-label">Email Address</label>
                                            <input type="email" class="form-control" id="contact_email" name="contact_email" required>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label for="contact_phone" class="form-label">Phone Number (optional)</label>
                                    <input type="tel" class="form-control" id="contact_phone" name="contact_phone">
                                </div>
                                
                                <div class="form-group">
                                    <label for="subject" class="form-label">Subject</label>
                                    <select class="form-select" id="subject" name="subject" required>
                                        <option value="">Select a subject</option>
                                        <option value="inquiry">General Inquiry</option>
                                        <option value="donation">Donation Questions</option>
                                        <option value="appointment">Appointment Help</option>
                                        <option value="blood-drive">Host a Blood Drive</option>
                                        <option value="feedback">Feedback</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label for="message" class="form-label">Message</label>
                                    <textarea class="form-control form-textarea" id="message" name="message" rows="5" required></textarea>
                                </div>
                                
                                <button type="submit" name="contact_submit" class="btn btn-primary btn-block">Send Message</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php
// Close the database connection
$conn->close();

// Include footer
include 'includes/footer.php';
?>
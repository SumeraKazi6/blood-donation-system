-- Create database if not exists
CREATE DATABASE IF NOT EXISTS bloodbank;

-- Use the bloodbank database
USE bloodbank;

-- Blood Types table
CREATE TABLE IF NOT EXISTS blood_types (
    id INT AUTO_INCREMENT PRIMARY KEY,
    type VARCHAR(5) NOT NULL,
    status VARCHAR(20) NOT NULL,
    needed BOOLEAN NOT NULL DEFAULT FALSE,
    urgently_needed BOOLEAN NOT NULL DEFAULT FALSE,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Appointments table
CREATE TABLE IF NOT EXISTS appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    blood_type VARCHAR(5),
    date DATE NOT NULL,
    time VARCHAR(10) NOT NULL,
    comments TEXT,
    status VARCHAR(20) NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Blood Requests table
CREATE TABLE IF NOT EXISTS blood_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    relation VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    blood_type VARCHAR(5) NOT NULL,
    units INT NOT NULL,
    hospital_name VARCHAR(100) NOT NULL,
    needed_by_date DATE NOT NULL,
    medical_reason TEXT NOT NULL,
    doctor_info TEXT NOT NULL,
    verify BOOLEAN NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Events table
CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    date DATE NOT NULL,
    time VARCHAR(100) NOT NULL,
    address VARCHAR(255) NOT NULL,
    location VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Testimonials table
CREATE TABLE IF NOT EXISTS testimonials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    role VARCHAR(100) NOT NULL,
    content TEXT NOT NULL,
    avatar_url VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Blog Posts table
CREATE TABLE IF NOT EXISTS blog_posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    date DATE NOT NULL,
    excerpt TEXT NOT NULL,
    content TEXT NOT NULL,
    image_url VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- FAQs table
CREATE TABLE IF NOT EXISTS faqs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    question VARCHAR(255) NOT NULL,
    answer TEXT NOT NULL,
    `order` INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Contact Messages table
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    subject VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    is_read BOOLEAN NOT NULL DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample data for blood types
INSERT INTO blood_types (type, status, needed, urgently_needed) VALUES
('A+', 'Moderate', TRUE, FALSE),
('O+', 'Low', TRUE, TRUE),
('B+', 'Good', FALSE, FALSE),
('AB+', 'Good', FALSE, FALSE),
('A-', 'Moderate', TRUE, FALSE),
('O-', 'Low', TRUE, TRUE),
('B-', 'Moderate', TRUE, FALSE),
('AB-', 'Good', FALSE, FALSE);

-- Insert sample data for events
INSERT INTO events (title, date, time, address, location, description) VALUES
('City Hall Blood Drive', '2023-06-15', '9:00 AM - 3:00 PM', '123 Main Street, Downtown', 'City Hall, Conference Room A', 'Join us for our quarterly blood drive at City Hall. All donors will receive a free t-shirt and refreshments.'),
('Central University Drive', '2023-06-22', '10:00 AM - 4:00 PM', '456 University Ave', 'Student Union Building', 'Were partnering with Central University for a campus-wide blood drive. Students who donate will receive community service hours.'),
('Community Center Drive', '2023-07-05', '8:00 AM - 2:00 PM', '789 Park Lane', 'Westside Community Center', 'Our monthly blood drive at the community center. Free health screenings will also be available for all donors.');

-- Insert sample data for testimonials
INSERT INTO testimonials (name, role, content, avatar_url) VALUES
('Sarah J.', 'Blood Recipient', 'After my accident, I needed multiple blood transfusions. I wouldnt be here today without the generosity of blood donors. They truly saved my life, and Im forever grateful.', 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&h=100'),
('Robert T.', 'Regular Donor', 'Ive been donating blood for over 20 years now. Its such a simple thing to do, but knowing each donation can help save up to three lives makes it incredibly rewarding.', 'https://images.unsplash.com/photo-1552058544-f2b08422138a?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&h=100'),
('Maria L.', 'Mother of Recipient', 'When my daughter was born with complications, she needed blood immediately. The fact that it was readily available when we needed it most is something Ill never take for granted.', 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&h=100');

-- Insert sample data for blog posts
INSERT INTO blog_posts (title, slug, date, excerpt, content, image_url) VALUES
('Understanding Blood Types', 'understanding-blood-types', '2023-05-15', 'Learn about the different blood types, compatibility, and why certain types are more in demand than others.', 'Lorem ipsum dolor sit amet...', 'https://pixabay.com/get/g6545875b98cbe7f18e23961ad5e49782e8d45afb2de05acf23aa76250d7467b5e8ab61170e4e55bb3689a888e1e85a204de59727a423da5f928a39bcde9b5726_1280.jpg'),
('The Journey of Donated Blood', 'journey-of-donated-blood', '2023-04-28', 'Follow the journey of blood from donation to transfusion and learn about the testing and processing involved.', 'Lorem ipsum dolor sit amet...', 'https://images.unsplash.com/photo-1530026186672-2cd00ffc50fe?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&h=400'),
('Common Myths About Blood Donation', 'myths-about-blood-donation', '2023-04-10', 'Debunking common misconceptions about blood donation that may prevent people from donating.', 'Lorem ipsum dolor sit amet...', 'https://pixabay.com/get/g1bd9e73cd038b118628f609d71d976625c94248f7642128bc215a8c736555b351f0781427e9a11cc2a4de095d08d6c77dd971205a04e4f214631a47986f72730_1280.jpg');

-- Insert sample data for FAQs
INSERT INTO faqs (question, answer, `order`) VALUES
('How often can I donate blood?', 'Whole blood donors can donate every 56 days (8 weeks). Platelet donors can give every 7 days up to 24 times per year. Plasma donors can donate every 28 days up to 13 times per year.', 1),
('Does donating blood hurt?', 'Most donors report feeling only a brief pinch when the needle is inserted. The actual blood donation is relatively painless, and our staff is trained to make the experience as comfortable as possible.', 2),
('How long does a blood donation take?', 'The entire process takes about an hour, with the actual blood donation taking only about 8-10 minutes. The rest of the time is spent on registration, health screening, and post-donation refreshments.', 3),
('What happens to my blood after donation?', 'After collection, your blood is processed, tested for infectious diseases, and separated into components (red cells, platelets, plasma). These components are then distributed to hospitals for transfusion to patients in need.', 4),
('Can I donate if I have a medical condition?', 'It depends on the condition. Some medical conditions may disqualify you permanently, while others may result in temporary deferrals. Our medical staff will evaluate your eligibility during the health screening.', 5);



ALTER TABLE blood_requests ADD COLUMN status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending';

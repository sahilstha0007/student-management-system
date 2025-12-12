USE `sms_db`;

-- Add more sample students
INSERT INTO `students` (`name`, `email`, `phone`, `department`, `address`, `notes`) VALUES
('William Moore', 'william.moore@example.com', '+1 (555) 901-2345', 'Computer Science', '123 Tech Street, San Francisco, CA', 'Excellent programming skills'),
('Patricia Harris', 'patricia.harris@example.com', '+1 (555) 012-3456', 'Electrical Engineering', '456 Circuit Ave, Boston, MA', 'Interested in renewable energy'),
('Christopher Martin', 'christopher.martin@example.com', '+1 (555) 123-4567', 'Business Administration', '789 Business Blvd, New York, NY', 'Entrepreneurship focus'),
('Barbara Thompson', 'barbara.thompson@example.com', '+1 (555) 234-5678', 'Mechanical Engineering', '321 Gear Lane, Detroit, MI', 'CAD design specialist'),
('Daniel Garcia', 'daniel.garcia@example.com', '+1 (555) 345-6789', 'Physics', '654 Quantum Road, Chicago, IL', 'Research assistant'),
('Susan Martinez', 'susan.martinez@example.com', '+1 (555) 456-7890', 'Mathematics', '987 Calculus Ct, Austin, TX', 'Tutoring experience'),
('Paul Robinson', 'paul.robinson@example.com', '+1 (555) 567-8901', 'Chemistry', '147 Molecule Way, Houston, TX', 'Lab assistant'),
('Karen Clark', 'karen.clark@example.com', '+1 (555) 678-9012', 'Biology', '258 DNA Drive, San Diego, CA', 'Pre-med student'),
('Mark Rodriguez', 'mark.rodriguez@example.com', '+1 (555) 789-0123', 'Computer Science', '369 Binary Blvd, Seattle, WA', 'Web development focus'),
('Nancy Lewis', 'nancy.lewis@example.com', '+1 (555) 890-1234', 'Psychology', '741 Mind St, Portland, OR', 'Clinical psychology interest');

-- Generate API key for admin user
UPDATE `users` SET `api_key` = SHA2(CONCAT('admin', NOW(), RAND()), 256) WHERE `email` = 'admin@sms.local';

-- Add some login attempts for testing rate limiting
INSERT INTO `login_attempts` (`ip_address`, `username`, `success`) VALUES
('192.168.1.100', 'test@example.com', 0),
('192.168.1.100', 'test@example.com', 0),
('192.168.1.100', 'test@example.com', 0),
('192.168.1.101', 'admin@sms.local', 1),
('192.168.1.102', 'user@example.com', 0);

-- Update some students with additional information
UPDATE `students` SET
    `address` = '123 Main Street, Anytown, USA',
    `notes` = 'Honors student'
WHERE `email` IN ('john.smith@example.com', 'jane.doe@example.com');

UPDATE `students` SET
    `address` = '456 Oak Avenue, Somewhere, USA',
    `notes` = 'International student'
WHERE `email` = 'robert.johnson@example.com';

-- Create a sample report of student count by department
SELECT
    department,
    COUNT(*) as student_count,
    GROUP_CONCAT(name ORDER BY name SEPARATOR ', ') as students
FROM `students`
GROUP BY department
ORDER BY student_count DESC;

USE `sms_db`;

-- Sample students with password 'Student@123'
INSERT INTO `students` (`name`, `email`, `password`, `phone`, `department`, `address`, `notes`) VALUES
('William Moore', 'william.moore@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+1 (555) 901-2345', 'Computer Science', '123 Tech Street', 'Excellent coder'),
('Patricia Harris', 'patricia.harris@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+1 (555) 012-3456', 'Electrical Engineering', '456 Circuit Ave', 'Renewable energy fan'),
('Christopher Martin', 'christopher.martin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+1 (555) 123-4567', 'Business Administration', '789 Business Blvd', 'Entrepreneur'),
('Barbara Thompson', 'barbara.thompson@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+1 (555) 234-5678', 'Mechanical Engineering', '321 Gear Lane', 'CAD specialist'),
('Daniel Garcia', 'daniel.garcia@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+1 (555) 345-6789', 'Physics', '654 Quantum Road', 'Research assistant'),
('Susan Martinez', 'susan.martinez@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+1 (555) 456-7890', 'Mathematics', '987 Calculus Ct', 'Tutor');

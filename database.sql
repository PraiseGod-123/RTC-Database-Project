-- Create database if it doesn't exist
CREATE DATABASE IF NOT EXISTS RTCPROJECT;
USE RTCPROJECT;

-- 1. Users - Add password field for authentication
CREATE TABLE Users (
  user_id INT PRIMARY KEY AUTO_INCREMENT,
  firstName VARCHAR(100),
  lastName VARCHAR(100),
  email VARCHAR(100) UNIQUE,
  phone VARCHAR(20),
  bio TEXT;
  password VARCHAR(255), -- Added for authentication
  profile_picture VARCHAR(255) DEFAULT 'default.jpg', -- Added for profile images
  user_role ENUM('Mentor', 'Mentee', 'Admin'),
  career_level ENUM('undergraduate','early_career', 'senior'),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, -- Added creation timestamp
  last_login TIMESTAMP NULL -- Added for tracking logins
);

-- 2. Affinity Groups (unchanged)
CREATE TABLE AffinityGroups (
  group_id INT PRIMARY KEY AUTO_INCREMENT,
  group_name VARCHAR(100) NOT NULL,
  aff_description TEXT,
  meeting_schedule VARCHAR(255)
);

-- 3. User-Affinity Group Membership (unchanged)
CREATE TABLE UserAffinityRegistration (
  registration_id INT PRIMARY KEY AUTO_INCREMENT,
  user_id INT NOT NULL,
  affinity_id INT NOT NULL,
  registration_ts TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES Users(user_id),
  FOREIGN KEY (affinity_id) REFERENCES AffinityGroups(group_id) ON DELETE CASCADE,
  UNIQUE (user_id, affinity_id)  -- unique constraint to prevent duplicate registrations	
);

-- 4. Mentors (unchanged)
CREATE TABLE Mentors (
  user_id INT PRIMARY KEY,
  years_of_experience INT,
  bio TEXT,
  FOREIGN KEY (user_id) REFERENCES Users(user_id)
);

-- 5. Mentees (unchanged)
CREATE TABLE Mentees (
  user_id INT PRIMARY KEY,
  learning_goal VARCHAR(200),
  FOREIGN KEY (user_id) REFERENCES Users(user_id)
);

-- 6. Skills (unchanged)
CREATE TABLE Skills (
  skill_id INT PRIMARY KEY AUTO_INCREMENT,
  skill_name VARCHAR(50) UNIQUE NOT NULL
);

-- 7. User Skills (add skill level for better matching)
CREATE TABLE UserSkills (
  user_id INT,
  skill_id INT,
  skill_level ENUM('beginner', 'intermediate', 'advanced', 'expert') DEFAULT 'beginner', -- Added skill level
  PRIMARY KEY (user_id, skill_id),
  FOREIGN KEY (user_id) REFERENCES Users(user_id),
  FOREIGN KEY (skill_id) REFERENCES Skills(skill_id)
);

-- 8. Events - Enhance with additional fields for better event management
CREATE TABLE Events (
  event_id INT PRIMARY KEY AUTO_INCREMENT,
  title VARCHAR(100) NOT NULL,
  event_date DATETIME,
  event_description TEXT,
  location VARCHAR(255), -- Added location
  category ENUM('tech', 'workshop', 'conference', 'networking'), -- Added category
  image VARCHAR(255) DEFAULT 'event-default.jpg', -- Added event image
  max_participants INT, -- Optional max participants
  created_by INT, -- Added event creator
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, -- Event creation date
  FOREIGN KEY (created_by) REFERENCES Users(user_id)
);

-- 9. Event Registrations - Add status field
CREATE TABLE EventRegistrations (
  registration_id INT PRIMARY KEY AUTO_INCREMENT,
  event_id INT,
  user_id INT,
  registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP, -- Added registration date
  additional_info TEXT,
  status ENUM('registered', 'attended', 'cancelled') DEFAULT 'registered', -- Added status
  FOREIGN KEY (event_id) REFERENCES Events(event_id),
  FOREIGN KEY (user_id) REFERENCES Users(user_id)
);

-- 10. Mentorship Matches - Add status and end date for better tracking
CREATE TABLE MentorshipMatches (
  match_id INT PRIMARY KEY AUTO_INCREMENT,
  mentor_id INT,
  mentee_id INT,
  match_date DATE,
  status ENUM('pending', 'active', 'completed', 'declined') DEFAULT 'pending', -- Added status
  end_date DATE, -- Added end date for completed mentorships
  FOREIGN KEY (mentor_id) REFERENCES Mentors(user_id),
  FOREIGN KEY (mentee_id) REFERENCES Mentees(user_id)
);

-- 11. Opportunities (unchanged)
CREATE TABLE Opportunities (
  opportunity_id INT PRIMARY KEY AUTO_INCREMENT,
  title VARCHAR(255) NOT NULL,
  description TEXT,
  type VARCHAR(100) NOT NULL, 
  deadline DATE,
  link VARCHAR(255) NOT NULL,
  posted_by_user_id INT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, -- Added creation date
  FOREIGN KEY (posted_by_user_id) REFERENCES Users(user_id)
);

-- 12. User Applications for opportunities (unchanged)
CREATE TABLE UserApplications (
  user_id INT,
  opportunity_id INT,
  application_date DATE,
  status ENUM('applied', 'accepted', 'rejected') default 'applied',
  PRIMARY KEY (user_id, opportunity_id),
  FOREIGN KEY (user_id) REFERENCES Users(user_id),
  FOREIGN KEY (opportunity_id) REFERENCES Opportunities(opportunity_id)
);

-- 13. Resources (unchanged)
CREATE TABLE Resources (
  resource_id INT PRIMARY KEY AUTO_INCREMENT,
  title VARCHAR(100) NOT NULL,
  link VARCHAR(255) NOT NULL,
  type ENUM('course', 'article', 'video') NOT NULL,
  uploaded_by_user_id INT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, -- Added creation date
  FOREIGN KEY (uploaded_by_user_id) REFERENCES Users(user_id)
);

-- 14. Messages - Added for communication between users
CREATE TABLE Messages (
  message_id INT PRIMARY KEY AUTO_INCREMENT,
  sender_id INT,
  receiver_id INT,
  message_text TEXT NOT NULL,
  is_read BOOLEAN DEFAULT FALSE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (sender_id) REFERENCES Users(user_id),
  FOREIGN KEY (receiver_id) REFERENCES Users(user_id)
);

-- Sample Data Insertions (using your original data)

INSERT INTO Users (firstName, lastName, email, password, user_role, career_level) VALUES
('Kwame', 'Mensah', 'kwame.mensah@example.com', '$2y$10$NKmXxUPGAXSJEkwwvVs.8e1BpCuBBZXCKEQnqpKK0YY7.aVCXTlI2', 'Mentor', 'senior'),
('Amina', 'Yusuf', 'amina.yusuf@example.com', '$2y$10$NKmXxUPGAXSJEkwwvVs.8e1BpCuBBZXCKEQnqpKK0YY7.aVCXTlI2', 'Mentee', 'undergraduate'),
('Tunde', 'Okafor', 'tunde.okafor@example.com', '$2y$10$NKmXxUPGAXSJEkwwvVs.8e1BpCuBBZXCKEQnqpKK0YY7.aVCXTlI2', 'Mentor', 'early_career'),
('Zanele', 'Dlamini', 'zanele.dlamini@example.com', '$2y$10$NKmXxUPGAXSJEkwwvVs.8e1BpCuBBZXCKEQnqpKK0YY7.aVCXTlI2', 'Mentee', 'undergraduate'),
('Joseph', 'Owusu', 'joseph.owusu@example.com', '$2y$10$NKmXxUPGAXSJEkwwvVs.8e1BpCuBBZXCKEQnqpKK0YY7.aVCXTlI2', 'Mentor', 'senior'),
('Fatou', 'Bayo', 'fatou.bayo@example.com', '$2y$10$NKmXxUPGAXSJEkwwvVs.8e1BpCuBBZXCKEQnqpKK0YY7.aVCXTlI2', 'Mentee', 'undergraduate'),
('Brian', 'Odhiambo', 'brian.odhiambo@example.com', '$2y$10$NKmXxUPGAXSJEkwwvVs.8e1BpCuBBZXCKEQnqpKK0YY7.aVCXTlI2', 'Mentor', 'senior'),
('Linda', 'Chisom', 'linda.chisom@example.com', '$2y$10$NKmXxUPGAXSJEkwwvVs.8e1BpCuBBZXCKEQnqpKK0YY7.aVCXTlI2', 'Mentee', 'early_career'),
('Mohammed', 'Diallo', 'mohammed.diallo@example.com', '$2y$10$NKmXxUPGAXSJEkwwvVs.8e1BpCuBBZXCKEQnqpKK0YY7.aVCXTlI2', 'Mentor', 'senior'),
('Akua', 'Serwaa', 'akua.serwaa@example.com', '$2y$10$NKmXxUPGAXSJEkwwvVs.8e1BpCuBBZXCKEQnqpKK0YY7.aVCXTlI2', 'Mentee', 'undergraduate'),
('Chinedu', 'Eze', 'chinedu.eze@example.com', '$2y$10$NKmXxUPGAXSJEkwwvVs.8e1BpCuBBZXCKEQnqpKK0YY7.aVCXTlI2', 'Mentor', 'early_career'),
('Lerato', 'Mokoena', 'lerato.mokoena@example.com', '$2y$10$NKmXxUPGAXSJEkwwvVs.8e1BpCuBBZXCKEQnqpKK0YY7.aVCXTlI2', 'Mentee', 'undergraduate'),
('Said', 'Hassan', 'said.hassan@example.com', '$2y$10$NKmXxUPGAXSJEkwwvVs.8e1BpCuBBZXCKEQnqpKK0YY7.aVCXTlI2', 'Mentor', 'senior'),
('Nadia', 'Muthoni', 'nadia.muthoni@example.com', '$2y$10$NKmXxUPGAXSJEkwwvVs.8e1BpCuBBZXCKEQnqpKK0YY7.aVCXTlI2', 'Mentee', 'early_career'),
('Samuel', 'Tekle', 'samuel.tekle@example.com', '$2y$10$NKmXxUPGAXSJEkwwvVs.8e1BpCuBBZXCKEQnqpKK0YY7.aVCXTlI2', 'Mentor', 'senior')
;

-- Add Admin user
INSERT INTO Users (firstName, lastName, email, password, user_role, career_level) VALUES
('Admin', 'User', 'admin@rtc.com', '$2y$10$NKmXxUPGAXSJEkwwvVs.8e1BpCuBBZXCKEQnqpKK0YY7.aVCXTlI2', 'Admin', 'senior');

-- The rest of your original data inserts
-- Mentors
INSERT INTO Mentors (user_id, years_of_experience, bio) VALUES
(1, 10, 'Passionate about leadership and startups.'),
(3, 7, 'Software engineer and tech speaker.'),
(5, 12, 'Senior business strategist.'),
(7, 15, 'Cloud computing and cybersecurity expert.'),
(9, 8, 'Blockchain developer.'),
(11, 6, 'Mobile apps developer.'),
(13, 9, 'Agile coach and team leader.'),
(15, 10, 'Data science and AI researcher.');

-- Mentees
INSERT INTO Mentees (user_id, learning_goal) VALUES
(2, 'learn leadership skills'),
(4, 'improve programming skills'),
(6, 'gain business analysis experience'),
(8, 'learn cybersecurity fundamentals'),
(10, 'understand blockchain basics'),
(12, 'build mobile apps'),
(14, 'master agile methodologies');

INSERT INTO Skills (skill_name) VALUES
('Leadership'),
('Software Development'),
('Business Strategy'),
('Cybersecurity'),
('Blockchain Development'),
('Mobile App Development'),
('Agile Methodologies'),
('Cloud Computing'),
('Public Speaking'),
('Data Science'),
('AI and Machine Learning'),
('Financial Analysis'),
('Marketing'),
('Project Management'),
('UI/UX Design');

-- Update UserSkills to include skill level
INSERT INTO UserSkills (user_id, skill_id, skill_level) VALUES
(1, 1, 'advanced'),
(3, 2, 'advanced'),
(5, 3, 'expert'),
(7, 4, 'expert'),
(9, 5, 'advanced'),
(11, 6, 'intermediate'),
(13, 7, 'advanced'),
(15, 10, 'expert'),
(1, 9, 'advanced'),
(7, 8, 'expert'),
(15, 11, 'expert');

INSERT INTO AffinityGroups (group_name, aff_description) VALUES
('Women in Tech Africa', 'Empowering women in technology.'),
('Tech Innovators Ghana', 'Community for tech innovation.'),
('African Data Scientists', 'Network for data scientists.'),
('Future Entrepreneurs Nigeria', 'Startup founders and mentors.'),
('AI Researchers Kenya', 'Community for AI enthusiasts.'),
('Blockchain Hub Africa', 'Blockchain learning and development.'),
('Cybersecurity Warriors', 'Cyber defense learning community.'),
('Public Speaking Network', 'Building presentation skills.'),
('Young Business Leaders', 'Leadership and business skills.'),
('Mobile Developers Forum', 'Android and iOS developers.'),
('UI/UX Creators Africa', 'Design and creativity enthusiasts.'),
('Agile Africa', 'Scrum and agile methodologies.'),
('Marketing Gurus Africa', 'Learning marketing techniques.'),
('Finance Leaders Africa', 'Financial analysis and investment learning.'),
('Cloud Computing Experts', 'Networking for cloud professionals.');

INSERT INTO UserAffinityRegistration (user_id, affinity_id) VALUES
(1, 2),
(2, 1),
(3, 2),
(4, 1),
(5, 3),
(6, 4),
(7, 6),
(8, 7),
(9, 5),
(10, 5),
(1, 9),  -- multiple groups
(2, 8),
(3, 10),
(7, 15);

-- Enhanced Events with location and category
INSERT INTO Events (title, event_date, event_description, location, category, created_by) VALUES
('Africa Tech Summit 2025', '2025-06-15 09:00:00', 'Conference on African tech innovation.', 'Virtual', 'conference', 1),
('Women in STEM Conference', '2025-07-20 10:00:00', 'Networking for women in tech and science.', 'Accra, Ghana', 'networking', 3),
('Lagos Startup Week', '2025-08-10 09:00:00', 'Celebrating startups in Africa.', 'Lagos, Nigeria', 'conference', 5),
('Nairobi AI Workshop', '2025-09-05 13:00:00', 'Hands-on AI learning.', 'Nairobi, Kenya', 'workshop', 9),
('Ghana Business Forum', '2025-05-25 10:00:00', 'Discussing business and leadership trends.', 'Kumasi, Ghana', 'networking', 1),
('African Cybersecurity Conference', '2025-11-10 09:00:00', 'Cybersecurity strategies and learning.', 'Cape Town, South Africa', 'conference', 7),
('Mobile Developers Summit', '2025-10-15 10:00:00', 'Mobile technology innovations.', 'Virtual', 'tech', 11),
('Agile Africa Summit', '2025-12-01 09:00:00', 'Agile methodologies for teams.', 'Kigali, Rwanda', 'workshop', 13),
('Data Science Bootcamp', '2025-08-25 09:00:00', 'Data analysis and ML training.', 'Virtual', 'workshop', 15),
('Blockchain Africa Conference', '2025-09-15 10:00:00', 'Blockchain innovation and startups.', 'Johannesburg, South Africa', 'tech', 9),
('Public Speaking Bootcamp', '2025-05-10 14:00:00', 'Building communication skills.', 'Nairobi, Kenya', 'workshop', 1),
('Marketing Africa Forum', '2025-07-01 09:00:00', 'Latest marketing trends.', 'Virtual', 'networking', 5),
('Financial Leaders Conference', '2025-06-01 10:00:00', 'Investment and financial markets.', 'Cairo, Egypt', 'conference', 13),
('Cloud Expo Africa', '2025-08-01 09:00:00', 'Cloud technologies for businesses.', 'Accra, Ghana', 'tech', 7),
('UI/UX Creatives Meet', '2025-10-20 13:00:00', 'Design trends and workshops.', 'Lagos, Nigeria', 'workshop', 3);

-- Add timestamps to event registrations
INSERT INTO EventRegistrations (event_id, user_id, registration_date) VALUES
(1, 2, NOW()),
(2, 4, NOW()),
(3, 6, NOW()),
(4, 8, NOW()),
(5, 10, NOW()),
(6, 12, NOW()),
(7, 14, NOW()),
(8, 2, NOW()),
(9, 4, NOW()),
(10, 6, NOW());

-- Enhanced MentorshipMatches with status
INSERT INTO MentorshipMatches (mentor_id, mentee_id, match_date, status) VALUES
(1, 2, CURDATE(), 'active'),
(3, 4, CURDATE(), 'active'),
(5, 6, CURDATE(), 'pending'),
(7, 8, CURDATE(), 'active'),
(9, 10, CURDATE(), 'active'),
(11, 12, CURDATE(), 'completed'),
(13, 14, CURDATE(), 'pending');

INSERT INTO Opportunities (title, type, description, deadline, link, posted_by_user_id) VALUES
('Junior Software Engineer', 'job', 'Entry-level programming job.', '2025-06-30', 'http://job.example.com/1', 1),
('Business Analyst Internship', 'internship', 'Business analysis summer internship.', '2025-07-15', 'http://intern.example.com/1', 5),
('AI Research Scholarship', 'scholarship', 'Scholarship for AI studies.', '2025-08-01', 'http://scholarship.example.com/1', 9),
('Marketing Internship', 'internship', 'Internship for digital marketing.', '2025-06-15', 'http://intern.example.com/2', 5),
('Cloud Computing Engineer', 'job', 'Job opportunity in cloud systems.', '2025-09-01', 'http://job.example.com/2', 7),
('Blockchain Developer Role', 'job', 'Blockchain tech job.', '2025-07-30', 'http://job.example.com/3', 9),
('Financial Analyst Internship', 'internship', 'Finance summer internship.', '2025-06-25', 'http://intern.example.com/3', 11),
('UI/UX Design Scholarship', 'scholarship', 'Scholarship for UI/UX students.', '2025-07-05', 'http://scholarship.example.com/2', 13);

INSERT INTO UserApplications (user_id, opportunity_id, application_date, status) VALUES
(2, 1, '2025-05-01', 'applied'),
(4, 2, '2025-05-10', 'accepted'),
(6, 3, '2025-05-15', 'accepted'),
(8, 4, '2025-05-20', 'applied'),
(10, 5, '2025-05-25', 'rejected'),
(12, 6, '2025-06-01', 'rejected'),
(14, 7, '2025-06-05', 'applied');

INSERT INTO Resources (title, link, type, uploaded_by_user_id) VALUES
('Python for Beginners', 'http://resource.example.com/python', 'course', 1),
('Intro to Cloud Computing', 'http://resource.example.com/cloud', 'course', 7),
('Mastering Public Speaking', 'http://resource.example.com/speaking', 'video', 1),
('Data Science Foundations', 'http://resource.example.com/datascience', 'course', 15),
('Leadership Strategies', 'http://resource.example.com/leadership', 'article', 5),
('Marketing Essentials', 'http://resource.example.com/marketing', 'course', 11),
('Blockchain Basics', 'http://resource.example.com/blockchain', 'video', 9),
('Building Mobile Apps', 'http://resource.example.com/mobileapps', 'course', 11),
('Agile Project Management', 'http://resource.example.com/agile', 'video', 13),
('UI/UX Best Practices', 'http://resource.example.com/uiux', 'article', 13),
('Cybersecurity Fundamentals', 'http://resource.example.com/cyber', 'course', 7),
('Finance for Beginners', 'http://resource.example.com/finance', 'course', 11),
('AI and Machine Learning', 'http://resource.example.com/ai', 'course', 15),
('Startup Fundraising Guide', 'http://resource.example.com/startup', 'article', 5),
('Public Speaking Confidence', 'http://resource.example.com/confidence', 'video', 1);

-- Sample messages between users
INSERT INTO Messages (sender_id, receiver_id, message_text, is_read) VALUES
(1, 2, 'Hello! How is your mentorship journey going?', FALSE),
(3, 4, "I've scheduled our next session for Friday. Does that work for you?", TRUE),
(5, 6, 'I found a resource that might help with your business analysis goals.', FALSE),
(7, 8, "Let's discuss your progress in cybersecurity in our next meeting.", TRUE),
(2, 1, "It's going really well! Thank you for your guidance.", TRUE),
(4, 3, 'Friday works perfectly. Looking forward to it!', FALSE),
(9, 10, 'Have you had a chance to look at the blockchain materials I sent?', FALSE),
(11, 12, 'How is your mobile app project coming along?', TRUE);
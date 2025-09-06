CREATE TABLE UserProfile (
    name VARCHAR(40),
    role ENUM('Student', 'Faculty', 'Staff')
);












User profile:


Create: INSERT INTO UserProfile (user_id, name, expertise, department, contact_info, profile_pic, privacy_settings) VALUES (?, ?, ?, ?, ?, ?, ?);
Update: UPDATE UserProfile SET name=?, expertise=?, department=?, contact_info=?, profile_pic=?, privacy_settings=? WHERE user_id=?;
Read: SELECT * FROM UserProfile WHERE user_id=?;
Privacy check: SELECT privacy_settings FROM UserProfile WHERE user_id=?;


Resource sharing:

Share: INSERT INTO Resources (resource_id, user_id, link, notes, academic_material, category) VALUES (?, ?, ?, ?, ?, ?);
Search: SELECT * FROM Resources WHERE category LIKE ? OR link LIKE ?;
Read: SELECT * FROM Resources WHERE resource_id=?;
Delete: DELETE FROM Resources WHERE resource_id=? AND user_id=?;

Rate and review courses:


Add: INSERT INTO CourseReviews (review_id, course_id, user_id, rating, review_text, review_date) VALUES (?, ?, ?, ?, ?, ?);
Read: SELECT * FROM CourseReviews WHERE course_id=?;
Average rating: SELECT AVG(rating) FROM CourseReviews WHERE course_id=?;
Update: UPDATE CourseReviews SET rating=?, review_text=? WHERE review_id=? AND user_id=?;

Club information:


Create club: INSERT INTO Clubs (club_id, club_name, description, updates, recruitment_info, event_details) VALUES (?, ?, ?, ?, ?, ?);
Read club: SELECT * FROM Clubs WHERE club_id=?;
List members: SELECT u.* FROM UserProfile u JOIN ClubMembers m ON u.user_id = m.user_id WHERE m.club_id=?;
Sign up: INSERT INTO ClubMembers (member_id, user_id, club_id, join_date) VALUES (?, ?, ?, CURRENT_DATE);


Section swap request:

Post request: INSERT INTO SectionSwaps (swap_id, user_id, course_id, section_from, section_to, request_date, status) VALUES (?, ?, ?, ?, ?, CURRENT_DATE, 'pending');
Respond: UPDATE SectionSwaps SET status=? WHERE swap_id=?;
Read requests: SELECT * FROM SectionSwaps WHERE course_id=? AND status='pending';
Delete: DELETE FROM SectionSwaps WHERE swap_id=? AND user_id=?;

Comment section:

Add comment: INSERT INTO Comments (comment_id, user_id, content, post_date) VALUES (?, ?, ?, CURRENT_TIMESTAMP);
Read comments: SELECT * FROM Comments ORDER BY post_date DESC;
Delete: DELETE FROM Comments WHERE comment_id=? AND user_id=?;

MPH booking for sports:


Book: INSERT INTO MPHBookings (booking_id, user_id, booking_date, start_time, end_time, status) VALUES (?, ?, ?, ?, ?, 'booked');
Check availability: SELECT * FROM MPHBookings WHERE booking_date=? AND ((start_time <= ? AND end_time > ?) OR (start_time < ? AND end_time >= ?));
Cancel: UPDATE MPHBookings SET status='cancelled' WHERE booking_id=? AND user_id=?;


Database Design:
CREATE TABLE UserProfile (
    user_id INT PRIMARY KEY,
    name VARCHAR(100),
    expertise VARCHAR(100),
    department VARCHAR(50),
    contact_info VARCHAR(100),
    profile_pic VARCHAR(255),
    privacy_settings VARCHAR(50)
);

CREATE TABLE Resources (
    resource_id INT PRIMARY KEY,
    user_id INT,
    link VARCHAR(255),
    notes TEXT,
    academic_material TEXT,
    category VARCHAR(50),
    FOREIGN KEY (user_id) REFERENCES UserProfile(user_id)
);

CREATE TABLE CourseReviews (
    review_id INT PRIMARY KEY,
    course_id INT,
    user_id INT,
    rating INT,
    review_text TEXT,
    review_date DATE,
    FOREIGN KEY (user_id) REFERENCES UserProfile(user_id)
);

CREATE TABLE Clubs (
    club_id INT PRIMARY KEY,
    club_name VARCHAR(100),
    description TEXT,
    updates TEXT,
    recruitment_info TEXT,
    event_details TEXT
);
CREATE TABLE ClubMembers (
    member_id INT PRIMARY KEY,
    user_id INT,
    club_id INT,
    join_date DATE,
    FOREIGN KEY (user_id) REFERENCES UserProfile(user_id),
    FOREIGN KEY (club_id) REFERENCES Clubs(club_id)
);

CREATE TABLE SectionSwaps (
    swap_id INT PRIMARY KEY,
    user_id INT,
    course_id INT,
    section_from VARCHAR(10),
    section_to VARCHAR(10),
    request_date DATE,
    status VARCHAR(20),
    FOREIGN KEY (user_id) REFERENCES UserProfile(user_id)
);

CREATE TABLE Comments (
    comment_id INT PRIMARY KEY,
    user_id INT,
    content TEXT,
    post_date TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES UserProfile(user_id)
);

CREATE TABLE MPHBookings (
    booking_id INT PRIMARY KEY,
    user_id INT,
    booking_date DATE,
    start_time TIME,
    end_time TIME,
    status VARCHAR(20),
    FOREIGN KEY (user_id) REFERENCES UserProfile(user_id)
);

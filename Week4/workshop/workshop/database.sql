CREATE TABLE courses (
  CourseID INT AUTO_INCREMENT PRIMARY KEY,
  CourseCode VARCHAR(10) NOT NULL,
  CourseTitle VARCHAR(150) NOT NULL,
  CourseDescription VARCHAR(500) NOT NULL,
  CourseLevel VARCHAR(20) NOT NULL,
  CourseWeeks INT NOT NULL,
  CourseImage VARCHAR(255) NULL
) DEFAULT CHARSET=utf8mb4;

INSERT INTO courses (CourseCode, CourseTitle, CourseDescription, CourseLevel, CourseWeeks, CourseImage) VALUES
('5CS045','Full Stack Development','Build and deploy complete web applications with HTML, CSS, PHP and databases.','Beginner',12,'course-web.svg'),
('5CS019','Object-Oriented Design and Programming','Design software around classes and objects, using inheritance and interfaces.','Intermediate',12,'course-oop.svg'),
('5CS037','Concepts and Technologies of AI','The core ideas behind artificial intelligence, from search to neural networks.','Intermediate',12,'course-data.svg'),
('ST101','Statistics','Sample course for testing.','Beginner',8,'course-statistics.svg'),
('PS101','Psychology','Sample course for testing.','Beginner',8,'course-psychology.svg'),
('EC101','Economics','Sample course for testing.','Beginner',8,'course-economics.svg'),
('WR101','Academic Writing','Sample course for testing.','Beginner',6,'course-writing.svg'),
('DB201','Databases','Sample course for testing.','Intermediate',10,NULL),
('NW201','Networks','Sample course for testing.','Intermediate',10,NULL),
('SE301','Software Engineering','Sample course for testing.','Advanced',12,NULL),
('CY301','Cyber Security','Sample course for testing.','Advanced',12,NULL);

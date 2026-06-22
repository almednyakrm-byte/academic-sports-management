CREATE TABLE users (
  id INT AUTO_INCREMENT,
  username VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('guest', 'user', 'admin') NOT NULL DEFAULT 'guest',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY (email)
);

CREATE TABLE courses (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE exercises (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE evaluations (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE students (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY (email)
);

CREATE TABLE teachers (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY (email)
);

CREATE TABLE course_students (
  id INT AUTO_INCREMENT,
  course_id INT NOT NULL,
  student_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY (course_id),
  KEY (student_id),
  FOREIGN KEY (course_id) REFERENCES courses(id),
  FOREIGN KEY (student_id) REFERENCES students(id)
);

CREATE TABLE course_teachers (
  id INT AUTO_INCREMENT,
  course_id INT NOT NULL,
  teacher_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY (course_id),
  KEY (teacher_id),
  FOREIGN KEY (course_id) REFERENCES courses(id),
  FOREIGN KEY (teacher_id) REFERENCES teachers(id)
);

CREATE TABLE exercise_students (
  id INT AUTO_INCREMENT,
  exercise_id INT NOT NULL,
  student_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY (exercise_id),
  KEY (student_id),
  FOREIGN KEY (exercise_id) REFERENCES exercises(id),
  FOREIGN KEY (student_id) REFERENCES students(id)
);

CREATE TABLE evaluation_students (
  id INT AUTO_INCREMENT,
  evaluation_id INT NOT NULL,
  student_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY (evaluation_id),
  KEY (student_id),
  FOREIGN KEY (evaluation_id) REFERENCES evaluations(id),
  FOREIGN KEY (student_id) REFERENCES students(id)
);

INSERT INTO users (id, username, email, password, role, created_at, updated_at)
VALUES
(1, 'admin', 'admin@example.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'admin', NOW(), NOW());

INSERT INTO courses (id, name, description, created_at, updated_at)
VALUES
(1, 'Course 1', 'This is course 1', NOW(), NOW()),
(2, 'Course 2', 'This is course 2', NOW(), NOW());

INSERT INTO exercises (id, name, description, created_at, updated_at)
VALUES
(1, 'Exercise 1', 'This is exercise 1', NOW(), NOW()),
(2, 'Exercise 2', 'This is exercise 2', NOW(), NOW());

INSERT INTO evaluations (id, name, description, created_at, updated_at)
VALUES
(1, 'Evaluation 1', 'This is evaluation 1', NOW(), NOW()),
(2, 'Evaluation 2', 'This is evaluation 2', NOW(), NOW());

INSERT INTO students (id, name, email, created_at, updated_at)
VALUES
(1, 'Student 1', 'student1@example.com', NOW(), NOW()),
(2, 'Student 2', 'student2@example.com', NOW(), NOW());

INSERT INTO teachers (id, name, email, created_at, updated_at)
VALUES
(1, 'Teacher 1', 'teacher1@example.com', NOW(), NOW()),
(2, 'Teacher 2', 'teacher2@example.com', NOW(), NOW());

INSERT INTO course_students (id, course_id, student_id, created_at)
VALUES
(1, 1, 1, NOW()),
(2, 1, 2, NOW()),
(3, 2, 1, NOW());

INSERT INTO course_teachers (id, course_id, teacher_id, created_at)
VALUES
(1, 1, 1, NOW()),
(2, 1, 2, NOW()),
(3, 2, 1, NOW());

INSERT INTO exercise_students (id, exercise_id, student_id, created_at)
VALUES
(1, 1, 1, NOW()),
(2, 1, 2, NOW()),
(3, 2, 1, NOW());

INSERT INTO evaluation_students (id, evaluation_id, student_id, created_at)
VALUES
(1, 1, 1, NOW()),
(2, 1, 2, NOW()),
(3, 2, 1, NOW());
CREATE DATABASE IF NOT EXISTS colleges;
CREATE TABLE students(
student_id char(4) not null,
student_name varchar(255) NOT NULL,
student_email varchar(255) NOT NULL,
student_contact varchar(255) NOT NULL,
student_address varchar(255) NOT NULL
)

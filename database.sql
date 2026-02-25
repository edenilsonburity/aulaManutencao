CREATE DATABASE IF NOT EXISTS intership_pml CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE intership_pml;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(80) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  user_type ENUM('ADMIN','PML','INSTITUICAO','CAMPO') NOT NULL DEFAULT 'ADMIN',
  educational_institution_id INT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_users_educational_institution` FOREIGN KEY (`educational_institution_id`) REFERENCES `educational_institution` (`id`)
);

CREATE TABLE IF NOT EXISTS educational_institution (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(200) NOT NULL,
  address VARCHAR(255) NOT NULL,
  phone VARCHAR(30) NOT NULL,
  responsible_coordinator VARCHAR(200) NOT NULL,
  responsible_coordinator_email VARCHAR(200) NULL,
  responsible_coordinator_phone VARCHAR(30) NULL
);

CREATE TABLE IF NOT EXISTS course (
  id INT AUTO_INCREMENT PRIMARY KEY,
  institution_id INT NOT NULL,
  name VARCHAR(200) NOT NULL,
  technical_responsible VARCHAR(200) NOT NULL,
  technical_responsible_email VARCHAR(200) NULL,
  technical_responsible_phone VARCHAR(30) NULL,
  CONSTRAINT fk_course_institution
    FOREIGN KEY (institution_id) REFERENCES educational_institution(id)
);

CREATE TABLE IF NOT EXISTS discipline (
  id INT AUTO_INCREMENT PRIMARY KEY,
  institution_id INT NOT NULL,
  course_id INT NOT NULL,
  name VARCHAR(200) NOT NULL,
  CONSTRAINT fk_discipline_course
    FOREIGN KEY (course_id) REFERENCES course(id),
  CONSTRAINT fk_discipline_institution
    FOREIGN KEY (institution_id) REFERENCES educational_institution(id)
);

CREATE TABLE IF NOT EXISTS student (
  id INT AUTO_INCREMENT PRIMARY KEY,
  institution_id INT NOT NULL,
  course_id INT NOT NULL,
  name VARCHAR(200) NOT NULL,
  rg VARCHAR(30) NOT NULL,
  cpf VARCHAR(20) NOT NULL,
  birth_date DATE NOT NULL,
  full_address VARCHAR(255) NOT NULL,
  CONSTRAINT fk_student_institution
    FOREIGN KEY (institution_id) REFERENCES educational_institution(id),
  CONSTRAINT fk_student_course
    FOREIGN KEY (course_id) REFERENCES course(id)
);

CREATE TABLE IF NOT EXISTS sector (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(200) NOT NULL
);

CREATE TABLE IF NOT EXISTS internship_field (
  id INT AUTO_INCREMENT PRIMARY KEY,
  sector_id INT NULL,
  name VARCHAR(200) NOT NULL,
  technical_responsible VARCHAR(200) NOT NULL,
  CONSTRAINT fk_field_sector FOREIGN KEY (sector_id) REFERENCES sector(id)
);

CREATE TABLE IF NOT EXISTS internship_field_rt (
  id INT AUTO_INCREMENT PRIMARY KEY,
  internship_field_id INT NOT NULL,
  name VARCHAR(200) NOT NULL,
  email VARCHAR(200) NULL,
  CONSTRAINT fk_fieldrt_field FOREIGN KEY (internship_field_id) REFERENCES internship_field(id)
);


CREATE TABLE IF NOT EXISTS internship_request (
  id INT AUTO_INCREMENT PRIMARY KEY,
  institution_id INT NOT NULL,
  course_id INT NOT NULL,
  discipline_id INT NOT NULL,
  academic_period VARCHAR(100) NOT NULL,
  intended_field_id INT NULL,
  area_of_interest VARCHAR(200) NOT NULL,
  number_of_students INT NOT NULL,
  agreed_vacancies INT NULL,
  field_rt_id INT NULL,
  total_workload INT NOT NULL,
  internship_period VARCHAR(80) NOT NULL,

  schedule_morning_from TIME NULL,
  schedule_morning_to TIME NULL,
  schedule_afternoon_from TIME NULL,
  schedule_afternoon_to TIME NULL,
  schedule_evening_from TIME NULL,
  schedule_evening_to TIME NULL,
  schedule_day12_from TIME NULL,
  schedule_day12_to TIME NULL,
  schedule_night12_from TIME NULL,
  schedule_night12_to TIME NULL,

  start_date DATE NOT NULL,
  end_date DATE NOT NULL,
  weekdays VARCHAR(80) NOT NULL,
  shifts VARCHAR(80) NOT NULL,

  internship_modality VARCHAR(255) NOT NULL,
  supervision_type ENUM('DIRETA','INDIRETA','SEMIDIRETA') NOT NULL,
  semidirect_times_per_week VARCHAR(100) NULL,

  objective TEXT NOT NULL,
  activities TEXT NOT NULL,
  status ENUM(
    'REGISTRADA', 
    'EM_ANALISE',
    'DEFERIDO', 
    'EM_ANDAMENTO', 
    'INDEFERIDO'
  ) NOT NULL DEFAULT 'REGISTRADA',
  rejection_reason TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_request_institution
    FOREIGN KEY (institution_id) REFERENCES educational_institution(id),
  CONSTRAINT fk_request_course
    FOREIGN KEY (course_id) REFERENCES course(id),
  CONSTRAINT fk_request_discipline
    FOREIGN KEY (discipline_id) REFERENCES discipline(id),
  CONSTRAINT fk_request_field
    FOREIGN KEY (intended_field_id) REFERENCES internship_field(id)
);

CREATE TABLE IF NOT EXISTS allocation (
  id INT AUTO_INCREMENT PRIMARY KEY,
  internship_request_id INT NOT NULL,
  internship_field_id INT NOT NULL,
  shift ENUM(
    'MORNING',
    'AFTERNOON',
    'EVENING',
    'DAY_SHIFT',
    'NIGHT_SHIFT'
  ) NOT NULL,
  offered_vacancies INT NOT NULL DEFAULT 0,
  allocated_students INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_allocation_request
    FOREIGN KEY (internship_request_id) REFERENCES internship_request(id),
  CONSTRAINT fk_allocation_field
    FOREIGN KEY (internship_field_id) REFERENCES internship_field(id)
);

INSERT INTO users (username, password_hash, user_type)
VALUES ('admin', '$2y$10$N8k0Y9y4cQmftqk6kr8ZkOBqL4F9rZb3wQbQ0B4pW6hObZKq1aV2C', 'ADMIN')
ON DUPLICATE KEY UPDATE username = username;
-------A senha inicial é "admin123" (hash gerado com password_hash('admin123', PASSWORD_DEFAULT))

CREATE TABLE IF NOT EXISTS allocation_student (
  allocation_id INT NOT NULL,
  student_id INT NOT NULL,
  status ENUM('ATIVO','CANCELADO') NOT NULL DEFAULT 'ATIVO',
  cancelled_reason TEXT NULL,
  cancelled_at DATETIME NULL,
  PRIMARY KEY (allocation_id, student_id),
  CONSTRAINT fk_allocstudent_allocation
    FOREIGN KEY (allocation_id) REFERENCES allocation(id) ON DELETE CASCADE,
  CONSTRAINT fk_allocstudent_student
    FOREIGN KEY (student_id) REFERENCES student(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS attendance (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT NOT NULL,
  internship_request_id INT NOT NULL,
  attendance_date DATE NOT NULL,
  present TINYINT(1) NOT NULL DEFAULT 1,
  hours DECIMAL(6,2) NOT NULL DEFAULT 0,
  notes VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_attendance (student_id, internship_request_id, attendance_date),
  CONSTRAINT fk_att_student FOREIGN KEY (student_id) REFERENCES student(id) ON DELETE CASCADE,
  CONSTRAINT fk_att_request FOREIGN KEY (internship_request_id) REFERENCES internship_request(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS internship_feedback (
  internship_request_id INT NOT NULL,
  role ENUM('INSTITUTION_TECH','FIELD_RESP') NOT NULL,
  feedback TEXT NOT NULL,
  user_id INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (internship_request_id, role),
  CONSTRAINT fk_fb_request FOREIGN KEY (internship_request_id) REFERENCES internship_request(id) ON DELETE CASCADE,
  CONSTRAINT fk_fb_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT
);

------!-(Recomendado) Garantir consistência curso x instituição
-------MySQL não valida “FK composta” facilmente nesse caso, então a forma prática é um TRIGGER.

DELIMITER $$
CREATE TRIGGER trg_subject_bi
BEFORE INSERT ON discipline
FOR EACH ROW
BEGIN
  DECLARE c_institution_id INT;

  SELECT institution_id INTO c_institution_id
    FROM course
   WHERE id = NEW.course_id;

  IF c_institution_id IS NULL THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Curso inválido para disciplina.';
  END IF;

  SET NEW.institution_id = c_institution_id;
END$$
DELIMITER ;

DELIMITER $$

CREATE TRIGGER trg_subject_bu
BEFORE UPDATE ON discipline
FOR EACH ROW
BEGIN
  DECLARE c_institution_id INT;

  SELECT institution_id INTO c_institution_id
    FROM course
   WHERE id = NEW.course_id;

  IF c_institution_id IS NULL THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Curso inválido para disciplina.';
  END IF;

  SET NEW.institution_id = c_institution_id;
END$$

DELIMITER ;

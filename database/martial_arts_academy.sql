-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 20, 2025 at 12:11 PM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `martial_arts_academy`
--

-- --------------------------------------------------------

--
-- Table structure for table `access_requests`
--

CREATE TABLE `access_requests` (
  `id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `requested_role` enum('teacher','student') NOT NULL,
  `message` text,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `admin_notes` text,
  `reviewed_by` int DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `disciplines`
--

CREATE TABLE `disciplines` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text,
  `schedule` text,
  `price` decimal(10,2) NOT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `disciplines`
--

INSERT INTO `disciplines` (`id`, `name`, `description`, `schedule`, `price`, `status`, `created_at`) VALUES
(1, 'Capoeira', 'Arte marcial afro-brasileña que combina elementos de danza, acrobacias y música. Desarrolla flexibilidad, coordinación y ritmo.', 'Lunes y Miércoles 18:00-20:00', '50.00', 'active', '2025-11-17 01:52:43'),
(2, 'Jiujitsu Brasilero', 'Arte marcial y deporte de combate focusing en agarres, luchas en el suelo y sumisiones. Perfecto para defensa personal.', 'Martes y Jueves 19:00-21:00', '60.00', 'active', '2025-11-17 01:52:43'),
(3, 'Bijutsu Japonés', 'Arte marcial tradicional japonés que enfatiza la técnica precisa, disciplina mental y desarrollo espiritual.', 'Lunes, Miércoles, Viernes 17:00-19:00', '55.00', 'active', '2025-11-17 01:52:43'),
(4, 'Karatedo', 'Arte marcial japonés caracterizado por golpes de puño y patadas. Desarrolla fuerza, velocidad y autocontrol.', 'Martes y Jueves 17:00-19:00', '50.00', 'active', '2025-11-17 01:52:43'),
(5, 'Sipaliki', 'Arte marcial moderno que combina varias técnicas de diferentes disciplinas. Ideal para condición física completa.', 'Lunes y Viernes 18:00-20:00', '45.00', 'active', '2025-11-17 01:52:43'),
(6, 'Hapkido', 'Arte marcial coreano especializado en defensa personal, llaves, proyecciones y puntos de presión.', 'Miércoles y Sábado 10:00-12:00', '55.00', 'active', '2025-11-17 01:52:43'),
(7, 'Krav Maga', 'Sistema de defensa personal desarrollado en Israel. Técnicas prácticas y efectivas para situaciones reales.', 'Lunes, Miércoles, Viernes 19:00-21:00', '65.00', 'active', '2025-11-17 01:52:43'),
(8, 'judo', 'preoyecciones ', 'lunes-miercoles-viernes de 6 a 8', '50.00', 'active', '2025-11-17 15:50:33');

-- --------------------------------------------------------

--
-- Table structure for table `enrollments`
--

CREATE TABLE `enrollments` (
  `id` int NOT NULL,
  `student_id` int DEFAULT NULL,
  `discipline_id` int DEFAULT NULL,
  `teacher_id` int DEFAULT NULL,
  `schedule` varchar(100) DEFAULT NULL,
  `status` enum('active','completed','cancelled') DEFAULT 'active',
  `enrollment_date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `enrollments`
--

INSERT INTO `enrollments` (`id`, `student_id`, `discipline_id`, `teacher_id`, `schedule`, `status`, `enrollment_date`, `created_at`) VALUES
(1, 1, 1, 1, 'Lunes y Miércoles 18:00-20:00', 'active', '2024-01-15', '2025-11-17 01:52:43'),
(2, 2, 4, 2, 'Martes y Jueves 17:00-19:00', 'active', '2024-02-01', '2025-11-17 01:52:43'),
(3, 3, 7, 3, 'Lunes, Miércoles, Viernes 19:00-21:00', 'active', '2024-01-20', '2025-11-17 01:52:43'),
(4, 1, 7, 3, 'Lunes, Miércoles, Viernes 19:00-21:00', 'active', '2024-02-10', '2025-11-17 01:52:43');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int NOT NULL,
  `student_id` int DEFAULT NULL,
  `discipline_id` int DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_date` date DEFAULT NULL,
  `due_date` date NOT NULL,
  `status` enum('paid','pending','overdue') DEFAULT 'pending',
  `month` varchar(7) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `student_id`, `discipline_id`, `amount`, `payment_date`, `due_date`, `status`, `month`, `created_at`) VALUES
(1, 1, 1, '50.00', '2024-01-15', '2024-01-10', 'paid', '2024-01', '2025-11-17 01:52:43'),
(2, 1, 1, '50.00', '2024-02-12', '2024-02-10', 'paid', '2024-02', '2025-11-17 01:52:43'),
(3, 2, 4, '50.00', '2024-02-01', '2024-02-10', 'paid', '2024-02', '2025-11-17 01:52:43'),
(4, 3, 7, '65.00', '2024-01-20', '2024-01-10', 'paid', '2024-01', '2025-11-17 01:52:43'),
(5, 3, 7, '65.00', NULL, '2024-02-10', 'pending', '2024-02', '2025-11-17 01:52:43'),
(6, 1, 7, '65.00', '2024-02-10', '2024-02-10', 'paid', '2024-02', '2025-11-17 01:52:43');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `experience` text,
  `enrollment_date` date NOT NULL,
  `emergency_contact` varchar(100) DEFAULT NULL,
  `medical_conditions` text,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `user_id`, `experience`, `enrollment_date`, `emergency_contact`, `medical_conditions`, `status`, `created_at`) VALUES
(1, 5, 'Principiante en artes marciales', '2024-01-15', 'Juan Martinez - 0912345678', NULL, 'active', '2025-11-17 01:52:43'),
(2, 6, '2 años de Karate en otra academia', '2024-02-01', 'Elena Garcia - 0923456789', NULL, 'active', '2025-11-17 01:52:43'),
(3, 7, 'Practicante de Yoga, primera vez en artes marciales', '2024-01-20', 'Carlos Rodriguez - 0934567890', NULL, 'active', '2025-11-17 01:52:43'),
(4, 9, 'si, un poco', '2005-11-17', '42465487', 'no', 'active', '2025-11-17 13:39:44'),
(5, 15, 'no', '2025-11-17', '42465487', 'no', 'active', '2025-11-17 14:46:20'),
(6, 24, 'no', '2025-11-21', '23445', 'no', 'active', '2025-11-19 08:19:53'),
(7, 31, 'se', '2025-11-20', '', '', 'active', '2025-11-20 04:52:24');

-- --------------------------------------------------------

--
-- Table structure for table `student_disciplines`
--

CREATE TABLE `student_disciplines` (
  `id` int NOT NULL,
  `student_id` int NOT NULL,
  `discipline_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `teachers`
--

CREATE TABLE `teachers` (
  `id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `degree` varchar(100) DEFAULT NULL,
  `club_school` varchar(100) DEFAULT NULL,
  `achievements` text,
  `bio` text,
  `profile_picture` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `teachers`
--

INSERT INTO `teachers` (`id`, `user_id`, `degree`, `club_school`, `achievements`, `bio`, `profile_picture`, `status`, `created_at`) VALUES
(1, 2, 'Mestre 3er Grado', 'Escuela Bahia', 'Campeón Nacional de Capoeira 2018, 2019\nInstructor certificado por FICA', 'Más de 15 años de experiencia en Capoeira. Especializado en Capoeira Regional y Angola.', NULL, 'active', '2025-11-17 01:52:43'),
(2, 3, '5to Dan Bijutsu', 'Dojo Sakura', 'Campeón Mundial de Bijutsu 2015\n7 veces campeón nacional', 'Maestra con 20 años de experiencia en artes marciales japonesas. Enfocada en la técnica tradicional y disciplina.', NULL, 'active', '2025-11-17 01:52:43'),
(3, 4, 'Cinturón Negro 3er Grado Krav Maga', 'Academia Defensa Total', 'Instructor certificado por Krav Maga Global\nEspecialista en defensa personal femenina', 'Instructor con amplia experiencia en seguridad y defensa personal. Entrenador de fuerzas especiales.', NULL, 'active', '2025-11-17 01:52:43'),
(4, 18, 'cinturon negro', 'project', 'fwrf', 'fwef', NULL, 'active', '2025-11-17 15:28:29'),
(5, 20, '', '', '', '', NULL, 'active', '2025-11-19 01:01:58'),
(6, 25, '', '', '', 'ninguno todavia', NULL, 'active', '2025-11-19 08:36:14'),
(7, 28, '', '', '', '', NULL, 'active', '2025-11-19 09:02:22');

-- --------------------------------------------------------

--
-- Table structure for table `teacher_disciplines`
--

CREATE TABLE `teacher_disciplines` (
  `id` int NOT NULL,
  `teacher_id` int DEFAULT NULL,
  `discipline_id` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `teacher_disciplines`
--

INSERT INTO `teacher_disciplines` (`id`, `teacher_id`, `discipline_id`, `created_at`) VALUES
(1, 1, 1, '2025-11-17 01:52:43'),
(2, 2, 3, '2025-11-17 01:52:43'),
(3, 2, 4, '2025-11-17 01:52:43'),
(4, 3, 7, '2025-11-17 01:52:43');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','teacher','student') NOT NULL,
  `status` enum('active','inactive','pending') DEFAULT 'pending',
  `ci` varchar(20) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `remember_token` varchar(64) DEFAULT NULL,
  `token_expiry` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `email`, `password`, `role`, `status`, `ci`, `phone`, `created_at`, `updated_at`, `remember_token`, `token_expiry`) VALUES
(1, 'Admin', 'Principal', 'admin@academia.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'active', '12345678', '1234567890', '2025-11-17 01:52:43', '2025-11-17 01:52:43', NULL, NULL),
(2, 'Carlos', 'Silva', 'carlos.silva@academia.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'teacher', 'active', '87654321', '0987654321', '2025-11-17 01:52:43', '2025-11-17 01:52:43', NULL, NULL),
(3, 'Mika', 'Tanaka', 'mika.tanaka@academia.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'teacher', 'active', '19283746', '0912345678', '2025-11-17 01:52:43', '2025-11-17 01:52:43', NULL, NULL),
(4, 'Ricardo', 'Gomez', 'ricardo.gomez@academia.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'teacher', 'active', '56473829', '0976543210', '2025-11-17 01:52:43', '2025-11-17 01:52:43', NULL, NULL),
(5, 'Ana', 'Martinez', 'ana.martinez@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'inactive', '11223344', '0961234567', '2025-11-17 01:52:43', '2025-11-19 07:33:03', NULL, NULL),
(6, 'Luis', 'Garcia', 'luis.garcia@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'active', '22334455', '0977654321', '2025-11-17 01:52:43', '2025-11-17 01:52:43', NULL, NULL),
(7, 'Maria', 'Rodriguez', 'maria.rodriguez@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'inactive', '33445566', '0981122334', '2025-11-17 01:52:43', '2025-11-17 13:11:47', NULL, NULL),
(8, 'Mark Andre', 'Fuentes Romero', 'mark@go.com', '$2y$10$kdgd7n/NxoePAKSrRxJhNOtOT.4mQKq1LPUwpFcFm.i/S/4bbqovK', 'student', 'active', '7904996', '65241923', '2025-11-17 12:13:34', '2025-11-18 14:01:49', NULL, NULL),
(9, 'Ismael', 'Rojas', 'ismael@gmail.com', '$2y$10$QC.7X/f9oR0LBUZUX3vlLuQh7.2TeUXqmjrYpMBld.w5hYmwwuIkS', 'student', 'active', '7904998', '132467', '2025-11-17 13:39:44', '2025-11-17 13:39:44', NULL, NULL),
(15, 'fabian', 'roman', 'fabian@gmail.com', '$2y$10$W2U0ijUCE5CH4T4BtFg0O.TMNjjbE4xUFG4Q35sQnpivOCEnhkT.6', 'student', 'active', '123456', '123456', '2025-11-17 14:46:20', '2025-11-17 14:46:20', NULL, NULL),
(17, 'henrry', 'jaldin', 'henrry@gmail.com', '$2y$10$4cNCWNtzkW2J7AQHbMw//.qiMeIj4B783R3FTo46e860IVBYjRdPC', 'teacher', 'active', '123232', '465789', '2025-11-17 15:16:38', '2025-11-17 15:16:38', NULL, NULL),
(18, 'marce', 'alfaro', 'marcelo@gmail.com', '$2y$10$FAmnf5XQB54udioSOKQ01uZj7WCSAl8nQDbyyk4eGg0NdqdK4iTZG', 'teacher', 'inactive', '1234', '123789789', '2025-11-17 15:28:29', '2025-11-19 08:21:10', NULL, NULL),
(19, 'alfredo ', 'teodoro', 'teodoro@gmail.com', '$2y$10$C2n8QlHAnha5viJNukGUPeyFmr9LH8jAnpSMoUiiP7KP3ITik.rcm', 'student', 'active', '456321', '12365', '2025-11-18 14:23:31', '2025-11-18 14:44:43', NULL, NULL),
(20, 'juan', 'jota', 'juan@gmail.com', '$2y$10$I5vYYWOD2wAnwYQAnaMbiuGOds6/16fJuWdJoZ66bviGDRVvdCrD.', 'teacher', 'active', '123', '123', '2025-11-18 14:45:58', '2025-11-19 01:01:58', NULL, NULL),
(23, 'pedro', 'pe', 'pedro@gmail.com', '$2y$10$owuBAozipCz5c0h12wz.Ee2HR8XuZJZR7Q/geLftFdLRoUwlB1iSW', 'student', 'pending', '44123', '414567', '2025-11-18 14:47:03', '2025-11-18 14:47:03', NULL, NULL),
(24, 'cristian', 'caracara', 'cristian@gmail.com', '$2y$10$aNcalbxkZqZPJbuu258zO.aq9uTCtzUIBJwBswskQyxQGL0pNByYm', 'student', 'active', '808044', '404079', '2025-11-19 08:19:53', '2025-11-19 08:19:53', NULL, NULL),
(25, 'julian', 'medraza', 'julian@gmail.com', '$2y$10$N84sUCuX3VXEe19CY1J7BeM5CzZIzNoIE9fMfrMhdQaOo22/mAI6i', 'teacher', 'active', '', '467685', '2025-11-19 08:36:14', '2025-11-19 08:36:14', NULL, NULL),
(28, 'Adriana', 'Elvira', 'adriana@gmail.com', '$2y$10$Tem3qr7E8mCqQWEQeSSADOvBMTczEuNdZkcFrciXXGtcPWna4nn2K', 'teacher', 'active', '888888', '7777777', '2025-11-19 09:02:22', '2025-11-19 12:19:33', NULL, NULL),
(31, 'chel', 'rrrr', 'chel@gmail.com', '$2y$10$xG4IXPtG01vjuhHO8vzRCucJv8lsITutjXyGi8jgLlbmHpd/KzyK6', 'student', 'pending', '223344', '667788', '2025-11-20 04:52:24', '2025-11-20 04:52:24', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `access_requests`
--
ALTER TABLE `access_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `reviewed_by` (`reviewed_by`);

--
-- Indexes for table `disciplines`
--
ALTER TABLE `disciplines`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `discipline_id` (`discipline_id`),
  ADD KEY `teacher_id` (`teacher_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `discipline_id` (`discipline_id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indexes for table `student_disciplines`
--
ALTER TABLE `student_disciplines`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_student_discipline` (`student_id`,`discipline_id`),
  ADD KEY `discipline_id` (`discipline_id`);

--
-- Indexes for table `teachers`
--
ALTER TABLE `teachers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indexes for table `teacher_disciplines`
--
ALTER TABLE `teacher_disciplines`
  ADD PRIMARY KEY (`id`),
  ADD KEY `teacher_id` (`teacher_id`),
  ADD KEY `discipline_id` (`discipline_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `ci` (`ci`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `access_requests`
--
ALTER TABLE `access_requests`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `disciplines`
--
ALTER TABLE `disciplines`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `enrollments`
--
ALTER TABLE `enrollments`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `student_disciplines`
--
ALTER TABLE `student_disciplines`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `teachers`
--
ALTER TABLE `teachers`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `teacher_disciplines`
--
ALTER TABLE `teacher_disciplines`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `access_requests`
--
ALTER TABLE `access_requests`
  ADD CONSTRAINT `access_requests_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `access_requests_ibfk_2` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD CONSTRAINT `enrollments_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `enrollments_ibfk_2` FOREIGN KEY (`discipline_id`) REFERENCES `disciplines` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `enrollments_ibfk_3` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payments_ibfk_2` FOREIGN KEY (`discipline_id`) REFERENCES `disciplines` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `students_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `student_disciplines`
--
ALTER TABLE `student_disciplines`
  ADD CONSTRAINT `student_disciplines_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `student_disciplines_ibfk_2` FOREIGN KEY (`discipline_id`) REFERENCES `disciplines` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `teachers`
--
ALTER TABLE `teachers`
  ADD CONSTRAINT `teachers_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `teacher_disciplines`
--
ALTER TABLE `teacher_disciplines`
  ADD CONSTRAINT `teacher_disciplines_ibfk_1` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `teacher_disciplines_ibfk_2` FOREIGN KEY (`discipline_id`) REFERENCES `disciplines` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

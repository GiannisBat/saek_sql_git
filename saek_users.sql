-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Εξυπηρετητής: localhost
-- Χρόνος δημιουργίας: 30 Νοε 2026 στις 18:21:15
-- Έκδοση διακομιστή: 8.0.30
-- Έκδοση PHP: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Βάση δεδομένων: `saek_users`
--

-- --------------------------------------------------------

--
-- Δομή πίνακα για τον πίνακα `notifications`
--

CREATE TABLE `notifications` (
  `id` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'SYSTEM',
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Άδειασμα δεδομένων του πίνακα `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `title`, `body`, `type`, `is_read`, `created_at`) VALUES
('notif_a_1', 'usr_admin_001', 'Επισκόπηση Συστήματος', 'Είστε συνδεδεμένος ως Διαχειριστής. Ενεργοί λογαριασμοί πελατών: 2.', 'SYSTEM', 1, '2026-11-30 08:00:00'),
('notif_c_1', 'usr_client_001', 'Πρόσληψη Εργαζομένου', 'περιμένω έως τις 15/12 να μου φέρεις τα στοιχεία του εργαζόμενου για να κάνω την πρόσληψη', 'REMINDER', 0, '2026-11-30 10:00:00'),
('notif_c_2', 'usr_client_001', 'Δώρο Χριστουγέννων', 'το δώρο Χριστουγέννων πληρώνεται έως τις 21/12', 'REMINDER', 0, '2026-11-29 09:30:00'),
('notif_s_1', 'usr_student_001', 'Μισθοδοσία Νοεμβρίου', 'έχω στείλει στο email σου την μισθοδοσία του Νοεμβρίου', 'SYSTEM', 0, '2026-11-30 11:00:00'),
('notif_s_2', 'usr_student_001', 'Κάρτα Εργασίας', 'ο εργαζόμενος δεν χτύπησε την κάρτα εργασίας στις 30/11', 'REMINDER', 0, '2026-11-30 08:15:00');

-- --------------------------------------------------------

--
-- Δομή πίνακα για τον πίνακα `users`
--

CREATE TABLE `users` (
  `id` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'CLIENT',
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Άδειασμα δεδομένων του πίνακα `users`
--

INSERT INTO `users` (`id`, `email`, `password_hash`, `name`, `role`, `avatar`, `is_active`, `created_at`, `updated_at`) VALUES
('usr_admin_001', 'admin@saek-demo.gr', '$2y$10$QNaaj6kWypYnBy.CeTRmye5gP2IDZwuhzBWTQmBO2XBteGEOFmpx2', 'Διαχειριστής SAEK', 'ADMIN', NULL, 1, '2026-11-30 18:15:46', '2026-11-30 18:15:46'),
('usr_client_001', 'client@saek-demo.gr', '$2y$10$q9.z4zzpvZUWCinamr/wPedk779EU2Qw4xI/TJKjJHu8vQpZhiQGG', 'Πελάτης Demo', 'CLIENT', NULL, 1, '2026-11-30 18:15:46', '2026-11-30 18:15:46'),
('usr_student_001', 'student@saek-demo.gr', '$2y$10$iuvSVg46HTAkj3KMOhZFeeX.iySUcVEaqS1WbvMnZxrA0dXmWo7lC', 'Σπουδαστής SAEK', 'CLIENT', NULL, 1, '2026-11-30 18:15:46', '2026-11-30 18:15:46');

--
-- Ευρετήρια για άχρηστους πίνακες
--

--
-- Ευρετήρια για πίνακα `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_notifications_user` (`user_id`);

--
-- Ευρετήρια για πίνακα `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Περιορισμοί για άχρηστους πίνακες
--

--
-- Περιορισμοί για πίνακα `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `fk_notifications_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

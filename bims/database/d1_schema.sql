PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS `baptismal_list` (
  `id` INTEGER PRIMARY KEY AUTOINCREMENT,
  `code` TEXT NOT NULL,
  `fullname` TEXT NOT NULL,
  `date` TEXT NOT NULL,
  `date_created` TEXT NOT NULL DEFAULT (datetime('now')),
  `date_updated` TEXT DEFAULT NULL
);

CREATE TABLE IF NOT EXISTS `baptismal_details` (
  `baptismal_id` INTEGER NOT NULL,
  `meta_field` TEXT NOT NULL,
  `meta_value` TEXT NOT NULL,
  FOREIGN KEY (`baptismal_id`) REFERENCES `baptismal_list` (`id`) ON DELETE CASCADE
);

CREATE INDEX IF NOT EXISTS `idx_baptismal_details_baptismal_id` ON `baptismal_details` (`baptismal_id`);

CREATE TABLE IF NOT EXISTS `witness_list` (
  `baptismal_id` INTEGER NOT NULL,
  `fullname` TEXT NOT NULL,
  `address` TEXT NOT NULL,
  FOREIGN KEY (`baptismal_id`) REFERENCES `baptismal_list` (`id`) ON DELETE CASCADE
);

CREATE INDEX IF NOT EXISTS `idx_witness_list_baptismal_id` ON `witness_list` (`baptismal_id`);

CREATE TABLE IF NOT EXISTS `message_list` (
  `id` INTEGER PRIMARY KEY AUTOINCREMENT,
  `fullname` TEXT NOT NULL,
  `contact` TEXT NOT NULL,
  `email` TEXT NOT NULL,
  `message` TEXT NOT NULL,
  `status` INTEGER NOT NULL DEFAULT 0,
  `date_created` TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE IF NOT EXISTS `system_info` (
  `id` INTEGER PRIMARY KEY AUTOINCREMENT,
  `meta_field` TEXT NOT NULL,
  `meta_value` TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS `users` (
  `id` INTEGER PRIMARY KEY AUTOINCREMENT,
  `firstname` TEXT NOT NULL,
  `middlename` TEXT DEFAULT NULL,
  `lastname` TEXT NOT NULL,
  `username` TEXT NOT NULL,
  `password` TEXT NOT NULL,
  `avatar` TEXT DEFAULT NULL,
  `last_login` TEXT DEFAULT NULL,
  `type` INTEGER NOT NULL DEFAULT 0,
  `status` INTEGER NOT NULL DEFAULT 1,
  `date_added` TEXT NOT NULL DEFAULT (datetime('now')),
  `date_updated` TEXT DEFAULT NULL
);

-- Seed data
INSERT OR IGNORE INTO `baptismal_list` (`id`, `code`, `fullname`, `date`, `date_created`, `date_updated`) VALUES
(3, 'SQC-2021120001', 'Smith, Samanth Jane B', '2021-12-22', '2021-12-21 11:26:10', NULL),
(4, 'IPH-2021120001', 'Miller, Vince M', '2021-12-24', '2021-12-21 13:16:15', NULL);

INSERT INTO `baptismal_details` (`baptismal_id`, `meta_field`, `meta_value`) VALUES
(3, 'place_of_baptism', 'Sample Address'),
(3, 'officient', 'Rev. Fr. John Daniels'),
(3, 'firstname', 'Samanth Jane'),
(3, 'middlename', 'B'),
(3, 'lastname', 'Smith'),
(3, 'gender', 'Female'),
(3, 'dob', '2021-10-14'),
(3, 'place_of_birth', 'There City'),
(3, 'father_name', 'John D Smith'),
(3, 'mother_name', 'Claire C Blake'),
(3, 'telephone', '09456687912 / 456 4668 9874'),
(3, 'address', 'Here Street, There City, Anywhere, 2306'),
(4, 'place_of_baptism', 'Sample Address 2'),
(4, 'officient', 'Rev. Fr. Dan Espanta'),
(4, 'firstname', 'Vince'),
(4, 'middlename', 'M'),
(4, 'lastname', 'Miller'),
(4, 'gender', 'Male'),
(4, 'dob', '2021-09-15'),
(4, 'place_of_birth', 'Here City'),
(4, 'father_name', 'Mark B Miller'),
(4, 'mother_name', 'Danielle T Lou'),
(4, 'telephone', '0912345689'),
(4, 'address', 'Our Homes, Here City, Overthere, 1014');

INSERT INTO `witness_list` (`baptismal_id`, `fullname`, `address`) VALUES
(3, 'Mike Williams', 'Sample Address 1'),
(3, 'Ana Williams', 'Sample Address 1'),
(3, 'George Wilson', 'Sample Address 2'),
(3, 'Cynthia Wilson', 'Sample Address 2'),
(3, 'Mark Cooper', 'Sample Address 3'),
(3, 'Jenny Cooper', 'Sample Address 4'),
(4, 'John Smith', 'Sample address 23'),
(4, 'Michaela Chan', 'Sample Address 502'),
(4, 'Angeline Lee', 'Sample Address 404'),
(4, 'Jimmy Dela Cruz', 'Sample Address 302');

INSERT OR IGNORE INTO `message_list` (`id`, `fullname`, `contact`, `email`, `message`, `status`, `date_created`) VALUES
(1, 'John D Smith', '091236546798', 'jsmith@sample.com', 'This is a sample inquiry only.', 1, '2021-12-21 13:31:03');

INSERT OR IGNORE INTO `system_info` (`id`, `meta_field`, `meta_value`) VALUES
(1, 'name', 'Online Baptismal Information Management System - PHP'),
(6, 'short_name', 'BIMS - PHP'),
(11, 'logo', 'uploads/logo-1640050010.png'),
(13, 'user_avatar', 'uploads/user_avatar.jpg'),
(14, 'cover', 'uploads/cover-1640050010.png'),
(15, 'content', 'Array'),
(16, 'email', 'info@christianchurch.com'),
(17, 'contact', '09854698789 / 78945632'),
(18, 'from_time', '11:00'),
(19, 'to_time', '21:30'),
(20, 'address', 'XYZ Street, There City, Here, 2306'),
(21, 'church_name', 'Sample Church Name'),
(22, 'religion', 'Roman Catholic');

INSERT OR IGNORE INTO `users` (`id`, `firstname`, `middlename`, `lastname`, `username`, `password`, `avatar`, `last_login`, `type`, `status`, `date_added`, `date_updated`) VALUES
(1, 'Adminstrator', NULL, 'Admin', 'admin', '0192023a7bbd73250516f069df18b500', 'uploads/avatar-1.png?v=1639468007', NULL, 1, 1, '2021-01-20 14:02:37', '2021-12-14 15:47:08'),
(3, 'Claire', NULL, 'Blake', 'cblake', '4744ddea876b11dcb1d169fadf494418', 'uploads/avatar-3.png?v=1639467985', NULL, 2, 1, '2021-12-14 15:46:25', '2021-12-14 15:46:25');

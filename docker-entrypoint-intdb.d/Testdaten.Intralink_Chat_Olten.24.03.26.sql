-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: mysql
-- Erstellungszeit: 17. Feb 2026 um 09:38
-- Server-Version: 8.0.43
-- PHP-Version: 8.2.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Datenbank: `Intralink_Chat_Olten`
--

--
-- Daten für Tabelle `absences`
--

INSERT INTO `absences` (`abkey`, `userid`, `appointmentid`, `is_excused`) VALUES
(1, 1, 2, 0),
(2, 3, 1, 1);

--
-- Daten für Tabelle `announcement`
--

INSERT INTO `announcement` (`ankey`, `content`, `created_at`) VALUES
(1, 'dies ist eine ankündigung!', '2025-12-02 10:24:39'),
(2, 'dies ist eine andere ankündigung c:', '2025-12-02 10:24:39');

--
-- Daten für Tabelle `announcementcalendar`
--

INSERT INTO `announcementcalendar` (`ackey`, `announcementid`, `calendarid`) VALUES
(1, 1, 1),
(2, 1, 2),
(3, 2, 1);

--
-- Daten für Tabelle `appointment`
--

INSERT INTO `appointment` (`apkey`, `description`, `date`, `time`, `roomnumber`) VALUES
(1, 'test', '2024-12-02', '11:00:00', 4),
(2, 'modul', '2024-12-12', '13:15:10', NULL);

--
-- Daten für Tabelle `Branche`
--

INSERT INTO `Branche` (`id`, `Branche`) VALUES
(0, 'Unbestimmte Branche'),
(1, 'Automobilindustrie'),
(2, 'Bauwirtschaft'),
(3, 'Beratung & Consulting'),
(4, 'Bildungswesen'),
(5, 'Chemische Industrie'),
(6, 'Einzelhandel'),
(7, 'Energieversorgung'),
(8, 'Finanzdienstleistungen'),
(9, 'Gastronomie'),
(10, 'Gesundheitswesen'),
(11, 'Grosshandel'),
(12, 'Informationstechnologie'),
(13, 'Landwirtschaft'),
(14, 'Logistik'),
(15, 'Maschinenbau'),
(16, 'Medien & Verlage'),
(17, 'Pharmaindustrie'),
(18, 'Telekommunikation'),
(19, 'Tourismus'),
(20, 'Versicherungen');

--
-- Daten für Tabelle `calendar`
--

INSERT INTO `calendar` (`calkey`, `classname`) VALUES
(1, 'iso23'),
(2, 'ict23');

--
-- Daten für Tabelle `calendarappointment`
--

INSERT INTO `calendarappointment` (`capkey`, `calendarid`, `appointmentid`) VALUES
(1, 1, 1),
(2, 2, 1),
(3, 1, 2);

--
-- Daten für Tabelle `calendaruser`
--

INSERT INTO `calendaruser` (`cukey`, `calendarid`, `userid`) VALUES
(1, 1, 1),
(2, 1, 2),
(3, 2, 3),
(4, 1, 4);

--
-- Daten für Tabelle `chats`
--

INSERT INTO `chats` (`chkey`, `chatname`, `created_at`) VALUES
(1, 'chatiso23', '2025-12-02 10:24:39'),
(2, 'chatict23', '2025-12-02 10:24:39'),
(3, 'testchat', '2025-12-02 10:24:39');

--
-- Daten für Tabelle `chatuser`
--

INSERT INTO `chatuser` (`cukey`, `chatid`, `userid`) VALUES
(1, 1, 1),
(2, 1, 2),
(3, 2, 3),
(4, 1, 4),
(5, 3, 4),
(6, 3, 2);

--
-- Daten für Tabelle `class`
--

INSERT INTO `class` (`clkey`, `classname`) VALUES
(1, 'iso23'),
(2, 'ict23'),
(3, 'ISO24');

--
-- Daten für Tabelle `message`
--

INSERT INTO `message` (`mekey`, `userid`, `chatid`, `sendendate`, `sendentime`, `content`, `media`, `is_deleted`) VALUES
(1, 2, 3, '2024-12-12', '23:10:00', 'hii!', NULL, 0),
(2, 4, 3, '2024-12-01', '11:12:34', 'hallo', NULL, 0),
(3, 1, 1, '2024-11-29', '20:34:21', 'test', NULL, 0),
(4, 3, 2, '2024-11-29', '09:11:16', 'miep', NULL, 0);

--
-- Daten für Tabelle `RechtAllgemein`
--

INSERT INTO `RechtAllgemein` (`id`, `Rechte`) VALUES
(1, 'Alle'),
(2, 'MitKlasse'),
(3, 'MitJahrgang'),
(4, 'Selbst'),
(5, 'Dozent'),
(6, 'Admin');

--
-- Daten für Tabelle `RechtSG`
--

INSERT INTO `RechtSG` (`id`, `Recht`) VALUES
(1, 'APP'),
(2, 'PLT'),
(3, 'ICT'),
(4, 'ALL');

--
-- Daten für Tabelle `Region`
--

INSERT INTO `Region` (`id`, `Region`) VALUES
(1, 'Aargau'),
(2, 'Solothurn'),
(3, 'Zuerich'),
(4, 'BaselS'),
(5, 'Luzern'),
(6, 'Bern'),
(7, 'BaselL'),
(8, 'Uri'),
(9, 'Schwyz'),
(10, 'Obwalden'),
(11, 'Nidwalden'),
(12, 'Appenzell_IR'),
(13, 'Appenzell_AR'),
(14, 'Graubuenden'),
(15, 'Zug'),
(16, 'Jura'),
(17, 'Glarus'),
(18, 'Freiburg'),
(19, 'Neuenburg'),
(20, 'Waadt'),
(21, 'Wallis'),
(22, 'Tessin'),
(23, 'Schaffhausen'),
(24, 'St.Gallen'),
(25, 'Thurgau'),
(26, 'Genf');

--
-- Daten für Tabelle `users`
--

INSERT INTO `users` (`ukey`, `username`, `password`, `email`, `telephone`, `classid`, `acceptedAGB`, `mfatoken`, `profile_pic`, `created_at`, `Rechte_alg`, `Rechte_sg`, `Region_id`, `Adresse`, `ProgSprache`, `Branche`, `MFA`) VALUES
(1, 'maua', '$2y$10$hashedpassword1', 'testemail@miep.ch', '1234567890', 1, '2024-10-24', NULL, '/img/default_profile.png', '2025-12-02 10:24:39', NULL, NULL, NULL, '', NULL, NULL, 0),
(2, 'emtr', '$2y$10$hashedpassword2', 'nichvollständig', '0987654321', 1, NULL, NULL, '/img/default_profile.png', '2025-12-02 10:24:39', NULL, NULL, NULL, '', NULL, NULL, 0),
(3, 'haho', '$2y$10$hashedpassword3', 'testemail3@mau.com', '6574839201', 2, '2023-09-30', NULL, '/img/default_profile.png', '2025-12-02 10:24:39', NULL, NULL, NULL, '', NULL, NULL, 0),
(4, 'soso', '$2y$10$hashedpassword4', 'testemail2@miep.ch', '0192837465', 1, '2023-07-12', 'JNDNDJSIENMEO48AJYWAXMVTIK', '/img/default_profile.png', '2025-12-02 10:24:39', NULL, NULL, NULL, '', NULL, NULL, 0),
(5, 'Kili', '$2y$10$kQPvXY1laew5sno44gA8/eP6GruCKbtBrsYXfmORLHaYTLcKXoBFa', 'kilian_adil@icloud.com', NULL, 3, NULL, NULL, '/img/default_profile.png', '2025-12-04 10:02:02', NULL, NULL, NULL, '', NULL, NULL, 0);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

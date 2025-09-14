USE Intralink_Chat_Olten;

-- 🏫 Zwei Klassen anlegen
INSERT INTO class (classname) VALUES 
  ('iso23'),
  ('ict23');

-- 👤 Vier Test-User (Passwort-Hashes nur Platzhalter!)
INSERT INTO users (
  username, password, email, telephone, classid, acceptedAGB, mfatoken
) VALUES
  ('maua', '$2y$10$hashedpassword1', 'testemail@miep.ch', '1234567890', 1, '2024-10-24', NULL),
  ('emtr', '$2y$10$hashedpassword2', 'nichvollständig',    '0987654321', 1, NULL,           NULL),
  ('haho', '$2y$10$hashedpassword3', 'testemail3@mau.com','6574839201', 2, '2023-09-30', NULL),
  ('soso', '$2y$10$hashedpassword4', 'testemail2@miep.ch','0192837465', 1, '2023-07-12', 'JNDNDJSIENMEO48AJYWAXMVTIK');

-- 💬 Drei Chaträume
INSERT INTO chats (chatname) VALUES
  ('chatiso23'),
  ('chatict23'),
  ('testchat');

-- 👥 Wer sitzt in welchem Chat?
INSERT INTO chatuser (chatid, userid) VALUES
  (1,1),
  (1,2),
  (2,3),
  (1,4),
  (3,4),
  (3,2);

-- 📨 Vier Nachrichten
INSERT INTO message (
  userid, chatid, sendendate, sendentime, content
) VALUES
  (2, 3, '2024-12-12', '23:10:00', 'hii!'),
  (4, 3, '2024-12-01', '11:12:34', 'hallo'),
  (1, 1, '2024-11-29', '20:34:21', 'test'),
  (3, 2, '2024-11-29', '09:11:16', 'miep');

-- 📅 Zwei Termine
INSERT INTO appointment (
  description, date, time, roomnumber
) VALUES
  ('test',  '2024-12-02', '11:00:00', 4),
  ('modul', '2024-12-12', '13:15:10', NULL);

-- 🚫 Abwesenheiten
INSERT INTO absences (
  userid, appointmentid, is_excused
) VALUES
  (1, 2, FALSE),
  (3, 1, TRUE);

-- 📆 Zwei Kalender (z. B. Klassen-Kalender)
INSERT INTO calendar (classname) VALUES
  ('iso23'),
  ('ict23');

-- 👤 Wer hat Zugriff auf welchen Kalender?
INSERT INTO calendaruser (calendarid, userid) VALUES
  (1,1),
  (1,2),
  (2,3),
  (1,4);

-- 🗓️ Termine in Kalender eintragen
INSERT INTO calendarappointment (calendarid, appointmentid) VALUES
  (1,1),
  (2,1),
  (1,2);

-- 📢 Zwei Ankündigungen
INSERT INTO announcement (content) VALUES
  ('dies ist eine ankündigung!'),
  ('dies ist eine andere ankündigung c:');

-- 📣 Ankündigungen zu Kalendern verknüpfen
INSERT INTO announcementcalendar (announcementid, calendarid) VALUES
  (1,1),
  (1,2),
  (2,1);

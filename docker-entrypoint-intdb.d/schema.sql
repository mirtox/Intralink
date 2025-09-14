
-- 💣 Datenbank löschen, wenn vorhanden
DROP DATABASE IF EXISTS Intralink_Chat_Olten;

-- 🧱 Neue Datenbank erstellen und aktivieren
CREATE DATABASE Intralink_Chat_Olten DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE Intralink_Chat_Olten;

-- 🏫 Klassen-Tabelle (z. B. Klasse IT22a)
CREATE TABLE class (
    clkey INT NOT NULL AUTO_INCREMENT,
    classname VARCHAR(50) NOT NULL,
    PRIMARY KEY (clkey)
);

-- 👤 Benutzer-Tabelle (inkl. Passwort-Hash & Profilbild)
CREATE TABLE users (
    ukey INT NOT NULL AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(200) UNIQUE,
    telephone VARCHAR(50) DEFAULT NULL,
    classid INT DEFAULT NULL,
    acceptedAGB DATE DEFAULT NULL,
    mfatoken VARCHAR(50) DEFAULT NULL,
    profile_pic VARCHAR(255) DEFAULT '/img/default_profile.png',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (ukey),
    FOREIGN KEY (classid) REFERENCES class(clkey) ON DELETE SET NULL ON UPDATE CASCADE
);

-- 💬 Chaträume-Tabelle (z. B. Klassengruppen oder privat)
CREATE TABLE chats (
    chkey INT NOT NULL AUTO_INCREMENT,
    chatname VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (chkey)
);

-- 👥 Verknüpfung User <-> Chatraum (mehrere möglich)
CREATE TABLE chatuser (
    cukey INT NOT NULL AUTO_INCREMENT,
    chatid INT NOT NULL,
    userid INT NOT NULL,
    PRIMARY KEY (cukey),
    FOREIGN KEY (chatid) REFERENCES chats(chkey) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (userid) REFERENCES users(ukey) ON DELETE CASCADE ON UPDATE CASCADE
);

-- 📨 Nachrichten mit optionalem Medium (Bild/Video)
CREATE TABLE message (
    mekey INT NOT NULL AUTO_INCREMENT,
    userid INT NOT NULL,
    chatid INT NOT NULL,
    sendendate DATE NOT NULL,
    sendentime TIME NOT NULL,
    content TEXT NOT NULL,
    media VARCHAR(255) DEFAULT NULL,
    is_deleted BOOLEAN DEFAULT FALSE,
    PRIMARY KEY (mekey),
    FOREIGN KEY (userid) REFERENCES users(ukey) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (chatid) REFERENCES chats(chkey) ON DELETE CASCADE ON UPDATE CASCADE
);

-- ❤️ Likes pro Nachricht pro Benutzer (keine Duplikate)
CREATE TABLE message_like (
    mlkey INT NOT NULL AUTO_INCREMENT,
    messageid INT NOT NULL,
    userid INT NOT NULL,
    liked_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (mlkey),
    UNIQUE (messageid, userid),
    FOREIGN KEY (messageid) REFERENCES message(mekey) ON DELETE CASCADE,
    FOREIGN KEY (userid) REFERENCES users(ukey) ON DELETE CASCADE
);

-- 📅 Termine / Meetings
CREATE TABLE appointment (
    apkey INT NOT NULL AUTO_INCREMENT,
    description VARCHAR(255) NOT NULL,
    date DATE NOT NULL,
    time TIME NOT NULL,
    roomnumber INT DEFAULT NULL,
    PRIMARY KEY (apkey)
);

-- 🚫 Abwesenheiten zu Terminen (z. B. entschuldigt)
CREATE TABLE absences (
    abkey INT NOT NULL AUTO_INCREMENT,
    userid INT NOT NULL,
    appointmentid INT NOT NULL,
    is_excused BOOLEAN DEFAULT FALSE,
    PRIMARY KEY (abkey),
    FOREIGN KEY (userid) REFERENCES users(ukey) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (appointmentid) REFERENCES appointment(apkey) ON DELETE CASCADE ON UPDATE CASCADE
);

-- 📆 Kalender-Tabelle (z. B. für Klassen- oder Fachkalender)
CREATE TABLE calendar (
    calkey INT NOT NULL AUTO_INCREMENT,
    classname VARCHAR(50) NOT NULL,
    PRIMARY KEY (calkey)
);

-- 👤 Kalender-User-Zuweisung
CREATE TABLE calendaruser (
    cukey INT NOT NULL AUTO_INCREMENT,
    calendarid INT NOT NULL,
    userid INT NOT NULL,
    PRIMARY KEY (cukey),
    FOREIGN KEY (calendarid) REFERENCES calendar(calkey) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (userid) REFERENCES users(ukey) ON DELETE CASCADE ON UPDATE CASCADE
);

-- 🗓️ Termine zu Kalendern zuweisen
CREATE TABLE calendarappointment (
    capkey INT NOT NULL AUTO_INCREMENT,
    calendarid INT NOT NULL,
    appointmentid INT NOT NULL,
    PRIMARY KEY (capkey),
    FOREIGN KEY (calendarid) REFERENCES calendar(calkey) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (appointmentid) REFERENCES appointment(apkey) ON DELETE CASCADE ON UPDATE CASCADE
);

-- 📢 Ankündigungen (News, Hinweise, Tests etc.)
CREATE TABLE announcement (
    ankey INT NOT NULL AUTO_INCREMENT,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (ankey)
);

-- 📣 Ankündigungen zu Kalendern zuordnen
CREATE TABLE announcementcalendar (
    ackey INT NOT NULL AUTO_INCREMENT,
    announcementid INT NOT NULL,
    calendarid INT NOT NULL,
    PRIMARY KEY (ackey),
    FOREIGN KEY (calendarid) REFERENCES calendar(calkey) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (announcementid) REFERENCES announcement(ankey) ON DELETE CASCADE ON UPDATE CASCADE
);


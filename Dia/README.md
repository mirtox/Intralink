# Intralink Chat Olten

_Intralink Chat Olten_ ist eine moderne, webbasierte Chat-Anwendung, die im Rahmen eines gemeinsamen Projekts von **blerim**, **dan julia** und **daniel** entwickelt wurde. Das Projekt wurde mit PHP, Twig-Templates, Bootstrap und Docker realisiert und bietet Funktionen wie Benutzerregistrierung, Login (mit optionaler Zwei-Faktor-Authentifizierung via Google Authenticator), Chat, Profilbearbeitung, Einstellungen und mehr.

## Features

- **Benutzerverwaltung**
  - **Registrierung:** Benutzer können sich registrieren, wobei Felder wie Benutzername, E-Mail, Klasse/Schule, Passwort und optional ein MFA-Token eingegeben werden.
  - **Login:** Passwortüberprüfung und, falls aktiviert, Zwei-Faktor-Authentifizierung (2FA) mit Google Authenticator.
  - **Profil bearbeiten:** Möglichkeit, das Profil zu aktualisieren und ein eigenes Profilbild hochzuladen.

- **Chat-Funktion**
  - Echtzeit-Chat, in dem Nachrichten mit Datum und Uhrzeit angezeigt werden.
  - Aktionen im Chat: Nachrichten liken (mit einem speziellen "Nice"‑Button und Emoji), editieren und löschen.
  - Beitrag verfassen: Ein Bereich, in dem Benutzer neue Beiträge schreiben und optional Bilder hinzufügen können (über einen kleinen Plus‑Button).

- **Cookie-Banner**
  - Beim ersten Besuch erscheint ein Cookie-Popup, das der Benutzer akzeptieren muss.

- **Einstellungen**
  - Benutzer können verschiedene Einstellungen vornehmen, etwa zum Passwortwechsel, Design, Sprache, Benachrichtigungston und Anzeige in der Rangliste.

- **Docker-Integration**
  - Das Projekt wird über Docker-Compose betrieben, sodass PHP, Nginx und MySQL in Containern laufen.

## Projektstruktur


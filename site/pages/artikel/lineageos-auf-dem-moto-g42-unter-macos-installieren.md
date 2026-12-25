---
title: "Frischer Wind fürs Motorola Moto G42: LineageOS unter macOS installieren"
layout: "article"
abstract: "Anleitung zur Installation von LineageOS 24 (Android 17) auf dem Motorola Moto G42 unter macOS – inklusive Bootloader-Entsperrung, Flash-Vorgang und Troubleshooting bei USB-Problemen."
reading_time: 6
created_at: "2026-12-25 08:00:00"
updated_at: ""
---

Dein Motorola Moto G42 (hawao) bekommt keine offiziellen Updates mehr oder du hast einfach Lust auf ein schlankes, aktuelles Android ohne Hersteller-Ballast? Dann ist ein Custom ROM wie LineageOS 24 (auf Basis von Android 17) genau das Richtige.

Ich habe das Ganze gerade selbst auf meinem Mac durchgezogen – und dabei gemerkt, dass Theorie und Praxis unter macOS manchmal etwas auseinanderdriften. Hier bekommst du die komplette Schritt-für-Schritt-Anleitung, inklusive aller Workarounds, falls dein Mac plötzlich das Smartphone nicht mehr sehen will.

## Kurz vorweg – das solltest du wissen

- **Alles wird gelöscht:** Beim Entsperren des Bootloaders setzt sich das Handy komplett zurück. Mach also vorher unbedingt ein Backup deiner Fotos, Chats und Daten!
- **Check dein Modell:** Diese Anleitung passt für das Moto G42 mit der Modellnummer XT2233-1 oder XT2233-2 (Einstellungen > Über das Telefon).
- **Aktueller Stand:** Dein Gerät sollte vor dem Start auf der letzten offiziellen Android-13-Firmware von Motorola laufen.

## Schritt 1: Den Mac startklar machen (ADB & Fastboot)

Damit dein Mac überhaupt mit dem Smartphone sprechen kann, brauchst du die Android SDK Platform-Tools.

1. Öffne das Terminal auf deinem Mac. Wenn du Homebrew installiert hast, geht das mit einem Einzeiler:

   ```bash
   brew install --cask android-platform-tools
   ```

   (Alternativ lädst du dir die Android SDK Platform-Tools für Mac direkt herunter, entpackst den Ordner und navigierst im Terminal dorthin.)

2. **Kabel-Tipp für M1/M2/M3/M4-Macs:** Neuere Macs sind extrem wählerisch bei USB-Verbindungen. Schnapp dir ein vernünftiges Datenkabel – am besten ein USB-C-auf-USB-C-Kabel direkt am Mac, statt über wackelige USB-Hubs zu gehen.

## Schritt 2: Das Moto G42 vorbereiten

1. Geh auf dem Handy in Einstellungen > Über das Telefon.
2. Tippe 7-mal flott hintereinander auf die Build-Nummer, bis die Meldung aufploppt, dass du jetzt Entwickler bist.
3. Geh zurück zu Einstellungen > System > Entwickleroptionen.
4. Leg dort zwei wichtige Schalter um:
   - **OEM-Entsperrung** (Falls der Punkt ausgegraut ist: Verbinde das Handy kurz mit dem WLAN und gib Motorolas Servern ein paar Stunden oder Tage Zeit, das Gerät freizuschalten).
   - **USB-Debugging**

## Schritt 3: Den Bootloader über Motorola entsperren

1. **Verbindung checken:** Steck das Handy an den Mac, wisch auf dem Smartphone die Benachrichtigungsleiste runter, stell den USB-Modus auf Dateiübertragung (MTP) und tippe im Terminal:

   ```bash
   adb devices
   ```

   Auf dem Handy erscheint ein Pop-up – hier auf Zulassen tippen.

2. **Ab in den Bootloader:**

   ```bash
   adb reboot bootloader
   ```

3. **Geräte-ID auslesen:** Sobald der schwarze Bootloader-Bildschirm mit dem liegenden Android-Roboter erscheint, gibst du ein:

   ```bash
   fastboot oem get_unlock_data
   ```

4. **Puzzle zusammensetzen:** Du bekommst jetzt fünf Zeilen mit Zeichen ausgespuckt. Kopier sie dir, lösch alle Leerzeichen sowie das Wort `(bootloader)` heraus und bau daraus eine einzige, lange Zeichenkette.

5. **Den Code bei Motorola abholen:**
   - Öffne das Motorola Bootloader Unlock Portal (US-Seite). (Hinweis: Viele alte Links im Netz laufen inzwischen ins Leere. Falls dich Motorola automatisch auf eine deutsche oder Schweizer Seite umleitet, öffne einfach ein privates Browserfenster und logg dich zuerst auf der US-Seite ein).
   - Füg deine lange Zeichenkette ein, klick auf prüfen und fordere ganz unten den Unlock Key an. Der Code landet kurz darauf in deinem E-Mail-Postfach.

6. **Feuer frei:** Tippe im Terminal (ersetze `DEIN_CODE` mit dem Key aus der Mail):

   ```bash
   fastboot oem unlock DEIN_CODE
   ```

   (Falls das Terminal dich auffordert, führ den Befehl einfach ein zweites Mal aus.) Bestätige die Warnung auf dem Handy mit den Lautstärketasten und der Power-Taste. Jetzt wird das Gerät plattgemacht.

## Schritt 4: Dateien für LineageOS & Google Apps laden

Hol dir jetzt die passenden Dateien auf deinen Mac:

1. **LineageOS & Recovery-Images:** Aus dem offiziellen LineageOS Wiki für das Moto G42 (hawao) brauchst du:
   - Das aktuelle Installationspaket (`lineage-24.0-...-hawao-signed.zip`)
   - Die drei Image-Dateien: `boot.img`, `dtbo.img` und `vendor_boot.img`

2. **Google Apps (MindTheGapps):** Wenn du auf Apps wie WhatsApp-Backups, deine Banking-App oder Twint angewiesen bist, solltest du unbedingt noch die Google-Dienste von der LineageOS GApps-Seite mitnehmen.
   - **Welche Version?** LineageOS 24 entspricht Android 17 (die LineageOS-Zahl liegt immer 7 Zähler über der Android-Version).
   - **Welche Architektur?** Schnapp dir zwingend die arm64-Datei (z. B. `MindTheGapps-17.0.0-arm64-...zip`), denn im Moto G42 steckt ein 64-Bit-Prozessor.

## Schritt 5: Recovery & LineageOS flashen

1. **Kurz durchklicken:** Nach dem Reset klickst du dich auf dem Handy ohne Konten schnell durch die Ersteinrichtung und aktivierst in den Entwickleroptionen wieder USB-Debugging.

2. **Wieder in den Bootloader:**

   ```bash
   adb reboot bootloader
   ```

3. **Partitionen beschreiben:** Wechsle im Terminal in deinen Download-Ordner (`cd ~/Downloads`) und flashe die drei Images der Reihe nach:

   ```bash
   fastboot flash dtbo dtbo.img
   fastboot flash vendor_boot vendor_boot.img
   fastboot flash boot boot.img
   ```

4. **Ins neue Recovery wechseln:** Wähle auf dem Smartphone mit den Lautstärketasten `Recovery mode` aus und drücke die Power-Taste.

5. **Sauber machen:** Tippe im LineageOS-Recovery auf `Factory reset` > `Format data / factory reset` und bestätige.

6. **LineageOS rüberschieben (Sideload):**
   - Geh zurück ins Hauptmenü und wähle `Apply update` > `Apply from ADB`.
   - Starte die Installation am Mac:

     ```bash
     adb sideload lineage-24.0-DATUM-nightly-hawao-signed.zip
     ```

   - (Keine Panik, wenn der Balken im Terminal bei 47 % einfriert – das ist ein Klassiker. Einfach abwarten, bis das Handy Vollzug meldet).

## Schritt 6: Google Apps (MindTheGapps) nachlegen

Weil das Moto G42 zwei System-Slots (A/B-Partitionen) hat, fragt dich das Recovery direkt nach der Installation: „To install additional packages, you need to reboot recovery first. Do you want to reboot to recovery?“

1. Tipp auf **Yes**, damit das Recovery kurz in den neuen System-Slot wechselt.
2. Wähle nach dem Neustart wieder `Apply update` > `Apply from ADB`.
3. Schieb jetzt die Google Apps hinterher:

   ```bash
   adb sideload MindTheGapps-17.0.0-arm64-DATUM.zip
   ```

4. Bestätige auf dem Smartphone die Signatur-Meldung (`Signature verification failed`) ganz entspannt mit **Yes** (das ist bei GApps völlig normal) und starte das Handy über `Reboot system now` endlich in dein neues System.

## Wenn der Mac streikt: Mein Troubleshooting aus der Praxis

Bei mir lief nicht alles auf Anhieb glatt – plötzlich spuckte `adb devices` nur noch eine leere Liste aus. Falls dein Mac das Handy mittendrin nicht mehr erkennt, helfen diese Tricks:

### 1. Der Mac sieht das Handy im normalen Android nicht mehr

- **USB-Modus umschalten:** Manchmal springt Android heimlich auf Nur laden zurück. Einmal in der Statusleiste auf Dateiübertragung (MTP) oder PTP umschalten weckt die Verbindung oft sofort wieder auf.
- **Hardware-Check:** Mit diesem Befehl prüfst du, ob macOS das Handy überhaupt noch physisch bemerkt:

  ```bash
  system_profiler SPUSBDataType | grep -i -E "motorola|android|moto"
  ```

  Kommt hier gar nichts zurück, hilft oft schon ein Umdrehen des USB-C-Steckers um 180 Grad, ein anderer USB-Port am Mac oder ein vorsichtiges Sauberpusten der Ladebuchse mit einem Zahnstocher aus Holz.

- **macOS-Blockade lösen:** Unter Systemeinstellungen > Datenschutz & Sicherheit > Verbindung von Zubehör erlauben lohnt sich ein Blick, ob der Mac das Zubehör blockiert hat.

### 2. `no devices/emulators found` beim GApps-Flashen im Recovery

Ein kleiner Bug im LineageOS-Recovery des Moto G42 sorgt dafür, dass der USB-Port nach dem `Reboot to Recovery` (Schritt 6) unter macOS manchmal komplett tot bleibt.

- **Der entspannteste Ausweg:** Vergiss das USB-Kabel für diesen letzten Schritt! Kopier die `MindTheGapps-...zip` auf deinem Mac einfach auf eine microSD-Karte, steck sie ins Moto G42 und installiere das Paket im Recovery direkt über `Apply update` > `Choose from SD card`. Da eine externe SD-Karte beim `Format data` nicht angerührt wird, sparst du dir damit jede Menge Nerven.

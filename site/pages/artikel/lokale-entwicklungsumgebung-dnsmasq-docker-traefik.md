---
title: "Lokale Entwicklungsumgebung mit dnsmasq, Docker und Traefik"
layout: "article"
type: "article"
browser_title: "Lokale Entwicklungsumgebung mit dnsmasq, Docker und Traefik // Artikel // Thomas Breuss"
abstract: "Die Zeiten von MAMP, XAMP und anderen Ressourcenintensiven Entwicklungsumgebungen sind glücklicherweise vorbei. In diesem Artikel beschreibe ich, wie mit dnsmasq, Docker und Traefik eine einfache lokale Entwicklungsumgebung aufgebaut werden kann."
reading_time: 5
created_at: "2019-05-01 12:00:00"
updated_at: "2019-05-01 12:00:00"
created_display: " 1. Mai 2019"
updated_display: " 1. Mai 2019"
---

Die Zeiten von MAMP, XAMP und anderen Ressourcenintensiven Entwicklungsumgebungen sind glücklicherweise vorbei. In diesem Artikel beschreibe ich, wie mit dnsmasq, Docker und Traefik eine einfache lokale Entwicklungsumgebung auf einem MacOS Catalina aufgebaut werden kann. 

## Ziele

- Unterstützung für die lokale Entwicklung mehrerer Docker-Dienste mit API-Abhängigkeiten
- Möglichkeit zur Verwendung von * .test-Domainnamen vom Mac-Host
- Möglichkeit, dieselben Domainnamen in Docker-Containern zu verwenden
- Unterstützung für HTTP- und TCP-Routen
- Kein Herumspielen mehr in der /etc/hosts-Datei

## Umgebung

- MacOS Catalina (10.15)
- dnsmasq (2.80)
- Docker Desktop for Mac (2.1)

## Lösungsschritte

- Erstellen einer persistenten Loopback-Interface für IP 10.254.254.254
- Installieren von dnsmasq mit IP 10.254.254.254 für Nameserver und Adressziel
- Starten von Traefik und anderen Container mittels Docker Compose

## Erstellen einer persistenten Loopback-Interface in macOS Catalina

Erstellen eines "launchd" -Dämon, der eine zusätzliche IPv4-Adresse konfiguriert.

~~~bash
cat << EOF | sudo tee -a /Library/LaunchDaemons/ch.tebe.loopback1.plist
<?xml version="1.0" encoding="UTF-8"?>
<!DOCTYPE plist PUBLIC "-//Apple//DTD PLIST 1.0//EN" "http://www.apple.com/DTDs/PropertyList-1.0.dtd">
<plist version="1.0">
  <dict>
    <key>Label</key>
    <string>ch.tebe.loopback1</string>
    <key>ProgramArguments</key>
    <array>
        <string>/sbin/ifconfig</string>
        <string>lo0</string>
        <string>alias</string>
        <string>10.254.254.254</string>
    </array>
    <key>RunAtLoad</key>
    <true/>
  </dict>
</plist>
EOF
~~~

Service starten:

~~~bash
sudo launchctl load /Library/LaunchDaemons/ch.tebe.loopback1.plist
~~~

Überprüfen, dass das ganze läuft:

~~~bash
LaunchDaemons % sudo launchctl list | grep ch.tebe
-   0   ch.tebe.loopback1
~~~

Mac neu starten und Interfaces mittels ifconfig überprüfen:

~~~bash
ifconfig lo0
lo0: flags=8049<UP,LOOPBACK,RUNNING,MULTICAST> mtu 16384
    options=1203<RXCSUM,TXCSUM,TXSTATUS,SW_TIMESTAMP>
    inet 127.0.0.1 netmask 0xff000000
    inet6 ::1 prefixlen 128
    inet6 fe80::1%lo0 prefixlen 64 scopeid 0x1
    inet 10.254.254.254 netmask 0xff000000
    nd6 options=201<PERFORMNUD,DAD>
~~~


## dnsmasq installieren und konfigurieren

Am Einfachsten geht das via Homebrew:

~~~bash
brew update # Always update Homebrew and the formulae first
brew install dnsmasq
~~~

dnsmasq-Service starten:

~~~bash
sudo brew services start dnsmasq
~~~

Datei `/usr/local/etc/dnsmasq.conf` öffnen und folgende Zeile hinzufügen/entkommentieren:

~~~bash
conf-dir=/usr/local/etc/dnsmasq.d,*.conf
~~~

Separate conf-Datei erstellen:

~~~bash
mkdir -p /usr/local/etc/dnsmasq.d
touch /usr/local/etc/dnsmasq.d/development.conf
~~~

Routing-Regel for *.test Domainnamen hinzufügen:

~~~bash
address=/.test/10.254.254.254 
~~~

Eigenen Resolver hinzufügen:

~~~bash
sudo mkdir /etc/resolver
~~~

Eine Datei `/etc/resolver/test` für die *.test Domainnamen erstellen und folgende Zeile hinzufügen:

~~~bash
nameserver 10.254.254.254
~~~

Überprüfen, dass der Resolver registriert ist.

~~~bash
scutil --dns
...
resolver #8
  domain   : test
  nameserver[0] : 10.254.254.254
  flags    : Request A records
  reach    : 0x00030002 (Reachable,Local Address,Directly Reachable Address)
...  
~~~

Das dnsmasq-Setup überprüfen:

~~~bash
ping -c 1 google.com # Make sure you can still access the outside world! 
ping -c 1 mysite.test
ping -c 1 my.other.site.test
~~~


## Docker Desktop installieren

Bei der Installation von Docker Desktop hält man sich am einfachsten an die offizielle Anleitung.

<https://www.docker.com/products/docker-desktop>


## Traefik und andere Container starten

Dazu mein Projekt auf GitHub klonen:

~~~
git clone https://github.com/tbreuss/local-dev.git
~~~

Services mittels Docker Compose starten:

~~~
cd local-dev
docker-compose up
~~~

Überprüfen, dass alles wie erwartet funktioniert.

Die URL `http://whoami.test` mit einem Browser öffnen. 
Die Antwort sollte wie folgt aussehen:

~~~text
Hostname: 7c29d434f709
IP: 127.0.0.1
IP: 172.18.0.2
RemoteAddr: 172.18.0.5:49710
GET / HTTP/1.1
Host: whoami.test
User-Agent: Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_2) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/79.0.3945.88 Safari/537.36
Accept: text/html,application/xhtml+xml,application/xml;q=0.9,image/webp,image/apng,*/*;q=0.8,application/signed-exchange;v=b3;q=0.9
Accept-Encoding: gzip, deflate
Accept-Language: de-DE,de;q=0.9,en-US;q=0.8,en;q=0.7
Cache-Control: max-age=0
Upgrade-Insecure-Requests: 1
X-Forwarded-For: 172.18.0.1
X-Forwarded-Host: whoami.test
X-Forwarded-Port: 80
X-Forwarded-Proto: http
X-Forwarded-Server: edcc555d7d77
X-Real-Ip: 172.18.0.1
~~~

Einen cURL-Aufruf vom neinem Container zum anderen machen:

~~~bash
docker-compose exec adminer curl whoami.test
Hostname: 7c29d434f709
IP: 127.0.0.1
IP: 172.18.0.2
RemoteAddr: 172.18.0.5:49710
GET / HTTP/1.1
Host: whoami.test
User-Agent: curl/7.67.0
Accept: */*
Accept-Encoding: gzip
X-Forwarded-For: 172.18.0.1
X-Forwarded-Host: whoami.test
X-Forwarded-Port: 80
X-Forwarded-Proto: http
X-Forwarded-Server: edcc555d7d77
X-Real-Ip: 172.18.0.1
~~~
 
Dieselben Checks noch einmal nach dem Neustart des Mac machen.

## Weitere Infos

Weitere Infos und eine einfache Docker-Compose Konfiguration findet man in meinem persönlichen GitHub-Repo unter
<https://github.com/tbreuss/local-dev>.

## Danke

Die folgenden Artikel haben mir bei diesem Vorhaben geholfen.
Danke an die Autoren dieser hilfreichen Artikel:: 

- <https://medium.com/@williamhayes/local-dev-on-docker-fun-with-dns-85ca7d701f0a>
- <https://www.stevenrombauts.be/2018/01/use-dnsmasq-instead-of-etc-hosts/>
- <https://blog.felipe-alfaro.com/2017/03/22/persistent-loopback-interfaces-in-mac-os-x/>


---
title: "Moderne JavaScript-Applikationen mit Inertia.js"
layout: "article"
type: "article"
browser_title: "Moderne JavaScript-Applikationen mit Inertia.js // Artikel // Thomas Breuss"
abstract: "Benötigen wir wirklich für jedes moderne und aktuelle Webprojekt eine API inklusive ihrer komplexen Abhängigkeiten?\nMit Inertia.js gibt es ein neues und pragmatisches Framework, das eine Lösung für dieses Dilemma verspricht."
reading_time: 2
created_at: "2020-02-26 11:29:56"
updated_at: "2020-02-26 11:29:56"
created_display: "26. Februar 2020"
updated_display: "26. Februar 2020"
---

![](/media/articles/inertia-head.png)

Benötigen wir wirklich für jedes moderne und aktuelle Webprojekt eine API inklusive ihrer komplexen Abhängigkeiten? Mit Inertia.js gibt es ein neues Framework, das eine Lösung für dieses Dilemma verspricht.

Eine eigenständige API in einer Webapplikation einzusetzen, bringt eine ganze Reihe komplexer Abhängigkeiten mit sich.

- APIs definiert man heutzutage vorzugsweise als REST-Schnittstelle basierend auf der OpenAPI-Spezifikation
- Frontend und Backend werden gerne in zwei separaten SCM-Repositories verwaltet
- Single-Page-Applikation (SPA) benötigen oft eine Authentifizierung und Autorisierung
- der Client benötigt in der Regel ein State-Management
- Building und Deployment werden durch obige Abhängigkeiten aufwändiger und komplexer
- usw.

Diese Aufzählung ist nicht abschliessend. Nicht zu vergessen, dass der ganze Technologie-Stack von den Kollegen im Team verstanden und mitgetragen werden muss.

Eine Lösung für dieses Dilemma verspricht [Inertia.js](https://inertiajs.com). Inertia ist ein neuer und pragmatischer Ansatz, klassische Server-getriebene Webapplikationen zu erstellen. Dabei versteht sich Inertia nicht als Framework, sondern vielmehr als Protokoll. Der Autor [Jonathan Reinink](https://twitter.com/reinink) hat Inertia deshalb auch so entworfen, dass es mit verschiedenen Frameworks optimal eingesetzt werden kann.

Im Prinzip ist Inertia eine Client-seitige Routing-Bibliothek, die im Zusammenspiel mit den verschiedenen Core- und Community-Adaptern eine moderne reaktive Webapplikation ergibt. Aktuell stehen Adapter für die folgenden Frameworks zur Verfügung (Stand 26. Februar 2020):

- React
- Vue.js
- Svelte
- Laravel
- Rails
- ColdBox
- CakePHP
- AspNetCore
- Phoenix Framework
- Yii2

Weil mir der pragmatische Ansatz von Inertia ausgesprochen gut gefällt, habe ich die Probe auf's Exempel gemacht und einen eigenen Community-Adapter für das Yii 2 Framework implementiert (<https://github.com/tbreuss/yii2-inertia>. Und um die Praxistauglichkeit dieses Yii2 Inertia-Adapters zu belegen, habe ich die PingCRM Demo-Applikation von Inertia ebenfalls für das Yii 2 Framework adaptiert (<https://github.com/tbreuss/pingcrm-yii2>).

![](/media/articles/inertia-pingcrm.png)

Eine Live-Demo kann unter <https://pingcrm-yii2.tebe.ch> angesehen werden.

Mein Fazit nach diesen kurzweiligen Open-Source-Abenteuern ist eindeutig: Mit Inertia.js lassen sich SPAs und andere hybride JavaScript-Applikationen deutlich einfacher erstellen. Ein beträchtlicher Teil des Overhead, der bei Projekten anfällt, die aktuellen Standards oder Best-Practice-Boilerplates folgen, kann man sich getrost sparen.

Ist das eine gute Nachricht für uns Software-Entwickler? Ich finde ja.

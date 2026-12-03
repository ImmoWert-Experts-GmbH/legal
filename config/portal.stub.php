<?php

/*
|--------------------------------------------------------------------------
| Rechtstexte: portal-spezifischer Teil
|--------------------------------------------------------------------------
|
| Hier stehen NUR die Angaben, die sich von Portal zu Portal unterscheiden.
|
| Firmendaten (Name, Anschrift, HRB, USt-ID, Kontakt), Aufsichtsbehoerde und
| der Stand der Texte kommen aus dem Paket immowert/legal und lassen sich hier
| bewusst nicht ueberschreiben - der ServiceProvider setzt sie nach dem Merge
| zurueck. Genau daran ist die alte Loesung gescheitert: jede Seite pflegte
| ihre eigene Anschrift, und nach ein paar Jahren stimmte keine mehr.
|
| Adresse oder Firmierung geaendert? Dann im Paket, dort taggen, hier
| "composer update immowert/legal".
|
*/

return [

    /*
    | Wie dieses Portal heisst und wovon es sich abgrenzt.
    |
    | "disclaimer" landet im Impressum, "datenschutz_intro" als erster Absatz
    | der Datenschutzerklaerung. Beide gehoeren gesetzt - der Behoerdenhinweis
    | ist der einzige Teil des Impressums, der pro Portal wirklich anders ist.
    */
    'site' => [
        'name'              => env('LEGAL_SITE_NAME', config('app.name')),
        'url'               => env('LEGAL_SITE_URL', config('app.url')),
        'disclaimer'        => null,
        'datenschutz_intro' => null,
    ],

    /*
    | Was auf DIESEM Portal tatsaechlich passiert.
    |
    | Die Datenschutzerklaerung rendert nur die aktivierten Bloecke und
    | nummeriert die Abschnitte selbst durch. Wer einen Dienst ein- oder
    | ausbaut, muss das Flag mitziehen - sonst beschreibt die Erklaerung
    | etwas, das es nicht gibt (oder verschweigt etwas, das es gibt).
    */
    'services' => [
        'server_logs'     => true,
        'cookies'         => true,
        'umami'           => false,   // selbst gehostete Statistik (umami.10-x.eu)
        'google_ads'      => false,   // Conversion-Tracking
        'google_tag_manager'  => false,   // Ads-Tracking über GTM (nur mit google_ads)
        'google_ads_enhanced' => false,   // Erweiterte Conversions, gehashte E-Mail (nur mit google_ads)
        'google_fonts'    => false,   // false = Schriften liegen im eigenen Bundle
        'google_maps'     => false,   // Karten-iframe
        'kontaktformular' => false,
        'bestellformular' => false,   // Antragsstrecke ueber client.10-x.eu: true = iframe, 'api' = eigenes Formular (Shop-API)
        'dokument_check'  => false,   // kostenlose Dokumentauswertung ueber amtfinder.de
        'vertragsdaten'   => false,
        'paypal'          => false,
        'stripe'          => false,   // Zahlungsabwicklung ueber Stripe
        'openstreetmap'   => false,   // Kartenkacheln von tile.openstreetmap.org
        'adresssuche'     => false,   // Adressvorschlaege ueber LocationIQ (serverseitig)
        'drlocal'         => false,   // DrLocal-Siegel als Bild von drlocal.de
        'registrierung'   => false,
        'kommentare'      => false,
    ],

    /*
    | Hostinganbieter dieses Portals: allinkl | hetzner | hostinger
    */
    'hosting' => [
        'provider' => env('LEGAL_HOSTING', 'allinkl'),
    ],

    /*
    | Pfade der Rechtsseiten. Historisch gibt es /agb und /agbs.
    |
    | "text" bindet eine Route an einen zentral freigegebenen Text
    | ('texts' im Paket). Fehlt die Freigabe, entsteht die Route nicht.
    | Portale mit digitalen Einzeldokumenten (Kasse mit Widerrufsverzicht)
    | stellen die AGB auf 'agb_digital' um und schalten 'widerruf' ein; die
    | Wrapper legal/agb.blade.php bzw. legal/widerruf.blade.php binden dann
    | <x-legal::agb-digital /> bzw. <x-legal::widerruf-digital /> ein.
    */
    'routes' => [
        'impressum'   => ['path' => 'impressum',   'name' => 'impressum',   'enabled' => true],
        'datenschutz' => ['path' => 'datenschutz', 'name' => 'datenschutz', 'enabled' => true],
        'agb'         => ['path' => 'agb',         'name' => 'agb',         'enabled' => true],
        'widerruf'    => ['path' => 'widerruf',    'name' => 'widerruf',    'enabled' => false, 'text' => 'widerruf_digital'],
    ],

];

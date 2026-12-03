<?php

/*
|--------------------------------------------------------------------------
| Zentrale Rechtstexte der ImmoWert Experts GmbH
|--------------------------------------------------------------------------
|
| Diese Datei ist die *einzige* Stelle, an der Firmendaten gepflegt werden.
| Die Bloecke unter "company" gelten fuer alle Portale und werden bewusst
| NICHT pro Seite ueberschrieben - eine Aenderung hier (z. B. neue Anschrift)
| wird durch "composer update immowert/legal" auf allen Portalen wirksam.
|
| Pro Portal gehoeren nur die Bloecke "site" und "services" in die lokale
| config/immowert-legal.php bzw. in die .env. Alles andere bleibt zentral.
|
*/

return [

    /*
    |--------------------------------------------------------------------------
    | Firmendaten (zentral - nicht pro Portal aendern)
    |--------------------------------------------------------------------------
    */
    'company' => [
        'name'           => 'ImmoWert Experts GmbH',
        'prefix'         => 'Ingenieurbüro',
        'street'         => 'Clara-Zetkin-Str. 10A',
        'postal_code'    => '01796',
        'city'           => 'Pirna',
        'country'        => 'Deutschland',
        'email'          => 'hi@iw24.eu',
        'phone'          => null,
        'fax'            => '03501 790 460 1',
        'register'       => 'HRB 36565',
        'register_court' => 'Amtsgericht Dresden',
        'vat_id'         => 'DE311706045',
        'represented_by' => ['Stephanie Pilz', 'Dennis Pilz'],
        'dpo'            => 'Der Datenschutzbeauftragte im Unternehmen ist die Geschäftsführung.',
    ],

    /*
    |--------------------------------------------------------------------------
    | Aufsichtsbehoerde (zentral)
    |--------------------------------------------------------------------------
    */
    'authority' => [
        // Bezeichnung ohne Artikel - der Satz im Text stellt "die" davor.
        // Die Behoerde heisst seit der Umbenennung so; die frueheren Angaben
        // ("Saechsischer Datenschutzbeauftragter", saechsdsb.de) sind ueberholt.
        'name'    => 'Sächsische Datenschutz- und Transparenzbeauftragte',
        'address' => 'Devrientstraße 5, 01067 Dresden',
        'url'     => 'https://www.datenschutz.sachsen.de/',
    ],

    /*
    |--------------------------------------------------------------------------
    | Portal-spezifisch (gehoert in die lokale config des jeweiligen Portals)
    |--------------------------------------------------------------------------
    |
    | "disclaimer" ist der Behoerden-Abgrenzungshinweis. Er MUSS pro Portal
    | gesetzt werden, weil er beschreibt, wovon sich das Portal abgrenzt
    | (Grundbuchamt / Katasteramt / Gutachterausschuss / ...).
    |
    */
    'site' => [
        'name'       => env('LEGAL_SITE_NAME'),
        'url'        => env('LEGAL_SITE_URL'),
        'disclaimer' => null,
    ],

    /*
    |--------------------------------------------------------------------------
    | Verarbeitungen, die auf DIESEM Portal tatsaechlich stattfinden
    |--------------------------------------------------------------------------
    |
    | Die Datenschutzerklaerung rendert ausschliesslich die hier aktivierten
    | Bloecke. Was hier auf false steht, taucht im Text nicht auf - damit
    | steht in keiner Erklaerung mehr ein Dienst, den es auf der Seite gar
    | nicht gibt (Altlast der uebernommenen Textbausteine).
    |
    */
    'services' => [
        'server_logs'      => true,
        'cookies'          => true,
        'umami'            => false,   // selbst gehostete Statistik (umami.10-x.eu) - einziges Analysewerkzeug
        'google_ads'       => false,
        'google_tag_manager' => false,
        'google_ads_enhanced' => false,
        'google_fonts'     => false,   // false = Schriften liegen im eigenen Bundle
        'google_maps'      => false,
        'kontaktformular'  => false,
        'bestellformular'  => false,   // Antragsstrecke ueber client.10-x.eu: true = iframe, 'api' = eigenes Formular (Shop-API)
        'adresssuche'      => false,   // Adressvorschlaege ueber LocationIQ (serverseitig)
        'drlocal'          => false,   // DrLocal-Siegel als Bild von drlocal.de
        'dokument_check'   => false,   // kostenlose Dokumentauswertung ueber amtfinder.de
        'vertragsdaten'    => false,
        'paypal'           => false,
        'registrierung'    => false,
        'kommentare'       => false,
    ],

    /*
    |--------------------------------------------------------------------------
    | Hosting
    |--------------------------------------------------------------------------
    */
    'hosting' => [
        'provider' => env('LEGAL_HOSTING', 'allinkl'),
    ],

    'hosting_providers' => [
        'allinkl' => [
            'name'     => 'ALL-INKL.COM - Neue Medien Münnich, Inhaber René Münnich',
            'address'  => 'Hauptstraße 68, 02742 Friedersdorf',
            'location' => 'Rechenzentrum in Deutschland',
        ],
        'hetzner' => [
            'name'     => 'Hetzner Online GmbH',
            'address'  => 'Industriestr. 25, 91710 Gunzenhausen',
            'location' => 'Rechenzentrum in Deutschland',
        ],
        'hostinger' => [
            'name'     => 'Hostinger International Ltd.',
            'address'  => '61 Lordou Vironos Street, 6023 Larnaca, Zypern',
            'location' => 'Serverstandort Deutschland',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Routen, die Legal::routes() registriert
    |--------------------------------------------------------------------------
    |
    | Pfade sind pro Portal anpassbar (historisch gibt es /agb und /agbs).
    | "enabled" schaltet eine Seite ab, wenn ein Portal sie nicht braucht.
    |
    */
    'routes' => [
        'impressum'   => ['path' => 'impressum',   'name' => 'impressum',   'enabled' => true],
        'datenschutz' => ['path' => 'datenschutz', 'name' => 'datenschutz', 'enabled' => true],
        'agb'         => ['path' => 'agb',         'name' => 'agb',         'enabled' => true],
        'widerruf'    => ['path' => 'widerruf',    'name' => 'widerruf',    'enabled' => false, 'text' => 'widerruf_digital'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Freigegebene Texte (zentral)
    |--------------------------------------------------------------------------
    |
    | Welche Texte inhaltlich freigegeben sind. Eine Route mit "text" (siehe
    | portal.stub.php) registriert Legal::routes() nur, wenn ihr Text hier auf
    | true steht - ein Portal kann so keinen leeren Slot ausliefern und auch
    | keinen Text selbst freischalten (der Block ist zentral wie "company").
    |
    | agb               - AGB der Bestellportale (components/agb.blade.php)
    | agb_digital       - AGB fuer digitale Einzeldokumente, nicht amtlich
    |                     (Slot components/agb-digital.blade.php, Text fehlt)
    | widerruf_digital  - Widerrufsbelehrung fuer digitale Inhalte mit
    |                     Muster-Widerrufsformular
    |                     (Slot components/widerruf-digital.blade.php, Text fehlt)
    |
    */
    'texts' => [
        'impressum'        => true,
        'datenschutz'      => true,
        'agb'              => true,
        'agb_digital'      => false,
        'widerruf_digital' => false,
    ],

    /*
    |--------------------------------------------------------------------------
    | Checkbox-Wortlaute (zentral)
    |--------------------------------------------------------------------------
    |
    | Freigegebene Wortlaute fuer Bestellstrecken; null = noch nicht
    | freigegeben (das Portal zeigt dann seinen markierten Entwurf).
    |
    | terms              - Zustimmung zu den AGB, Kenntnisnahme Datenschutz
    | early_performance  - Verlangen der Bereitstellung vor Ablauf der
    |                      Widerrufsfrist (§ 356 Abs. 5 BGB)
    |
    */
    'consents' => [
        'terms'             => null,
        'early_performance' => null,
    ],

    /*
    |--------------------------------------------------------------------------
    | Stand der Texte
    |--------------------------------------------------------------------------
    |
    | Wird unter jedem Rechtstext ausgegeben. So ist auf jedem Portal von
    | aussen sichtbar, welche Paketversion dort ausgeliefert wird - eine Seite,
    | die beim Deploy vergessen wurde, faellt sofort auf.
    |
    */
    'version' => '1.6.0',
    'stand'   => '2026-12-03',

];

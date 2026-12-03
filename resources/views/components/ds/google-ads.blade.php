@php $svc = (array) config('immowert-legal.services'); @endphp
<h3>Google Ads und Conversion-Tracking</h3>
<p>
    Wir schalten Anzeigen über Google Ads der Google Ireland Limited, Gordon House, Barrow Street, Dublin 4,
    Irland („Google“). Mit Ihrer Einwilligung nutzen wir das Conversion-Tracking von Google Ads, um zu messen,
    ob ein Besuch über eine unserer Anzeigen zu einer Bestellung führt. Dabei speichert Google ein Cookie auf
    Ihrem Endgerät (zum Beispiel „_gcl_au“, Laufzeit bis zu 90 Tage), über das erkannt wird, dass Sie über
    eine Anzeige zu uns gekommen sind. Verarbeitet werden dabei Ihre IP-Adresse, Angaben zu Browser und
    Gerät, die aufgerufenen Seiten und die Kennung des Anzeigenklicks. Schließen Sie eine Bestellung ab,
    übermitteln wir zusätzlich Bestellnummer, Bestellwert und Produktbezeichnung. Wir erhalten von Google
    nur zusammengefasste Statistiken, mit denen sich Nutzer nicht persönlich identifizieren lassen.
</p>
@if ($svc['google_tag_manager'] ?? false)
    <p>
        Eingebunden wird das Conversion-Tracking über den Google Tag Manager, ebenfalls von Google. Der Tag
        Manager lädt die Messung, setzt selbst keine Cookies und wertet keine Nutzungsdaten aus. Wir laden ihn
        erst, nachdem Sie eingewilligt haben.
    </p>
@endif
@if ($svc['google_ads_enhanced'] ?? false)
    <p>
        Erweiterte Conversions: Schließen Sie nach Ihrer Einwilligung eine Bestellung ab, übermitteln wir
        außerdem Ihre E-Mail-Adresse an Google, und zwar nur als Hashwert (SHA-256, eine nicht umkehrbare
        Prüfsumme, die bereits in Ihrem Browser bzw. auf unserem Server gebildet wird). Google gleicht den
        Hashwert mit eigenen Daten ab, um die Bestellung der Anzeige zuzuordnen, auch wenn das Cookie fehlt.
        Ihre E-Mail-Adresse im Klartext erhält Google von uns nicht.
    </p>
@endif
<p>
    Google verarbeitet diese Daten als eigenständiger Verantwortlicher (Google Ads Controller-Controller Data
    Protection Terms) und kann sie auch an die Google LLC in den USA übermitteln. Die Google LLC ist nach dem
    EU-US Data Privacy Framework zertifiziert; die Übermittlung stützt sich auf den Angemessenheitsbeschluss
    der EU-Kommission (Art. 45 DSGVO).
</p>
<p>
    Rechtsgrundlage ist Ihre Einwilligung nach § 25 Abs. 1 TDDDG und Art. 6 Abs. 1 lit. a DSGVO. Ohne
    Einwilligung findet kein Conversion-Tracking statt. Sie können die Einwilligung jederzeit mit Wirkung für
    die Zukunft über die Cookie-Einstellungen dieser Website widerrufen. Mehr zum Datenschutz bei Google unter
    <a href="https://policies.google.com/privacy" target="_blank" rel="noopener">policies.google.com/privacy</a>.
</p>

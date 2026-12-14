<?php

return [
    'heading' => 'Planen Sie Ihr nächstes Abenteuer.',
    'intro' => 'Teilen Sie uns einige Details zu Ihren Reiseplänen mit und bereiten Sie eine Anfrage vor, die Sie direkt an :company senden können. Diese Website nimmt keine Onlinebuchungen oder Zahlungen entgegen.',
    'form_heading' => 'Bereiten Sie Ihre Reiseanfrage vor',
    'required_help' => 'Mit * markierte Felder sind Pflichtfelder. Lassen Sie noch offene Reisedetails frei. Anzahlen müssen ganze Zahlen zwischen 1 und 10.000 sein.',
    'travel_details' => 'Reisedetails',
    'school_toggle' => 'Diese Anfrage ist für eine Schulgruppe.',
    'school_heading' => 'Angaben zur Schulgruppe',
    'school_help' => 'Geben Sie nur die erwachsene Kontaktperson der Schule und allgemeine Anforderungen der Gruppe an. Tragen Sie keine einzelnen Schülernamen, Geburtsdaten, Passdaten, Gesundheitsinformationen oder Ausweisdokumente ein.',
    'no_packages' => 'Sie können auch ohne Auswahl eines Angebots anfragen. Erzählen Sie uns, welches Reiseerlebnis Sie sich vorstellen.',
    'review_heading' => 'Prüfen Sie Ihre Anfrage',
    'preview_label' => 'Vorbereitete Anfragenachricht',
    'handoff_heading' => 'Bevor Sie den Kontaktdienst öffnen',
    'handoff' => [
        'email' => 'Ihr E-Mail-Programm öffnet sich mit der vorbereiteten Anfrage. Prüfen und versenden Sie diese selbst. Diese Website hat keine Nachricht versendet.',
        'whatsapp' => 'WhatsApp öffnet sich mit der vorbereiteten Anfrage. Prüfen und versenden Sie diese selbst. Diese Website hat keine Nachricht versendet.',
    ],
    'handoff_help' => 'Falls sich Ihr Kontaktprogramm nicht öffnet oder die Anfrage für einen App-Link zu lang ist, kopieren Sie die Nachricht und nutzen Sie die direkten Kontaktmöglichkeiten unten.',
    'open_email' => 'E-Mail-Programm öffnen',
    'open_whatsapp' => 'WhatsApp öffnen',
    'link_failed' => 'Dieser Kontaktlink konnte nicht vorbereitet werden. Kopieren Sie die Nachricht und kontaktieren Sie uns direkt.',
    'direct_heading' => 'Möchten Sie uns lieber direkt kontaktieren?',
    'direct_help' => 'Sie können uns direkt anrufen oder eine E-Mail schreiben, ohne dieses Formular auszufüllen.',
    'no_javascript' => 'Für die Nachrichtenvorbereitung ist JavaScript erforderlich. Bitte nutzen Sie die direkten Kontaktlinks unten.',
    'fields' => [
        'name' => 'Vollständiger Name',
        'service' => 'Gewünschte Leistung',
        'package' => 'Urlaubsangebot',
        'destination' => 'Bevorzugtes Reiseziel',
        'period' => 'Bevorzugtes Reisedatum oder Reisezeitraum',
        'travellers' => 'Anzahl der Reisenden',
        'message' => 'Weitere Wünsche',
        'school' => 'Name der Schule',
        'representative' => 'Name der Kontaktperson',
        'students' => 'Ungefähre Anzahl der Schülerinnen und Schüler',
        'school_period' => 'Bevorzugter Reisezeitraum',
        'school_requirements' => 'Allgemeine Anforderungen der Schulgruppe',
    ],
    'options' => [
        'select_service' => 'Leistung auswählen',
        'general' => 'Allgemeine Anfrage',
        'flexible' => 'Flexibel / Nach Vereinbarung',
        'select_package' => 'Angebot auswählen (optional)',
    ],
    'placeholders' => [
        'name' => 'Geben Sie Ihren Namen ein',
        'destination' => 'Wohin möchten Sie reisen?',
        'message' => 'Erzählen Sie uns von Ihren Reiseplänen…',
        'school' => 'Geben Sie den Namen der Schule ein',
    ],
    'actions' => [
        'prepare' => 'Anfrage vorbereiten',
        'email' => 'E-Mail-Anfrage vorbereiten',
        'whatsapp' => 'Über WhatsApp senden',
        'copy' => 'Anfrage kopieren',
        'call' => 'Anrufen',
    ],
    'validation' => [
        'heading' => 'Bitte prüfen Sie die folgenden Felder.',
        'required' => '{field} ist erforderlich.',
        'too_long' => '{field} darf höchstens {max} Zeichen enthalten.',
        'name' => 'Bitte geben Sie Ihren Namen ein',
        'service' => 'Bitte wählen Sie eine Leistung aus',
        'number' => 'Bitte geben Sie eine ganze Zahl zwischen 1 und 10.000 ein.',
        'message' => 'Bitte kürzen Sie Ihre Nachricht',
        'package' => 'Bitte wählen Sie ein gültiges Angebot aus',
    ],
    'privacy_notice' => 'Ihre Eingaben werden in Ihrem Browser verarbeitet und von diesem Anfrageformular nicht gespeichert. Wenn Sie E-Mail oder WhatsApp wählen, öffnet sich der jeweilige Dienst mit Ihrer vorbereiteten Nachricht. Prüfen und versenden Sie diese selbst. Geben Sie keine Passdaten, Gesundheitsdaten oder personenbezogenen Daten von Kindern ein. Weitere Informationen finden Sie in unserer Datenschutzerklärung.',
    'confirmation_notice' => 'Eine Anfrage bestätigt weder die Verfügbarkeit noch eine Buchung. Reisearrangements und Zahlungsbedingungen werden direkt mit :company vereinbart.',
    'copied' => 'Anfrage in die Zwischenablage kopiert.',
    'copy_failed' => 'Automatisches Kopieren nicht möglich. Bitte markieren und kopieren Sie die Nachricht.',
    'message_template' => 'Guten Tag {company},

ich möchte folgende Leistung anfragen:
Leistung: {service}
Angebot: {package}
Name: {name}
Reiseziel: {destination}
Bevorzugter Reisezeitraum: {period}
Anzahl der Reisenden: {travellers}
Schule: {school}
Kontaktperson: {representative}
Ungefähre Schülerzahl: {students}
Allgemeine Anforderungen der Schulgruppe: {school_requirements}
Weitere Wünsche: {message}

Bitte senden Sie mir weitere Informationen und ein Angebot. Vielen Dank.',
    'email_subject' => 'Reiseanfrage — {service}',
];

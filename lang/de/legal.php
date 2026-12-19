<?php

return [
    'impressum' => 'Impressum',
    'privacy' => 'Datenschutzerklärung',
    'pending' => 'Die rechtlichen Informationen müssen noch durch das Unternehmen und eine qualifizierte Rechtsberatung geprüft werden. Diese vorläufige Seite ist kein vollständiges Impressum und keine vollständige Datenschutzerklärung.',
    'template_description' => 'Entwurfsstruktur zur Prüfung durch das Unternehmen und eine qualifizierte Rechtsberatung.',
    'review_heading' => 'Vorlage im Entwurf — Freigabe steht aus',
    'launch_blocker' => 'Die fehlenden Angaben und freigegebenen endgültigen Texte müssen vor dem öffentlichen Start ergänzt werden.',
    'contents' => 'Auf dieser Seite',
    'supply_heading' => 'Noch bereitzustellen und freizugeben',
    'contact_heading' => 'Bisher bereitgestellter Geschäftskontakt',
    'contact_note' => 'Diese Kontaktmöglichkeiten und der Ort ersetzen weder die fehlende rechtliche Identität noch eine ladungsfähige Anschrift oder die Angaben zum datenschutzrechtlich Verantwortlichen.',
    'impressum_sections' => [
        'identity' => [
            'heading' => 'Rechtliche Unternehmensidentität und Anschrift',
            'description' => 'Geschäftsname und Ort sind bekannt. Der genaue rechtliche Betreiber und die vollständige Geschäftsanschrift sind noch nicht bestätigt.',
            'required' => ['Vollständiger rechtlicher Name, gegebenenfalls Rechtsform und ladungsfähige Geschäftsanschrift.', 'Freigegebene rechtliche Kontaktangaben; keine vermutete Büroadresse einsetzen.'],
        ],
        'representation' => [
            'heading' => 'Vertretungsberechtigung',
            'description' => 'Die Biografie der Gründerin legt nicht fest, wer das Unternehmen rechtlich vertritt.',
            'required' => ['Vertretungsberechtigte Person und Funktion, soweit für die bestätigte Rechtsform erforderlich.', 'Rechtliche Prüfung weiterer gegebenenfalls erforderlicher Verantwortlichkeitsangaben.'],
        ],
        'registration' => [
            'heading' => 'Registerangaben, soweit zutreffend',
            'description' => 'Registernummer, Register und Registergericht wurden nicht mitgeteilt.',
            'required' => ['Zutreffendes Register, Registernummer und zuständige Registerbehörde beziehungsweise zuständiges Registergericht.', 'Bestätigung, welche Registerangaben für das tatsächliche Unternehmen erforderlich sind.'],
        ],
        'tax' => [
            'heading' => 'Steuerliche Identifikationsangaben, soweit zutreffend',
            'description' => 'In dieser Vorlage wird keine steuerliche Identifikationsnummer eingesetzt.',
            'required' => ['Bestätigte Umsatzsteuer- oder Wirtschafts-Identifikationsangaben, soweit zu veröffentlichen.', 'Rechtliche Prüfung der erforderlichen Kennungen; keine nicht benötigten privaten Steuerkennungen veröffentlichen.'],
        ],
        'regulated_services' => [
            'heading' => 'Leistungsbezogene rechtliche Angaben',
            'description' => 'Das Unternehmen muss seine tatsächliche Rolle bei Reisearrangements, Versicherungsunterstützung und Visaorientierung bestätigen.',
            'required' => ['Zuständige Aufsichtsbehörde, Zulassungs- und berufsrechtliche Angaben nur, soweit bestätigt und erforderlich.', 'Prüfung der Veranstalter- beziehungsweise Vermittlerpflichten sowie zutreffender Verbraucherinformationen oder Streitbeilegungshinweise.'],
        ],
    ],
    'privacy_sections' => [
        'controller' => [
            'heading' => 'Identität des datenschutzrechtlich Verantwortlichen',
            'description' => 'Die genaue für die Verarbeitung verantwortliche Rechtsperson ist noch nicht bestätigt. Ein Geschäftsname oder eine Gründerinnenbiografie reicht zum Ausfüllen dieses Abschnitts nicht aus.',
            'required' => ['Rechtliche Identität, ladungsfähige Anschrift und Datenschutzkontakt des Verantwortlichen.', 'Angaben zur Vertretung und zu Datenschutzbeauftragten, soweit erforderlich.'],
        ],
        'hosting' => [
            'heading' => 'Hostinganbieter und Empfänger',
            'description' => 'Die Produktionshosting-Vereinbarung steht noch aus; ein voraussichtlicher Anbieter darf nicht als vertraglich beauftragter Anbieter dargestellt werden.',
            'required' => ['Vertragliche Anbieter-Rechtsperson, Hostingstandorte, Auftragsverarbeiter und relevante Unterauftragsverarbeiter.', 'Verarbeitungsvereinbarungen, Zwecke, Rechtsgrundlagen und gegebenenfalls Garantien für internationale Übermittlungen der tatsächlichen Bereitstellung.'],
        ],
        'logs' => [
            'heading' => 'Serverzugriffs- und Anwendungsprotokolle',
            'description' => 'Bestätigen Sie die tatsächliche Protokollierung mit dem Hostinganbieter, bevor erfasste Anfragedaten oder Aufbewahrungszeiten beschrieben werden.',
            'required' => ['Tatsächlich protokollierte Felder, etwa IP-Adresse, Anfragezeit, URL, Status und Browserangaben, soweit erfasst.', 'Zwecke, Rechtsgrundlage, Zugriffsberechtigung, Aufbewahrung/Löschung sowie Umgang mit Fehlerprotokollen und Sicherungen.'],
        ],
        'cookies' => [
            'heading' => 'Sitzungs-, Sicherheits- und Authentifizierungscookies',
            'description' => 'Die Anwendung nutzt Laravel-Sitzungen und CSRF-Schutz. Die Administratoranmeldung unterstützt eine gewählte Angemeldet-bleiben-Option; die Verwaltungsoberfläche unterstützt gespeicherte Anzeigeeinstellungen. Endgültige Texte zu Cookies, Gerätespeichern und Einwilligungen erfordern eine Prüfung der tatsächlich bereitgestellten Technologien.',
            'required' => ['Tatsächliche Cookie- und Administratoreinstellungsspeicher, Zwecke, Laufzeiten, Geltungsbereiche und Sicherheitsattribute einschließlich etwaiger Administrator-Authentifizierungscookies.', 'Dokumentierte Erforderlichkeits-/Ausnahme- oder Einwilligungsprüfung je Technologie. Ein Banner weder pauschal voraussetzen noch pauschal ausschließen.'],
        ],
        'direct_contact' => [
            'heading' => 'Direkter Telefon- und E-Mail-Kontakt',
            'description' => 'Besucherinnen und Besucher können das Unternehmen über ihre Telefon- oder E-Mail-Anwendung kontaktieren. Der Umgang mit eingehenden Mitteilungen ist getrennt vom Websiteformular zu dokumentieren.',
            'required' => ['Verarbeitete Anruf-/E-Mail-Daten und nachfolgende Gespräche, Zwecke, Rechtsgrundlagen und Empfänger/Anbieter.', 'Postfach- und Anrufaufzeichnungspraxis, Zugriffe, Aufbewahrung, Löschung und gegebenenfalls internationale Übermittlungen.'],
        ],
        'enquiry' => [
            'heading' => 'Lokale Anfragevorbereitung und Zwischenablage',
            'description' => 'Das Anfrageformular bereitet Text im Arbeitsspeicher Ihres Browsers vor. Seine Eingaben werden weder an diese Website gesendet noch dort gespeichert. Nur auf Wunsch wird in die Gerätezwischenablage kopiert. Das Öffnen eines Kontaktlinks übergibt vorbereitete Inhalte an den gewählten Dienst; Sie versenden die Nachricht selbst.',
            'required' => ['Prüfung dieser tatsächlichen Browserfunktionen und der Erläuterung freiwilligen Kopierens beziehungsweise externer Übergabe.', 'Freigegebener Text zur Abgrenzung lokaler Vorbereitung von der späteren Verarbeitung eingegangener Mitteilungen durch das Unternehmen.'],
        ],
        'whatsapp' => [
            'heading' => 'Externe WhatsApp-Links',
            'description' => 'WhatsApp wird direkt verlinkt und nicht eingebettet. Das Aktivieren eines externen Kontaktlinks kann Anfrage-/Gerätedaten und eine vorausgefüllte Nachricht an den Anbieter übermitteln. Die Website bestätigt keine Zustellung.',
            'required' => ['Tatsächliche Anbieteridentität, Verarbeitungsrollen, geltende Bedingungen/Datenschutzhinweise sowie Zwecke und Rechtsgrundlagen.', 'Relevante Empfänger, internationale Übermittlungen und Aufbewahrungs-/Löschpraxis für Unternehmensgespräche.'],
        ],
        'social' => [
            'heading' => 'Externe Social-Media-Links',
            'description' => 'Die Profile auf Instagram und TikTok werden direkt verlinkt. Es ist keine Social-Media-Einbettung installiert. Das Aktivieren eines Profillinks öffnet den externen Anbieter und kann Anfrage- und Gerätedaten an diesen Anbieter übermitteln.',
            'required' => ['Bestätigte Profile und Anbieter, Datenschutzhinweise, Rollen sowie zutreffende Zwecke und Rechtsgrundlagen.', 'Prüfung externer Verarbeitung und Übermittlungen vor Aktivierung von Profilen oder weiteren Technologien.'],
        ],
        'retention' => [
            'heading' => 'Aufbewahrung und Löschung',
            'description' => 'Es wird keine pauschale Aufbewahrungsfrist erfunden. Tatsächliche Fristen oder Kriterien müssen zur Unternehmens-, Hosting- und Kommunikationspraxis passen.',
            'required' => ['Fristen oder Kriterien für Protokolle, Sitzungen/Authentifizierung, E-Mail- und WhatsApp-Kommunikation sowie Sicherungen.', 'Zutreffende gesetzliche Aufbewahrungspflichten, Löschverfahren und verantwortliche Personen.'],
        ],
        'rights' => [
            'heading' => 'Anwendbare Betroffenenrechte',
            'description' => 'Der endgültige Text muss Rechte und Voraussetzungen erläutern: Auskunft, Berichtigung, Löschung, Einschränkung, Übertragbarkeit, Widerspruch, Widerruf einer zugrunde gelegten Einwilligung und Beschwerden.',
            'required' => ['Rechtlich freigegebene Erläuterung der für die tatsächliche Verarbeitung geltenden Rechte.', 'Kontaktweg und Verfahren für Anträge sowie relevante verarbeitungsspezifische Angaben.'],
        ],
        'authority' => [
            'heading' => 'Relevante Datenschutzaufsichtsbehörde',
            'description' => 'Die passende Behörde und ihre aktuellen Kontaktdaten sind anhand des tatsächlichen Verantwortlichen und der Zuständigkeit zu bestätigen. Die Ortsangabe allein vervollständigt diesen Abschnitt nicht.',
            'required' => ['Bestätigte Aufsichtsbehörde und offizielle Kontaktinformationen.', 'Freigegebene Erläuterung des Beschwerdewegs und weiterer gegebenenfalls anwendbarer Rechtsbehelfe.'],
        ],
    ],
];

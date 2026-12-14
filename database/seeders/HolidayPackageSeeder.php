<?php

namespace Database\Seeders;

use App\Enums\HolidayPackageCategory;
use App\Enums\HolidayPackagePriceType;
use App\Enums\HolidayPackageStatus;
use App\Models\HolidayPackage;
use Illuminate\Database\Seeder;

class HolidayPackageSeeder extends Seeder
{
    public function run(): void
    {
        // Preserve edits and deliberate soft deletions on every subsequent run.
        HolidayPackage::withTrashed()->firstOrCreate(
            ['slug' => 'secondary-school-summer-excursion'],
            [
                'category' => HolidayPackageCategory::EducationalTravel,
                'status' => HolidayPackageStatus::Draft,
                'is_featured' => true,
                'published_at' => null,
                'sort_order' => 0,
                'price_type' => HolidayPackagePriceType::OnRequest,
                'price_amount' => null,
                'currency' => null,
                'cover_image' => null,
                'cover_image_alt' => null,
                'gallery_images' => [],
                'itinerary' => null,
                'exclusions' => null,
                'title' => [
                    'en' => 'Secondary School Summer Excursion',
                    'de' => 'Sommerexkursion für weiterführende Schulen',
                ],
                'short_description' => [
                    'en' => 'An enriching educational and recreational summer travel experience designed to help secondary school students learn beyond the classroom, explore new environments and build confidence.',
                    'de' => 'Eine bereichernde Bildungs- und Freizeitreise in den Sommerferien, bei der Schülerinnen und Schüler außerhalb des Klassenzimmers lernen, neue Umgebungen entdecken und Selbstvertrauen entwickeln können.',
                ],
                'overview' => [
                    'en' => 'Mercy Travel & Tours proposes a structured summer excursion combining education, recreation, cultural exposure and personal development. Students have opportunities to explore new environments, experience different cultures and create lasting memories. The destination and itinerary will be discussed with participating schools to suit students’ needs and interests.',
                    'de' => 'Mercy Travel & Tours schlägt eine strukturierte Sommerexkursion vor, die Bildung, Freizeit, kulturelle Erfahrungen und persönliche Entwicklung miteinander verbindet. Schülerinnen und Schüler können neue Umgebungen entdecken, andere Kulturen kennenlernen und bleibende Erinnerungen schaffen. Reiseziel und Reiseverlauf werden mit den teilnehmenden Schulen abgestimmt, um den Bedürfnissen und Interessen der Schülerinnen und Schüler gerecht zu werden.',
                ],
                'destination' => [
                    'en' => 'To be agreed with the school',
                    'de' => 'Nach Vereinbarung mit der Schule',
                ],
                'travel_period' => [
                    'en' => 'Summer holiday period',
                    'de' => 'Sommerferien',
                ],
                'duration' => [
                    'en' => 'To be confirmed',
                    'de' => 'Noch zu bestätigen',
                ],
                'target_audience' => [
                    'en' => 'Secondary school groups',
                    'de' => 'Gruppen weiterführender Schulen',
                ],
                'participation_details' => [
                    'en' => 'The programme is open to interested secondary schools and their students. Students travel as a school group, accompanied by one or two designated teachers from each participating school depending on the number registered. Parents will not accompany the students under the proposed programme. The designated teachers represent the school and support supervision. Supervision, safeguarding, accessibility and appropriate staffing arrangements must be discussed and confirmed with the school before departure; the proposed teacher count is not a universal safety ratio.',
                    'de' => 'Das Programm steht interessierten weiterführenden Schulen und ihren Schülerinnen und Schülern offen. Die Schülerinnen und Schüler reisen als Schulgruppe, begleitet von einer oder zwei benannten Lehrkräften je teilnehmender Schule, abhängig von der Anzahl der angemeldeten Personen. Eltern begleiten die Schülerinnen und Schüler im vorgeschlagenen Programm nicht. Die Lehrkräfte vertreten die Schule und unterstützen die Betreuung. Aufsicht, Schutzmaßnahmen, Barrierefreiheit und eine angemessene Betreuung müssen vor der Abreise mit der Schule abgestimmt und bestätigt werden; die vorgeschlagene Zahl der Lehrkräfte ist kein allgemeingültiger Betreuungsschlüssel.',
                ],
                'pricing_information' => [
                    'en' => 'The cost per student depends on destination, travel dates, duration, number of participants and selected services. A detailed quotation will be provided after the school confirms its preferred destination, approximate student numbers, travel period and package requirements. Visa fees, documentation charges and other third-party costs will be itemised in the quotation. Registration, payment terms and deadlines will be communicated before any booking is confirmed.',
                    'de' => 'Die Kosten pro Schülerin oder Schüler hängen von Reiseziel, Reiseterminen, Dauer, Teilnehmerzahl und gewählten Leistungen ab. Ein detailliertes Angebot wird erstellt, sobald die Schule ihr bevorzugtes Reiseziel, die ungefähre Teilnehmerzahl, den Reisezeitraum und die Anforderungen bestätigt hat. Visagebühren, Dokumentenkosten und weitere Fremdkosten werden im Angebot einzeln aufgeführt. Anmeldeverfahren, Zahlungsbedingungen und Fristen werden vor einer verbindlichen Buchung mitgeteilt.',
                ],
                'important_information' => [
                    'en' => 'The exact dates, duration and itinerary will be agreed with the school, subject to availability and travel or visa requirements. The final itinerary will be shared for review before confirmation. All arrangements are subject to the confirmed itinerary, applicable travel rules and school approval. Visa issuance is determined solely by the relevant embassy or consulate. Contact us to discuss a suitable programme. No online registration or payment is available.',
                    'de' => 'Die genauen Termine, die Dauer und der Reiseverlauf werden mit der Schule vereinbart, vorbehaltlich der Verfügbarkeit und etwaiger Reise- oder Visabestimmungen. Der endgültige Reiseverlauf wird der Schule vor der Bestätigung zur Prüfung vorgelegt. Alle Arrangements unterliegen dem bestätigten Reiseverlauf, den geltenden Reisebestimmungen und der Zustimmung der Schule. Über die Visumerteilung entscheidet ausschließlich die zuständige Botschaft oder das Konsulat. Kontaktieren Sie uns, um ein passendes Programm zu besprechen. Eine Onlineanmeldung oder Onlinezahlung ist nicht möglich.',
                ],
                'seo_title' => [
                    'en' => 'Secondary School Summer Excursion – Mercy Travel & Tours',
                    'de' => 'Sommerexkursion für weiterführende Schulen – Mercy Travel & Tours',
                ],
                'seo_description' => [
                    'en' => 'Explore a tailored educational summer excursion for secondary school groups. Contact Mercy Travel & Tours to discuss activities and request a quotation.',
                    'de' => 'Entdecken Sie eine individuell geplante Sommer-Bildungsreise für Schulgruppen. Kontaktieren Sie Mercy Travel & Tours für Informationen und ein Angebot.',
                ],
                'highlights' => [
                    'en' => [
                        'Promote learning beyond the classroom.',
                        'Introduce students to new places, cultures and experiences.',
                        'Encourage teamwork, discipline, confidence and social interaction.',
                        'Support personal development through educational and recreational activities.',
                        'Create a positive and memorable summer holiday experience.',
                    ],
                    'de' => [
                        'Lernen außerhalb des Klassenzimmers fördern.',
                        'Neue Orte, Kulturen und Erfahrungen kennenlernen.',
                        'Teamarbeit, Disziplin, Selbstvertrauen und soziale Interaktion fördern.',
                        'Persönliche Entwicklung durch Bildungs- und Freizeitaktivitäten unterstützen.',
                        'Ein positives und unvergessliches Sommerferienerlebnis schaffen.',
                    ],
                ],
                'activities' => [
                    'en' => [
                        'Educational tours and visits to places of interest.',
                        'Sightseeing and cultural exploration.',
                        'Recreational activities, games and team-building.',
                        'Nature and environmental exploration.',
                        'Interactive learning and age-appropriate experiences.',
                    ],
                    'de' => [
                        'Bildungsführungen und Besuche interessanter Orte.',
                        'Besichtigungen und kulturelle Erkundungen.',
                        'Freizeitaktivitäten, Spiele und Teambuilding.',
                        'Natur- und Umwelterkundungen.',
                        'Interaktives Lernen und altersgerechte Erlebnisse.',
                    ],
                ],
                'inclusions' => [
                    'en' => [
                        'Visa application guidance, documentation requirements and visa-fee information.',
                        'Flight bookings and relevant attraction or admission tickets.',
                        'Accommodation and meals where required.',
                        'Guided excursions, sightseeing and visits to selected places of interest.',
                        'Introductory German language coaching where applicable.',
                        'Optional supervised shopping, subject to itinerary and school approval.',
                    ],
                    'de' => [
                        'Orientierung zum Visaantrag, zu erforderlichen Unterlagen und Visagebühren.',
                        'Flugbuchungen und relevante Eintrittskarten.',
                        'Unterkunft und Verpflegung, soweit erforderlich.',
                        'Geführte Ausflüge, Besichtigungen und Besuche ausgewählter Sehenswürdigkeiten.',
                        'Einführendes Deutsch-Sprachtraining, soweit zutreffend.',
                        'Optionales betreutes Einkaufen, abhängig vom Reiseverlauf und der Zustimmung der Schule.',
                    ],
                ],
            ],
        );
    }
}

<!DOCTYPE html>
<html lang="de">
<head>
   <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <title>Anleitungen Creator & Unternehmen</title>

  <style>
    body {
      font-family: Arial, sans-serif;
      line-height: 1.6;
      padding: 20px;
      background-color: #f4f4f4;
    }
  </style>
</head>
<body>

    @if ($user->role  == 'ugc')
     <!-- Creator Section -->
        <section id="creator">
            <h2>Creator</h2>

            <p><strong>Betreff:</strong> Willkommen bei Skabe – So geht es jetzt weiter!</p>

            <p>Hallo {{ $user->first_name.' '.$user->last_name }},</p>

            <p>herzlich willkommen bei <strong>Skabe</strong> – schön, dass du dabei bist!</p>

            <p>Du hast dein Konto erfolgreich erstellt. Damit du direkt starten kannst, erklären wir dir hier kompakt die nächsten Schritte und wichtige Infos aus unseren AGB, die für dich als Creator:in gelten:</p>

            <h3>1. Profil vervollständigen</h3>
            <ul>
            <li>Ergänze deine persönlichen Daten.</li>
            <li>Lade <strong>Bilder und bis zu 6 Videos</strong> als Referenzen hoch, damit Unternehmen deine Arbeit besser einschätzen können.</li>
            <li>Lege deine <strong>Angebote und Preise</strong> fest. Du bestimmst deinen Grundpreis – auf dieser Basis berechnet unser System automatisch Zuschläge z. B. für Buyouts, längeres Rohmaterial oder Paid Content.</li>
            </ul>
            <p><em>Tipp: Achte darauf, dass dein Profil ein Impressum enthält, wenn du gewerblich tätig bist (§ 5 TMG).</em></p>

            <h3>2. Aufträge erhalten und annehmen</h3>
            <p>So läuft der Buchungsprozess ab:</p>
            <ul>
            <li>Ein Unternehmen sendet dir eine <strong>Buchungsanfrage</strong> mit Angaben zu:
                <ul>
                <li>Anzahl und Art der Videos</li>
                <li>Thema/Briefing</li>
                <li>Lieferdatum („Due Date“)</li>
                </ul>
            </li>
            </ul>
            <p>Du kannst die Buchung <strong>annehmen oder ablehnen</strong>. Bei Annahme verpflichtest du dich zur pünktlichen Lieferung. Bei Fristüberschreitung &gt;24h folgen Mahnstufen bis hin zur möglichen Sperrung deines Kontos.</p>
            <p><strong>Wichtig:</strong> Die Videos müssen <strong>spätestens bis zum Due Date</strong> geliefert werden, sonst gilt der Auftrag als nicht erfüllt.</p>

            <h3>3. Kommunikation & Revision</h3>
            <ul>
            <li>Nutze unser Nachrichtensystem, um mit dem Unternehmen das Briefing und Details abzustimmen.</li>
            <li>Standardmäßig sind bis zu drei Revisionen im Preis enthalten – basierend auf dem ursprünglichen Briefing.</li>
            </ul>

            <h3>4. Auszahlung & Stripe-Setup</h3>
            <ul>
            <li>Die Zahlung erfolgt über Stripe. Bitte registriere dich dort direkt nach deiner ersten Buchung über die integrierte Plattformmaske.</li>
            <li>Die Auszahlung erfolgt, sobald das Unternehmen den Auftrag als abgeschlossen markiert.</li>
            <li>Skabe erhält eine Provision von 20 % deines Netto-Honorars.</li>
            </ul>

            <p><strong>Noch wichtig:</strong></p>
            <ul>
            <li>Du bist bei Skabe als selbstständige:r Anbieter:in tätig und für Steuern, Versicherung etc. eigenverantwortlich.</li>
            </ul>

            <p>Falls du Fragen hast, melde dich gern jederzeit bei uns.</p>
            <p>Viel Erfolg und kreative Zusammenarbeit!</p>
            <p>Dein<br>Skabe-Team</p>
        </section>
    @else
         <!-- Unternehmen Section -->
        <section id="unternehmen">
            <h2>Unternehmen</h2>

            <p><strong>Betreff:</strong> Willkommen bei Skabe – So funktioniert die Zusammenarbeit mit Creatorn</p>

            <p>Hallo {{ $user->first_name.' '.$user->last_name }},</p>

            <p>herzlich willkommen bei <strong>Skabe</strong>!</p>

            <p>Wir freuen uns sehr, dass Sie Teil unserer Plattform sind. Über Skabe finden Sie professionelle Creator, die für Ihr Unternehmen individuelle Werbevideos im UGC-Stil produzieren.</p>

            <p>Damit Sie direkt starten können, finden Sie hier alle wichtigen Infos und rechtliche Hinweise aus unseren AGB zusammengefasst:</p>

            <h3>1. Creator finden & buchen</h3>
            <ul>
            <li>Nutzen Sie die <strong>Filterfunktionen</strong>, um passende Creator für Ihre Projekte zu finden.</li>
            <li>Über das Profil des Creators können Sie eine <strong>Buchungsanfrage</strong> stellen:
                <ul>
                <li>Wählen Sie Anzahl &amp; Art der Videos</li>
                <li>Legen Sie ein <strong>Due Date</strong> (Lieferdatum) fest</li>
                <li>Geben Sie das <strong>Auftragsthema</strong> an</li>
                <li>Die Preise werden Ihnen im Profil inkl. Zuschläge für Buyouts, Videolänge etc. transparent angezeigt.</li>
                </ul>
            </li>
            </ul>
            <p>Sie können den Auftrag innerhalb von 5 Tagen kostenlos stornieren – sofern er noch nicht vom Creator angenommen wurde.</p>

            <h3>2. Auftragsabwicklung & Kommunikation</h3>
            <ul>
            <li>Der Creator kann Ihre Anfrage <strong>annehmen oder ablehnen</strong>.</li>
            <li>Bei Annahme wird die Kommunikation über unser <strong>Nachrichtensystem</strong> freigeschaltet – hier erfolgt der Austausch zum Briefing, Feedback, Videoabgabe etc.</li>
            <li>Änderungen am Auftrag sind nur im Rahmen der <strong>vereinbarten Revisionen</strong> möglich (max. 3 enthalten).</li>
            </ul>
            <p>Sollte das Video nicht fristgerecht geliefert werden, leitet unser System automatisch Mahnstufen bis hin zur Stornierung ein. Sie erhalten in diesem Fall Ihr Geld zurück.</p>

            <h3>3. Projektabschluss & Zahlung</h3>
            <ul>
            <li>Mit Absenden Ihrer Buchungsanfrage wird der Buchungsbetrag über Stripe eingezogen und sicher bis zur Auszahlung einbehalten.</li>
            <li>Der Betrag wird nicht direkt an den Creator ausgezahlt.</li>
            <li>Erst wenn Sie den Auftrag als abgeschlossen markieren (nach erfolgreicher Lieferung der Videos), wird der Betrag an den Creator weitergeleitet.</li>
            </ul>
            <p>So stellen wir sicher, dass Sie erst dann zahlen, wenn Sie mit der Leistung zufrieden sind.</p>

            <h3>Plattformpflicht & Fairness</h3>
            <ul>
            <li>Die direkte Kontaktaufnahme oder Abwicklung eines über Skabe gebuchten Auftrags außerhalb der Plattform ist nicht gestattet. Sollte uns eine Umgehung bekannt werden, behalten wir uns Sperrung Ihres Kontos sowie ggfs. Vertragsstrafen vor.</li>
            </ul>

            <p><strong>Noch wichtig:</strong></p>
            <ul>
            <li>Skabe vermittelt zwischen Unternehmen und Creator. Der Vertrag kommt ausschließlich zwischen Ihnen und dem Creator zustande.</li>
            <li>Wir empfehlen, das Projekt möglichst klar zu briefen.</li>
            <li>Es gelten ergänzend die AGB von Stripe für die Zahlungsabwicklung.</li>
            </ul>

            <p>Bei Fragen steht Ihnen unser Team gern zur Verfügung.</p>
            <p>Viel Erfolg bei Ihrer nächsten UGC-Kampagne!</p>
            <p>Beste Grüße<br>Ihr Skabe-Team</p>
        </section>
    @endif
</body>
</html>

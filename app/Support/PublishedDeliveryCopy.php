<?php

namespace App\Support;

/**
 * Replaces unverified carrier promises with the published Italian shipping policy.
 */
class PublishedDeliveryCopy
{
    /**
     * @var list<string>
     */
    private const UNVERIFIED_LINES = [
        'Spedizione specializzata',
        'Spedizione specializzata per combustibili',
        'Spedizione tramite corriere specializzato',
        'Spedizione per corriere specializzato',
        'Spedizione con corriere specializzato',
        'Corriere specializzato',
        'Corriere specializzato per combustibili',
        'Autocarro con sponda idraulica',
        'Consegna franco marciapiede',
        'Consegna gratuita al bordo strada',
        'Consegna al bordo strada',
        'Accesso per autocarro da 40 tonnellate necessario',
        'Accesso per autocarro da 40 tonnellate necessario (in caso di spedizione su pallet)',
        'Necessario accesso per autocarri da 40 tonnellate',
        'Preavviso telefonico',
        'Preavviso telefonico prima della consegna',
    ];

    /**
     * @var list<string>
     */
    private const SECTION_HEADINGS = [
        'Riepilogo tecnico',
        'Descrizione dettagliata',
        'Descrizione del prodotto',
        'Caratteristiche tecniche',
        'Consegna',
        'Stoccaggio e utilizzo',
        'Conservazione e utilizzo',
        'Diritto di recesso',
        'Recesso',
    ];

    public static function replaceUnverifiedClaims(?string $description): string
    {
        $original = (string) $description;
        $lines = preg_split('/\r\n|\r|\n/', $original) ?: [];
        $kept = [];
        $removed = false;

        foreach ($lines as $line) {
            if (in_array(trim($line), self::UNVERIFIED_LINES, true)) {
                $removed = true;

                continue;
            }

            $kept[] = $line;
        }

        if (! $removed) {
            return $original;
        }

        return self::withPublishedDeliverySection($kept);
    }

    /**
     * @return list<string>
     */
    public static function verifiedLines(): array
    {
        return [
            'Spedizione gratuita in tutta l’Italia. Preparazione dell’ordine: 1–2 giorni lavorativi. Spedizione: 1–2 giorni lavorativi. Tempo totale di consegna: 2–4 giorni lavorativi dopo la conferma del pagamento.',
            'Aree di consegna: Italia',
            'Prima della consegna ricevi una notifica.',
            'I dettagli sono nella pagina Spedizione e consegna.',
        ];
    }

    /**
     * @param  list<string>  $lines
     */
    private static function withPublishedDeliverySection(array $lines): string
    {
        $start = null;
        $end = count($lines);

        foreach ($lines as $index => $line) {
            if (trim($line) !== 'Consegna') {
                continue;
            }

            $start = $index;
            $end = count($lines);

            for ($next = $index + 1; $next < count($lines); $next++) {
                if (in_array(trim($lines[$next]), self::SECTION_HEADINGS, true)) {
                    $end = $next;
                    break;
                }
            }

            break;
        }

        $section = array_merge(['Consegna'], self::verifiedLines());

        if ($start === null) {
            $lines = array_merge($lines, [''], $section);
        } else {
            array_splice($lines, $start, $end - $start, $section);
        }

        return trim(implode("\n", $lines))."\n";
    }
}

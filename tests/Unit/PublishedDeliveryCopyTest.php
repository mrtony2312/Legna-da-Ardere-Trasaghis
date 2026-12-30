<?php

namespace Tests\Unit;

use App\Support\PublishedDeliveryCopy;
use PHPUnit\Framework\TestCase;

class PublishedDeliveryCopyTest extends TestCase
{
    public function test_unverified_carrier_lines_are_replaced_with_the_published_shipping_policy(): void
    {
        $description = "Riepilogo tecnico\nPeso: 960 kg\nConsegna\nAree di consegna:\nItalia\nAutocarro con sponda idraulica\nConsegna franco marciapiede\nAccesso per autocarro da 40 tonnellate necessario\nPreavviso telefonico\nStoccaggio e utilizzo\nConservare al riparo.";

        $updated = PublishedDeliveryCopy::replaceUnverifiedClaims($description);

        $this->assertStringNotContainsString('40 tonnellate', $updated);
        $this->assertStringNotContainsString('sponda idraulica', $updated);
        $this->assertStringNotContainsString('franco marciapiede', $updated);
        $this->assertStringContainsString('Spedizione gratuita in tutta l’Italia.', $updated);
        $this->assertStringContainsString('2–4 giorni lavorativi', $updated);
        $this->assertStringContainsString('Conservare al riparo.', $updated);
    }

    public function test_descriptions_without_unverified_claims_stay_unchanged(): void
    {
        $description = "Consegna\nSpedizione gratuita in tutta l’Italia.";

        $this->assertSame($description, PublishedDeliveryCopy::replaceUnverifiedClaims($description));
    }
}

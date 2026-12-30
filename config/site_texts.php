<?php

return [

    'locales' => [
        'it' => 'Italiano',
    ],

    'fallback' => 'it',

    'groups' => [
        [
            'label' => 'Message de paiement',
            'hint' => 'Un seul texte pour les phrases affichées au client. Le HTML simple est accepté : entourez chaque phrase avec <p> et </p>.',
            'keys' => [
                'bank.message_html',
            ],
        ],
        [
            'label' => 'Coordonnées bancaires',
            'hint' => 'Cochez la case pour les afficher aussi sur la page de confirmation, sous le message. « Supprimer le RIB » les retire de toutes les pages. Vous pouvez les saisir à nouveau ensuite.',
            'keys' => [
                'bank.show_on_confirmation',
                'bank.holder',
                'bank.iban',
                'bank.bic',
                'bank.purpose',
                'bank.transfer_type',
            ],
        ],
    ],

    'fields' => [
        'bank.message_html' => [
            'label' => 'Texte complet',
            'type' => 'html',
        ],
        'bank.show_on_confirmation' => [
            'label' => 'Afficher le nom, l’IBAN, le BIC et le type de virement sur la page de confirmation',
            'type' => 'checkbox',
        ],
        'bank.holder' => ['label' => 'Nom du titulaire', 'type' => 'text'],
        'bank.iban' => ['label' => 'IBAN', 'type' => 'text'],
        'bank.bic' => ['label' => 'BIC', 'type' => 'text'],
        'bank.purpose' => ['label' => 'Causale / motif', 'type' => 'text'],
        'bank.transfer_type' => ['label' => 'Type de virement', 'type' => 'text'],
    ],

    'defaults' => [
        'bank.message_html' => '<p>Paga direttamente sul nostro conto bancario. L\'ordine verrà spedito solo dopo la ricezione del pagamento.</p><p>Usa come causale: <strong>EMERGENZA PERSONALE</strong>.</p><p>Dopo aver effettuato il bonifico, carica la ricevuta sulla pagina di conferma oppure inviala via WhatsApp al +39 377 396 6936 o a contatto@legnatrasaghis.it.</p>',
        'bank.show_on_confirmation' => '1',
        'bank.holder' => 'CLAUDIA RONCHETTA',
        'bank.iban' => 'IT49M0347501605CC0013411283',
        'bank.bic' => 'INGBITD1XXX',
        'bank.purpose' => 'EMERGENZA PERSONALE',
        'bank.transfer_type' => 'Istantaneo',
    ],

];

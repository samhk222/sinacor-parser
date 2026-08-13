<?php

declare(strict_types=1);

use Samhk222\SinacorParser\NubankParser;

/*
|--------------------------------------------------------------------------
| Fixtures reais (texto extraído dos PDFs e sanitizado)
|--------------------------------------------------------------------------
|
| Cada fixture em tests/Fixtures/nubank_*.txt é exatamente a string de uma
| nota que chega ao NubankParser::parseNote (via AbstractSinacorParser::notes),
| sem dados pessoais (nome, CPF, endereço e código de cliente mascarados).
|--------------------------------------------------------------------------
*/

dataset('notasReais', function () {
    return [
    'nubank_1547708_05122025' => [
        'nubank_1547708_05122025',
        [
            'note'            => '1547708',
            'trade_date'      => '2025-12-05',
            'settlement_date' => '2025-12-09',
            'trades'          => 3,
            'quantity'        => 28,
            'gross'           => 1611.05,
            'first_asset'     => 'ISHARE SP500 CI',
            'first_op'        => 'BUY',
            'first_qty'       => 1,
        ],
    ],
    'nubank_20499_23072025' => [
        'nubank_20499_23072025',
        [
            'note'            => '20499',
            'trade_date'      => '2025-07-23',
            'settlement_date' => '2025-07-25',
            'trades'          => 3,
            'quantity'        => 10,
            'gross'           => 731.65,
            'first_asset'     => 'ISHARE SP500 CI',
            'first_op'        => 'BUY',
            'first_qty'       => 1,
        ],
    ],
    'nubank_21338_02072025' => [
        'nubank_21338_02072025',
        [
            'note'            => '21338',
            'trade_date'      => '2025-07-02',
            'settlement_date' => '2025-07-04',
            'trades'          => 4,
            'quantity'        => 35,
            'gross'           => 1971.51,
            'first_asset'     => 'ISHARE SP500 CI',
            'first_op'        => 'BUY',
            'first_qty'       => 2,
        ],
    ],
    'nubank_22102_02092025' => [
        'nubank_22102_02092025',
        [
            'note'            => '22102',
            'trade_date'      => '2025-09-02',
            'settlement_date' => '2025-09-04',
            'trades'          => 2,
            'quantity'        => 10,
            'gross'           => 1617.32,
            'first_asset'     => 'ISHARE SP500 CI',
            'first_op'        => 'BUY',
            'first_qty'       => 2,
        ],
    ],
    'nubank_23784_30092025' => [
        'nubank_23784_30092025',
        [
            'note'            => '23784',
            'trade_date'      => '2025-09-30',
            'settlement_date' => '2025-10-02',
            'trades'          => 2,
            'quantity'        => 30,
            'gross'           => 1242.39,
            'first_asset'     => 'IT NOW IDIV CI',
            'first_op'        => 'BUY',
            'first_qty'       => 7,
        ],
    ],
    'nubank_24156_25092025' => [
        'nubank_24156_25092025',
        [
            'note'            => '24156',
            'trade_date'      => '2025-09-25',
            'settlement_date' => '2025-09-29',
            'trades'          => 3,
            'quantity'        => 34,
            'gross'           => 2065.73,
            'first_asset'     => 'ISHARE SP500 CI',
            'first_op'        => 'BUY',
            'first_qty'       => 2,
        ],
    ],
    'nubank_25090_10062025' => [
        'nubank_25090_10062025',
        [
            'note'            => '25090',
            'trade_date'      => '2025-06-10',
            'settlement_date' => '2025-06-12',
            'trades'          => 5,
            'quantity'        => 34,
            'gross'           => 1935.90,
            'first_asset'     => 'ISHARE SP500 CI',
            'first_op'        => 'BUY',
            'first_qty'       => 2,
        ],
    ],
    'nubank_25116_06082025' => [
        'nubank_25116_06082025',
        [
            'note'            => '25116',
            'trade_date'      => '2025-08-06',
            'settlement_date' => '2025-08-08',
            'trades'          => 4,
            'quantity'        => 35,
            'gross'           => 2058.07,
            'first_asset'     => 'ISHARE SP500 CI',
            'first_op'        => 'BUY',
            'first_qty'       => 1,
        ],
    ],
    'nubank_2671556_07012026' => [
        'nubank_2671556_07012026',
        [
            'note'            => '2671556',
            'trade_date'      => '2026-01-07',
            'settlement_date' => '2026-01-09',
            'trades'          => 3,
            'quantity'        => 35,
            'gross'           => 2408.16,
            'first_asset'     => 'ISHARE SP500 CI',
            'first_op'        => 'BUY',
            'first_qty'       => 2,
        ],
    ],
    'nubank_3872227_05022026' => [
        'nubank_3872227_05022026',
        [
            'note'            => '3872227',
            'trade_date'      => '2026-02-05',
            'settlement_date' => '2026-02-09',
            'trades'          => 3,
            'quantity'        => 33,
            'gross'           => 2463.16,
            'first_asset'     => 'ISHARE SP500 CI',
            'first_op'        => 'BUY',
            'first_qty'       => 2,
        ],
    ],
    'nubank_4873507_03032026' => [
        'nubank_4873507_03032026',
        [
            'note'            => '4873507',
            'trade_date'      => '2026-03-03',
            'settlement_date' => '2026-03-05',
            'trades'          => 4,
            'quantity'        => 39,
            'gross'           => 2795.55,
            'first_asset'     => 'INVESTO WRLD CI',
            'first_op'        => 'BUY',
            'first_qty'       => 8,
        ],
    ],
    'nubank_6265329_07042026' => [
        'nubank_6265329_07042026',
        [
            'note'            => '6265329',
            'trade_date'      => '2026-04-07',
            'settlement_date' => '2026-04-09',
            'trades'          => 6,
            'quantity'        => 41,
            'gross'           => 2741.55,
            'first_asset'     => 'INVESTO WRLD CI',
            'first_op'        => 'BUY',
            'first_qty'       => 8,
        ],
    ],
    'nubank_7324112_05052026' => [
        'nubank_7324112_05052026',
        [
            'note'            => '7324112',
            'trade_date'      => '2026-05-05',
            'settlement_date' => '2026-05-07',
            'trades'          => 3,
            'quantity'        => 42,
            'gross'           => 2743.40,
            'first_asset'     => 'INVESTO WRLD CI',
            'first_op'        => 'BUY',
            'first_qty'       => 8,
        ],
    ],
    'nubank_8368868_29052026' => [
        'nubank_8368868_29052026',
        [
            'note'            => '8368868',
            'trade_date'      => '2026-05-29',
            'settlement_date' => '2026-06-02',
            'trades'          => 9,
            'quantity'        => 53,
            'gross'           => 866.08,
            'first_asset'     => 'BBSEGURIDADE ON ATZ NM',
            'first_op'        => 'BUY',
            'first_qty'       => 3,
        ],
    ],
    'nubank_8506672_02062026' => [
        'nubank_8506672_02062026',
        [
            'note'            => '8506672',
            'trade_date'      => '2026-06-02',
            'settlement_date' => '2026-06-05',
            'trades'          => 17,
            'quantity'        => 168,
            'gross'           => 4091.77,
            'first_asset'     => 'FII GUARDIAN CI ER',
            'first_op'        => 'BUY',
            'first_qty'       => 60,
        ],
    ],
    'nubank_864538_14112025' => [
        'nubank_864538_14112025',
        [
            'note'            => '864538',
            'trade_date'      => '2025-11-14',
            'settlement_date' => '2025-11-18',
            'trades'          => 3,
            'quantity'        => 23,
            'gross'           => 1356.35,
            'first_asset'     => 'ISHARE SP500 CI',
            'first_op'        => 'BUY',
            'first_qty'       => 1,
        ],
    ],
    'nubank_9052607_15062026' => [
        'nubank_9052607_15062026',
        [
            'note'            => '9052607',
            'trade_date'      => '2026-06-15',
            'settlement_date' => '2026-06-17',
            'trades'          => 10,
            'quantity'        => 44,
            'gross'           => 721.79,
            'first_asset'     => 'BBSEGURIDADE ON NM',
            'first_op'        => 'BUY',
            'first_qty'       => 3,
        ],
    ],
    'nubank_9457189_24062026' => [
        'nubank_9457189_24062026',
        [
            'note'            => '9457189',
            'trade_date'      => '2026-06-24',
            'settlement_date' => '2026-06-26',
            'trades'          => 9,
            'quantity'        => 52,
            'gross'           => 858.83,
            'first_asset'     => 'BBSEGURIDADE ON NM',
            'first_op'        => 'BUY',
            'first_qty'       => 3,
        ],
    ],
    'nubank_9678267_30062026' => [
        'nubank_9678267_30062026',
        [
            'note'            => '9678267',
            'trade_date'      => '2026-06-30',
            'settlement_date' => '2026-07-02',
            'trades'          => 1,
            'quantity'        => 314,
            'gross'           => 6794.96,
            'first_asset'     => 'TREND OURO CI',
            'first_op'        => 'SELL',
            'first_qty'       => 314,
        ],
    ],
    'nubank_9800009_02072026' => [
        'nubank_9800009_02072026',
        [
            'note'            => '9800009',
            'trade_date'      => '2026-07-02',
            'settlement_date' => '2026-07-06',
            'trades'          => 18,
            'quantity'        => 331,
            'gross'           => 7755.53,
            'first_asset'     => 'FII GUARDIAN CI ER',
            'first_op'        => 'BUY',
            'first_qty'       => 46,
        ],
    ],
    'nubank_42421_10082026' => [
        'nubank_42421_10082026',
        [
            'note'            => '42421',
            'trade_date'      => '2026-08-10',
            'settlement_date' => '2026-08-12',
            'trades'          => 3,
            'quantity'        => 9,
            'gross'           => 613.47,
            'first_asset'     => 'IT NOW IDIV CI',
            'first_op'        => 'BUY',
            'first_qty'       => 3,
        ],
    ],
    'nubank_28852_11082026' => [
        'nubank_28852_11082026',
        [
            'note'            => '28852',
            'trade_date'      => '2026-08-11',
            'settlement_date' => '2026-08-13',
            'trades'          => 10,
            'quantity'        => 84,
            'gross'           => 1527.31,
            'first_asset'     => 'FII GUARDIAN CI ER',
            'first_op'        => 'BUY',
            'first_qty'       => 8,
        ],
    ],
    ];
});

dataset('notasReaisFixtures', function () {
    $fixtures = glob(__DIR__ . '/Fixtures/nubank_*.txt');
    sort($fixtures);

    return array_map(
        fn(string $path): array => [basename($path, '.txt')],
        $fixtures
    );
});

// ---------------------------------------------------------------------------
// parseNote: cada nota real
// ---------------------------------------------------------------------------

it('extrai cabeçalho, trades e totais da nota', function (string $fixture, array $expected) {
    $parser = new NubankParser();
    $ref    = new ReflectionMethod($parser, 'parseNote');
    $note   = $ref->invoke($parser, file_get_contents(__DIR__ . "/Fixtures/{$fixture}.txt"));

    expect($note->noteNumber)->toBe($expected['note'])
        ->and($note->tradeDate?->format('Y-m-d'))->toBe($expected['trade_date'])
        ->and($note->settlementDate?->format('Y-m-d'))->toBe($expected['settlement_date'])
        ->and($note->trades)->toHaveCount($expected['trades']);

    $quantity = array_sum(array_map(fn($t) => $t->quantity, $note->trades));
    $gross    = array_sum(array_map(fn($t) => $t->grossAmount, $note->trades));

    expect($quantity)->toBe($expected['quantity'])
        ->and(round($gross, 2))->toBe($expected['gross'])
        ->and($note->trades[0]->brokerAsset)->toBe($expected['first_asset'])
        ->and($note->trades[0]->operation->value)->toBe($expected['first_op'])
        ->and($note->trades[0]->quantity)->toBe($expected['first_qty']);
})->with('notasReais');

// ---------------------------------------------------------------------------
// Privacidade: fixtures sem dados pessoais
// ---------------------------------------------------------------------------

// ---------------------------------------------------------------------------
// Múltiplas notas no mesmo documento (pipeline completa)
// ---------------------------------------------------------------------------

it('divide e parseia múltiplas notas de um mesmo documento', function () {
    $blocos = [
        'nubank_25090_10062025',
        'nubank_21338_02072025',
        'nubank_20499_23072025',
        'nubank_25116_06082025',
        'nubank_22102_02092025',
        'nubank_24156_25092025',
        'nubank_23784_30092025',
        'nubank_864538_14112025',
        'nubank_1547708_05122025',
        'nubank_42421_10082026',
        'nubank_28852_11082026',
    ];

    $texto = implode("\n", array_map(
        fn(string $b): string => file_get_contents(__DIR__ . "/Fixtures/{$b}.txt"),
        $blocos
    ));

    $parser = new NubankParser();
    $split  = new ReflectionMethod($parser, 'splitNoteBlocks');
    $blocos = $split->invoke($parser, $texto);

    expect($blocos)->toHaveCount(11);

    $notes = array_map(
        fn(string $b) => (new ReflectionMethod($parser, 'parseNote'))->invoke($parser, $b),
        $blocos
    );

    expect(count($notes))->toBe(11)
        ->and(array_sum(array_map(fn($n) => count($n->trades), $notes)))->toBe(42);
});

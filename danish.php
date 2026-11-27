<?php
    $json = file_get_contents('https://api.bnm.gov.my/public/exchange-rate', false, stream_context_create([
        "http" => [
            "method" => "GET",
            "header" => "Accept: application/vnd.BNM.API.v1+json"
        ]
    ]));

    $data = json_decode($json, true);

    $currency = ["JPY","AUD","CAD"];

    $rates = [];

    if(isset($data['data'])) {
        foreach($data['data'] as $items) {
            if (in_array($items['currency_code'], $currency)) {
                $rates[$items['currency_code']] = $items ['rate'];
            }
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyBLR</title>
    <style>
        body {
            background-color: #8D79A4;
            margin: 0;
            background: url('g.jpg');
        }
        h1 {
            text-align: center;
            margin: 0 auto;
            background-color: #454668;
            color: white;
            padding: 20px;
            text-align: center;

        }
        div {
            text-align: center;
            border-bottom: 1px solid black;
            padding : 3px;
            border-radius: 20px;
            background-color: #454668;
            color: white;
            display: block;
            margin: 30px auto;
            width: 50%;
            transition: transform 0.4s ease;
        }
        div:hover {
            transform: translateY(-3px);

        }
        tr{
            display: block;
            margin: 5px auto;
            text-align: left;
            font-size: 25px;
            padding: 5px;

        }
        h2 {
            color: yellow;
            border-bottom: 1px solid yellow;
            width: 80%;
            display: block;
            margin: 10px auto;
        }
    </style>
</head>
<body>
    <h1>Exchange Rate</h1>

    <?php foreach ($currency as $code): ?>
        <?php if (isset($rates[$code])): ?>
            <div>
                <h2><?= htmlspecialchars($code) ?> RATES </h2>
                <table align=center>
                    <tr>
                        <th>Tarikh :</th>
                        <td><?= htmlspecialchars($rates[$code]['date'])?></td>
                    </tr>
                    <tr>
                        <th>Kadar Pembelian :</th>
                        <td> <?= htmlspecialchars(floatval($rates[$code]['buying_rate']))?></td>
                    </tr>
                    <tr>
                        <th>Jualan :</th>
                        <td><?= htmlspecialchars($rates[$code]['selling_rate'])?></td>
                    </tr>
                    <tr>
                        <th>Kadar Pertengahan :</th>
                        <td><?= htmlspecialchars($rates[$code]['middle_rate'])?></td>
                    </tr>
                </table>
            </div>
            <?php else: ?>
                <div>
                    <h2><?= htmlspecialchars($code) ?>Rates </h2>
                    <p>Tiada Data</p>
                </div>
                <?php endif; ?>
            <?php endforeach; ?>

</body>
</html>

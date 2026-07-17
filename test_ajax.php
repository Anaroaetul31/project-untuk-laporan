<?php
$ch = curl_init('http://127.0.0.1:8000/pelanggan-corporate/get-data');
curl_setopt($ch, CURLOPT_HTTPHEADER, ['X-Requested-With: XMLHttpRequest']);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
echo curl_exec($ch);

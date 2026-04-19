<?php
$txs = \App\Models\Transaction::whereNotNull('promo_code')->orderBy('id', 'desc')->take(10)->get();
foreach($txs as $t) {
    echo $t->id . ' | ' . $t->status . ' | ' . $t->promo_code . ' | ' . $t->promo_discount . " | " . $t->payment_method . "\n";
}

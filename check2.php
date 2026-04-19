<?php
$txs = \App\Models\Transaction::orderBy('id', 'desc')->take(10)->get();
foreach($txs as $t) {
    echo $t->id . ' | ' . $t->status . ' | ' . $t->promo_code . ' | ' . $t->amount . "\n";
}

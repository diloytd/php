<?php
for($i = 1; $i <= 3; $i++) {
    $formatter = new NumberFormatter('en', NumberFormatter::SPELLOUT);
    $formatter->format($i);
file_put_contents($formatter->format($i).".txt", ":)))");
}
for($i = 1; $i <= 3; $i++) {
    $formatter = new NumberFormatter('en', NumberFormatter::SPELLOUT);
    $formatter->format($i);
    if(file_exists($formatter->format($i))) {
        unlink($formatter->format($i) . ".txt");
    }
}

?>
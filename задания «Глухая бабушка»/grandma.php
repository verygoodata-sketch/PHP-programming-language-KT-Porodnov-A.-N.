
<?php

echo "ЧЕГО СКАЗАТЬ-ТО ХОТЕЛ, МИЛОК?!\n";

$goodbyeCount = 0;

while (true) {
    echo "> ";

    $input = trim(fgets(STDIN));

    // Проверяем, прокричал ли внук фразу
    if (str_ends_with($input, '!')) {

        // Проверяем команду прощания
        if (mb_strtoupper($input) === 'ПОКА!') {
            $goodbyeCount++;

            if ($goodbyeCount === 3) {
                echo "ДО СВИДАНИЯ, МИЛЫЙ!\n";
                break;
            }
        } else {
            // Любая другая фраза сбрасывает счётчик
            $goodbyeCount = 0;
        }

        // Случайный год от 1930 до 1950
        $year = rand(1930, 1950);

        echo "НЕТ, НИ РАЗУ С $year ГОДА!\n";

    } else {
        $goodbyeCount = 0;

        echo "АСЬ?! ГОВОРИ ГРОМЧЕ, ВНУЧЕК!\n";
    }
}

?>

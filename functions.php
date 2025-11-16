<?php

function getDictionary(): array {
    return [
        'fr_to_en' => [
            'chat'=>'cat','chien'=>'dog','maison'=>'house','voiture'=>'car',
            'arbre'=>'tree','soleil'=>'sun','lune'=>'moon','mer'=>'sea',
            'montagne'=>'mountain','ordinateur'=>'computer','telephone'=>'phone',
            'table'=>'table','chaise'=>'chair','porte'=>'door','fenetre'=>'window',
            'livre'=>'book','stylo'=>'pen','ville'=>'city','pays'=>'country',
            'ecole'=>'school','ami'=>'friend','famille'=>'family','professeur'=>'teacher',
            'eleve'=>'student','travail'=>'work','argent'=>'money','eau'=>'water',
            'feu'=>'fire','terre'=>'earth','vent'=>'wind','rouge'=>'red','bleu'=>'blue',
            'vert'=>'green','noir'=>'black','blanc'=>'white','beau'=>'beautiful',
            'rapide'=>'fast','lent'=>'slow','fort'=>'strong','faible'=>'weak',
            'grand'=>'tall','petit'=>'small','froid'=>'cold','chaud'=>'hot',
            'manger'=>'eat','boire'=>'drink','marcher'=>'walk','parler'=>'talk',
            'dormir'=>'sleep'
        ]
    ];
}

function normalizeWord(string $w): string {
    $map = ['à'=>'a','â'=>'a','ä'=>'a','é'=>'e','è'=>'e','ê'=>'e','ë'=>'e',
            'ù'=>'u','û'=>'u','ü'=>'u','î'=>'i','ï'=>'i','ô'=>'o','ö'=>'o','ç'=>'c'];
    return strtr(trim(mb_strtolower($w,'UTF-8')), $map);
}

function translate(string $word, string $direction) {
    $dict = getDictionary();
    $word = normalizeWord($word);

    if ($direction === 'toEnglish' && isset($dict['fr_to_en'][$word])) {
        return $dict['fr_to_en'][$word];
    }

    // en_to_fr = inverse automatique → pas besoin de stocker deux listes !
    if ($direction === 'toFrench') {
        $inverse = array_flip($dict['fr_to_en']);
        return $inverse[$word] ?? null;
    }

    return null;
}

function getKnownWords(string $direction): array {
    $dict = getDictionary();
    return ($direction === 'toEnglish')
        ? array_keys($dict['fr_to_en'])
        : array_values($dict['fr_to_en']);
}

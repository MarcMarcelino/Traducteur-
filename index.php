<?php
require_once 'functions.php';

$error = $result = null;
$unknown = false;
$knownList = [];
$word = $_POST['word'] ?? '';
$direction = $_POST['direction'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if ($word === '') {
        $error = "Veuillez saisir un mot.";
    } elseif (!in_array($direction, ['toEnglish','toFrench'])) {
        $error = "Veuillez choisir un sens de traduction.";
    } else {
        $translation = translate($word, $direction);

        if ($translation === null) {
            $unknown = true;
            $knownList = getKnownWords($direction);
        } else {
            $result = ['original'=>$word,'translation'=>$translation];
        }
    }
}

include 'template.phtml';

<?php

function Password_Complexity($password)
{
    $errors = [];

    if (strlen($password) < 8) {
        $missing = 8 - strlen($password);
        $errors[] = "Haslo musi miec min. 8 znakow (brakuje: {$missing}).";
    }

    if (!preg_match('/[A-Z]/', $password)) {
        $errors[] = "Haslo musi miec min. 1 duza litere (brakuje: 1).";
    }

    if (!preg_match('/[a-z]/', $password)) {
        $errors[] = "Haslo musi miec min. 1 mala litere (brakuje: 1).";
    }

    if (!preg_match('/[0-9]/', $password)) {
        $errors[] = "Haslo musi miec min. 1 cyfre (brakuje: 1).";
    }

    return implode(' ', $errors);
}

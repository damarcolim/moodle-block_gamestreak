<?php
// db/events.php

defined('MOODLE_INTERNAL') || die();

// O array $observers é uma lista oficial do Moodle para mapear os gatilhos.
$observers = array(
    array(
        // Qual evento queremos escutar? 'user_loggedin' (Usuário fez login).
        'eventname'   => '\core\event\user_loggedin',
        
        // Quando esse evento acontecer, qual função do nosso código deve ser executada?
        // Ele vai chamar a função 'check_streak' dentro da classe 'observer'.
        'callback'    => '\block_gamestreak\observer::check_streak',
    ),
);
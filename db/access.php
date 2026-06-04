<?php
// db/access.php

defined('MOODLE_INTERNAL') || die();

$capabilities = array(

    // Permissão para adicionar o bloco no Painel (Dashboard / My Moodle)
    'block/gamestreak:myaddinstance' => array(
        'captype' => 'write',
        'contextlevel' => CONTEXT_SYSTEM,
        'archetypes' => array(
            // Permite que qualquer usuário logado adicione o bloco no seu próprio painel
            'user' => CAP_ALLOW 
        ),
        'clonepermissionsfrom' => 'moodle/my:manageblocks'
    ),

    // Permissão para adicionar o bloco na página de um Curso
    'block/gamestreak:addinstance' => array(
        'riskbitmask' => RISK_SPAM | RISK_XSS,
        'captype' => 'write',
        'contextlevel' => CONTEXT_BLOCK,
        'archetypes' => array(
            // Apenas professores editores e gerentes podem adicionar isso num curso
            'editingteacher' => CAP_ALLOW,
            'manager' => CAP_ALLOW
        ),
        'clonepermissionsfrom' => 'moodle/site:manageblocks'
    ),
);
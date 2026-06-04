<?php
// settings.php

defined('MOODLE_INTERNAL') || die;

// A variável $ADMIN é global. A propriedade fulltree garante que só construímos 
// este formulário quando o administrador acede à página correta.
if ($ADMIN->fulltree) {
    
    // admin_setting_configtext cria uma caixa de texto simples.
    // Os parâmetros são: Nome Interno, Nome Visível, Descrição, Valor Padrão, Tipo de Dado.
    
    // Medalha 1
    $settings->add(new admin_setting_configtext(
        'block_gamestreak/milestone1', 
        get_string('milestone1', 'block_gamestreak'), 
        get_string('milestone1_desc', 'block_gamestreak'), 
        3, // O padrão serão 3 dias
        PARAM_INT // Garante que o administrador só possa digitar números inteiros
    ));

    // Medalha 2
    $settings->add(new admin_setting_configtext(
        'block_gamestreak/milestone2', 
        get_string('milestone2', 'block_gamestreak'), 
        get_string('milestone2_desc', 'block_gamestreak'), 
        7, 
        PARAM_INT
    ));

    // Medalha 3
    $settings->add(new admin_setting_configtext(
        'block_gamestreak/milestone3', 
        get_string('milestone3', 'block_gamestreak'), 
        get_string('milestone3_desc', 'block_gamestreak'), 
        15, 
        PARAM_INT
    ));

    // Medalha 4
    $settings->add(new admin_setting_configtext(
        'block_gamestreak/milestone4', 
        get_string('milestone4', 'block_gamestreak'), 
        get_string('milestone4_desc', 'block_gamestreak'), 
        30, 
        PARAM_INT
    ));
}

<?php
// Proteção de segurança padrão do Moodle.
// Impede que este arquivo seja acessado diretamente pela URL (ex: meumoodle.com/blocks/gamestreak/version.php).
// O código morre (die) se não estiver rodando por dentro do sistema (MOODLE_INTERNAL).
defined('MOODLE_INTERNAL') || die();

// $plugin é um objeto global do Moodle que define as propriedades da nossa extensão.

// O nome completo e único do nosso plugin (tipo_nomedapasta).
$plugin->component = 'block_gamestreak';

// A versão atual do nosso código no formato AAAAMMDDXX (Ano, Mês, Dia e um número sequencial de 2 dígitos).
// Como hoje é 3 de Junho de 2026, usamos 2026060300. Quando atualizarmos o banco de dados depois, subiremos esse número.
$plugin->version = 2026060304;

// A versão mínima do Moodle que este plugin exige para rodar. 
// O valor 2022041900 refere-se ao Moodle 4.0, garantindo compatibilidade com versões modernas (incluindo o seu 5.2+).
$plugin->requires = 2022041900;

// O status de maturidade do código. 
// MATURITY_ALPHA significa que estamos em desenvolvimento ativo.
$plugin->maturity = MATURITY_ALPHA;

// Uma string legível para humanos verem na tela de plugins.
$plugin->release = 'v0.1.0';






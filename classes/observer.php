<?php
// classes/observer.php

// O namespace Moodle exige que as classes tenham o nome da pasta do plugin.
// Isso evita que nossa classe 'observer' entre em conflito com o 'observer' de outro plugin.
namespace block_gamestreak;

defined('MOODLE_INTERNAL') || die();

class observer {
    
    /**
     * Esta função é disparada toda vez que o evento 'user_loggedin' ocorre.
     * @param \core\event\user_loggedin $event O objeto do evento contendo os dados do login.
     */
    public static function check_streak(\core\event\user_loggedin $event) {
        // $DB é a classe global do Moodle que permite conversar com o banco de dados com segurança.
        global $DB;

        // Pegamos o ID do usuário que acabou de logar.
        $userid = $event->userid;
        
        // Momento exato de agora (Timestamp UNIX).
        $now = time();
        
        // Função nativa do Moodle que descobre o timestamp da meia-noite (00:00) de hoje.
        // É essencial usar isso porque considera o fuso horário (timezone) correto do aluno!
        $today_midnight = usergetmidnight($now);

        // Tentamos buscar no banco de dados se esse usuário já tem algum registro de streak.
        // O Moodle converte isso automaticamente para: SELECT * FROM mdl_block_gamestreak WHERE userid = ?
        $record = $DB->get_record('block_gamestreak', ['userid' => $userid]);

        if (!$record) {
            // CENÁRIO 1: É a primeira vez que o aluno loga desde que o plugin foi instalado.
            // Vamos criar um registro novo para ele no banco.
            
            $newrecord = new \stdClass(); // Cria um objeto vazio
            $newrecord->userid = $userid;
            $newrecord->currentstreak = 1;
            $newrecord->longeststreak = 1;
            $newrecord->lastaccess = $now;
            $newrecord->timecreated = $now;
            $newrecord->timemodified = $now;
            
            // Inserimos na nossa tabela.
            $DB->insert_record('block_gamestreak', $newrecord);
            
            return; // Encerramos o código aqui.
        }

        // Se o código chegou aqui, o aluno já tem um registro. Vamos verificar quando foi o último acesso.
        // Pegamos a meia-noite do dia em que ele acessou por último.
        $lastaccess_midnight = usergetmidnight($record->lastaccess);
        
        // Calculamos a diferença de dias entre hoje e o último acesso.
        // 86400 é a quantidade exata de segundos em 1 dia (24h * 60m * 60s).
        $diff_days = round(($today_midnight - $lastaccess_midnight) / 86400);

        if ($diff_days == 0) {
            // CENÁRIO 2: Ele já tinha acessado hoje. 
            // Apenas atualizamos a hora do último acesso, mas o streak continua igual.
            $record->lastaccess = $now;
            $record->timemodified = $now;
            $DB->update_record('block_gamestreak', $record);
            
        } else if ($diff_days == 1) {
            // CENÁRIO 3: O último acesso foi ontem! Ofensiva (Streak) mantida!
            $record->currentstreak += 1; // Soma +1 dia.
            $record->lastaccess = $now;
            $record->timemodified = $now;
            
            // Verifica se bateu um novo recorde pessoal.
            if ($record->currentstreak > $record->longeststreak) {
                $record->longeststreak = $record->currentstreak;
            }
            
            $DB->update_record('block_gamestreak', $record);
            
        } else {
            // CENÁRIO 4: Diferença é maior que 1. Ele faltou um ou mais dias. Perdeu a ofensiva!
            // Reiniciamos o streak atual para 1 (pois ele acessou hoje).
            $record->currentstreak = 1;
            $record->lastaccess = $now;
            $record->timemodified = $now;
            
            $DB->update_record('block_gamestreak', $record);
        }
    }
}
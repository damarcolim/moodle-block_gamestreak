<?php
// block_gamestreak.php

defined('MOODLE_INTERNAL') || die();

class block_gamestreak extends block_base {
    
    public function init() {
        $this->title = get_string('pluginname', 'block_gamestreak');
    }

    // --- A FUNÇÃO MÁGICA QUE FALTAVA ---
    // Diz ao Moodle para ler o settings.php e criar o menu!
    public function has_config() {
        return true;
    }

    public function get_content() {
        global $USER, $DB;

        if ($this->content !== null) {
            return $this->content;
        }

        $this->content = new stdClass();

        if (!isloggedin() || isguestuser()) {
            $this->content->text = '<p>Inicie sessão para ver a sua ofensiva!</p>';
            return $this->content;
        }

        // Procura os dados do utilizador
        $record = $DB->get_record('block_gamestreak', ['userid' => $USER->id]);

        $currentstreak = $record ? $record->currentstreak : 0;
        $longeststreak = $record ? $record->longeststreak : 0;

        $html = '<div class="gamestreak-container">';
        
        // --- 1. SECÇÃO DO FOGO ---
        if ($currentstreak > 0) {
            $html .= '<div class="streak-fire active">';
            $html .= '  <span class="fire-icon">🔥</span>';
            $html .= '  <span class="streak-count">' . $currentstreak . '</span>';
            $html .= '</div>';
            $html .= '<div class="streak-text">Dias seguidos!</div>';
        } else {
            $html .= '<div class="streak-fire inactive">';
            $html .= '  <span class="fire-icon">🧊</span>';
            $html .= '</div>';
            $html .= '<div class="streak-text">Comece a sua ofensiva hoje!</div>';
        }

        // --- 2. SECÇÃO DAS MEDALHAS ---
        $html .= '<div class="gamestreak-medals-container">';
        $html .= '<hr><div class="medals-title">As suas Conquistas</div>';
        $html .= '<div class="medals-row">';

        // --- BUSCA DINÂMICA DAS CONFIGURAÇÕES ---
        $m1 = get_config('block_gamestreak', 'milestone1') ?: 3;
        $m2 = get_config('block_gamestreak', 'milestone2') ?: 7;
        $m3 = get_config('block_gamestreak', 'milestone3') ?: 15;
        $m4 = get_config('block_gamestreak', 'milestone4') ?: 30;

        $milestones = [
            $m1 => '🥉',
            $m2 => '🥈',
            $m3 => '🥇',
            $m4 => '🏆'
        ];

        // Ordena os dias do menor para o maior
        ksort($milestones);

        // O loop que renderiza as medalhas
        foreach ($milestones as $days => $icon) {
            if ($longeststreak >= $days) {
                // Medalha desbloqueada (Colorida)
                $html .= '<div class="medal unlocked" title="Desbloqueada aos ' . $days . ' dias!">';
                $html .= '  <span class="medal-icon">' . $icon . '</span>';
                $html .= '  <span class="medal-days">' . $days . 'd</span>';
                $html .= '</div>';
            } else {
                // Medalha bloqueada (Acinzentada/Transparente)
                $faltam = $days - $longeststreak;
                $html .= '<div class="medal locked" title="Faltam ' . $faltam . ' dias">';
                $html .= '  <span class="medal-icon">🔒</span>';
                $html .= '  <span class="medal-days">' . $days . 'd</span>';
                $html .= '</div>';
            }
        }

        $html .= '</div>'; // Fecha medals-row
        $html .= '</div>'; // Fecha gamestreak-medals-container
        
        $html .= '</div>'; // Fecha container principal

        $this->content->text = $html;

        return $this->content;
    }
}

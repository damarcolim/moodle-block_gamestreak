# Moodle Block: Game Streak 🔥

Um bloco de gamificação para o Moodle que incentiva o acesso diário dos alunos à plataforma através de um sistema de ofensivas (streaks) e conquistas.

## Requisitos
* **Moodle:** 4.0 ou superior.

## Funcionalidades
* **Contador Diário:** Regista dias consecutivos de acesso.
* **Sistema de Medalhas:** Desbloqueia conquistas baseadas na maior ofensiva do utilizador (Bronze, Prata, Ouro e Troféu Épico).
* **Painel de Configuração:** Permite aos administradores definirem os dias necessários para cada marco diretamente pelo painel do Moodle.
* **Leve e Otimizado:** Utiliza a API de Eventos do Moodle (`\core\event\user_loggedin`) para processamento em background, não afetando o tempo de carregamento da página.

## Instalação
1. Faça o download do ficheiro `.zip`.
2. No Moodle, vá a **Administração do Site > Plugins > Instalar plugins**.
3. Envie o ficheiro `.zip` e siga as instruções no ecrã.

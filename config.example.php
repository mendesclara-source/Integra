<?php
// Copie este arquivo para config.php e preencha com os dados reais.
// config.php fica fora do git: nunca publique senhas no repositório.
return [
    // Para quem o formulário envia (Scrum Master)
    'mail_to'   => 'scrummaster@exemplo.com',
    // Remetente: use um e-mail do domínio da hospedagem para não cair no spam
    'mail_from' => 'nao-responda@seu-dominio.com.br',

    // Banco MySQL (mesmas credenciais do phpMyAdmin)
    'db_host' => 'localhost',
    'db_name' => 'integra',
    'db_user' => 'usuario',
    'db_pass' => 'senha',
];
